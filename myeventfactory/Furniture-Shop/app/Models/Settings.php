<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $fillable = [
        'short_des', 'description', 'photo', 'address', 'phone', 'email', 'logo',
        'primary_color', 'accent_color', 'font_family', 'active_theme', 'sections_config',
    ];

    /**
     * Default sections configuration.
     */
    public static function defaultSections(): array
    {
        return [
            'hero_slider'        => true,
            'category_banners'   => true,
            'trending_products'  => true,
            'featured_banner'    => true,
            'hot_items'          => true,
            'latest_items'       => true,
            'blog'               => true,
            'services_strip'     => true,
            'newsletter'         => true,
        ];
    }

    /**
     * Available theme presets.
     */
    public static function themePresets(): array
    {
        return [
            'rose_noir' => [
                'label'       => 'Rosë Noir',
                'emoji'       => '🌹',
                'primary'     => '#E11D48',
                'accent'      => '#7C3AED',
                'font'        => 'Inter',
                'description' => 'Premium celebration theme – deep rose & royal violet',
            ],
            'event_orange' => [
                'label'       => 'Event Orange',
                'emoji'       => '🎈',
                'primary'     => '#f7941d',
                'accent'      => '#111111',
                'font'        => 'Poppins',
                'description' => 'Festive & energetic – perfect for balloon & party events',
            ],
            'royal_purple' => [
                'label'       => 'Royal Purple',
                'emoji'       => '👑',
                'primary'     => '#7c3aed',
                'accent'      => '#f59e0b',
                'font'        => 'Outfit',
                'description' => 'Luxury & premium feel for upscale events',
            ],
            'blush_pink' => [
                'label'       => 'Blush Pink',
                'emoji'       => '🎀',
                'primary'     => '#e91e8c',
                'accent'      => '#1a1a2e',
                'font'        => 'Inter',
                'description' => 'Celebration & elegance for weddings & parties',
            ],
            'midnight_gold' => [
                'label'       => 'Midnight Gold',
                'emoji'       => '✨',
                'primary'     => '#d4a017',
                'accent'      => '#0f0f1a',
                'font'        => 'Playfair Display',
                'description' => 'Sophisticated dark luxury for gala events',
            ],
            'emerald_green' => [
                'label'       => 'Emerald Green',
                'emoji'       => '🌿',
                'primary'     => '#059669',
                'accent'      => '#1e293b',
                'font'        => 'Nunito',
                'description' => 'Fresh & natural for outdoor & garden events',
            ],
        ];
    }

    /**
     * Get decoded sections config, merging with defaults.
     * Returns all-true defaults if sections_config column doesn't exist.
     */
    public function getSectionsAttribute(): array
    {
        try {
            $saved = $this->sections_config ? json_decode($this->sections_config, true) : [];
            return array_merge(self::defaultSections(), $saved ?? []);
        } catch (\Exception $e) {
            return self::defaultSections();
        }
    }
}
