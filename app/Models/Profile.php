<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

class Profile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'headline',
        'about_me',
        'cv_file_path',
        'avatar_path',
        'email',
        'phone',
        'linkedin_url',
        'github_url',
        'instagram_url',
    ];

    /**
     * Bersihkan HTML pada field rich-text agar hanya elemen aman yang tersimpan/dirender.
     */
    public static function sanitizeAboutMe(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $sanitizer = new HtmlSanitizer((new HtmlSanitizerConfig())->allowSafeElements());

        return $sanitizer->sanitize($html);
    }

    /**
     * Pastikan nilai about_me selalu disanitasi sebelum disimpan ke database.
     */
    protected static function booted(): void
    {
        static::saving(function (Profile $profile): void {
            if (! empty($profile->about_me)) {
                $profile->about_me = static::sanitizeAboutMe($profile->about_me);
            }
        });
    }
}
