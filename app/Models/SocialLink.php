<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrdering;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasActiveOrdering;

    protected $fillable = [
        'platform',
        'url',
        'icon_class',
        'show_in_hero',
        'show_in_contact',
        'show_in_drawer',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_in_hero' => 'boolean',
            'show_in_contact' => 'boolean',
            'show_in_drawer' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
