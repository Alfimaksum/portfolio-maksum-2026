<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Profile;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Middleware\TrustHosts;
use Illuminate\Http\Request;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_sets_security_headers_and_minimizes_profile_dom_json(): void
    {
        Profile::create([
            'name' => 'Achmad Alfi Maksum',
            'headline' => 'Full-Stack Developer',
            'about_me' => '<p>Halo dunia</p><script>alert("xss")</script><img src="x" onerror="alert(1)">',
            'email' => 'private-audit@example.com',
            'phone' => '+628123456789',
            'cv_file_path' => 'documents/cv/sample.pdf',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
        $this->assertStringNotContainsString('cdn.jsdelivr.net', $response->getContent());

        // HTML berbahaya harus tersanitasi pada penyimpanan maupun render
        $this->assertStringNotContainsString('<script>alert("xss")</script>', $response->getContent());
        $this->assertStringNotContainsString('onerror="alert(1)"', $response->getContent());
        $this->assertStringContainsString('<p>Halo dunia</p>', $response->getContent());

        // Pastikan atribut data-profile hanya memuat name & cv_file_path, bukan email/phone
        preg_match("/data-profile='([^']*)'/", $response->getContent(), $matches);
        $this->assertNotEmpty($matches[1] ?? null);
        $decodedProfile = json_decode(html_entity_decode($matches[1], ENT_QUOTES), true);
        $this->assertSame(['name', 'cv_file_path'], array_keys($decodedProfile));
    }

    public function test_contact_honeypot_and_rate_limiting_and_removed_alias(): void
    {
        // Rute duplikat /message tidak lagi tersedia
        $this->post('/message', [
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'subject' => 'Uji',
            'body' => 'Isi pesan',
        ])->assertNotFound();

        // Pengisian honeypot diabaikan tanpa menyimpan ke database
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.10'])
            ->post('/contact', [
                'name' => 'Spam Bot',
                'email' => 'bot@example.com',
                'subject' => 'Promo',
                'body' => 'Spam link',
                'website' => 'https://spam.example.com',
            ])->assertRedirect();
        $this->assertSame(0, Message::count());

        // Maksimal 3 permintaan/menit per IP diperbolehkan, permintaan ke-4 diblokir (429)
        for ($i = 1; $i <= 3; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.20'])
                ->post('/contact', [
                    'name' => "Pengirim {$i}",
                    'email' => "pengirim{$i}@example.com",
                    'subject' => "Subjek {$i}",
                    'body' => "Pesan sah {$i}",
                ])->assertRedirect();
        }
        $this->assertSame(3, Message::count());
        $this->assertFalse(Message::first()->is_read);

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.20'])
            ->post('/contact', [
                'name' => 'Pengirim 4',
                'email' => 'pengirim4@example.com',
                'subject' => 'Subjek 4',
                'body' => 'Melebihi batas rate limit',
            ])->assertStatus(429);
    }

    public function test_user_panel_access_requires_explicit_is_admin_flag(): void
    {
        $panel = Filament::getPanel('admin');

        // Mass assignment is_admin harus diabaikan
        $regularUser = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => 'password123',
            'is_admin' => true,
        ]);
        $regularUser->refresh();

        $this->assertFalse((bool) $regularUser->is_admin);
        $this->assertFalse($regularUser->canAccessPanel($panel));

        $regularUser->is_admin = true;
        $regularUser->save();
        $this->assertTrue($regularUser->canAccessPanel($panel));
    }

    public function test_trust_hosts_patterns_reject_spoofed_host_when_enforced(): void
    {
        config(['app.url' => 'https://portfolio.up.railway.app']);

        $trustHosts = new TrustHosts(app());
        $patterns = $trustHosts->hosts();

        $this->assertContains('^portfolio\.up\.railway\.app$', $patterns);

        Request::setTrustedHosts($patterns);
        try {
            $this->get('http://evil-spoofed-host.example/')
                ->assertStatus(400);
        } finally {
            Request::setTrustedHosts([]);
        }
    }
}
