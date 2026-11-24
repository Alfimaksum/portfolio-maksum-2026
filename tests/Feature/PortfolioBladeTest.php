<?php

namespace Tests\Feature;

use App\Models\Profile;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioBladeTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_pure_blade_components_successfully(): void
    {
        Profile::create([
            'name' => 'Achmad Alfi Maksum',
            'headline' => 'Full-Stack Web Developer & Desainer Visual',
            'about_me' => 'Mahasiswa tingkat akhir D-IV Sistem Informasi Bisnis Politeknik Negeri Malang...',
            'email' => 'alpimaksum788@gmail.com',
            'phone' => '6285852377736',
        ]);

        Skill::create([
            'name' => 'Laravel 13',
            'category' => 'Web Development',
            'order_column' => 1,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);

        // Pastikan tidak ada sisa mounting React root
        $response->assertDontSee('id="skills-icon-folders-root"', false);
        $response->assertDontSee('id="portfolio-folders-root"', false);

        // Pastikan komponen Blade Skills ter-render
        $response->assertSee('Toolkit Kreatif');
        $response->assertSee('Semua Toolkit');
        $response->assertSee('Web Development');

        // Pastikan komponen Blade Sentra Bisnis & Arsip ter-render
        $response->assertSee('Sentra Bisnis');
        $response->assertSee('Arsip Profesional');
        $response->assertSee('Katalog Apparel MAKSUNIT');
        $response->assertSee('Jasa &amp; Rate Card Freelance', false);
        $response->assertSee('Berkas HRD &amp; Riset UX', false);

        // Pastikan Alpine.js directives hadir untuk interaktivitas
        $response->assertSee('x-data', false);
        $response->assertSee('@click', false);
    }
}
