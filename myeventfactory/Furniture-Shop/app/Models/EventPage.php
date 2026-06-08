<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventPage extends Model
{
    protected $fillable = [
        'type', 'title', 'description', 'hero_image',
        'packages', 'gallery', 'testimonials', 'status',
    ];

    protected $casts = [
        'packages'     => 'array',
        'gallery'      => 'array',
        'testimonials' => 'array',
    ];

    /**
     * All valid event page types.
     */
    public static function types(): array
    {
        return [
            'birthday'          => 'Birthday',
            'baby-shower'       => 'Baby Shower',
            'naming-ceremony'   => 'Naming Ceremony',
            'rukhwat'           => 'Rukhwat',
            'concierge-service' => 'Concierge Service',
        ];
    }

    /**
     * Find by type slug, or return null.
     */
    public static function findByType(string $type): ?self
    {
        return self::where('type', $type)->where('status', 'active')->first();
    }
}
