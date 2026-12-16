<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrdering;
use Illuminate\Database\Eloquent\Model;

class Expertise extends Model
{
    use HasActiveOrdering;

    /**
     * Maps DB theme names to the existing CSS classes in public/css/style.css.
     * Note: .glow-dot uses pink/cyan while .icon-box uses violet/teal.
     */
    private const THEME_MAP = [
        'purple' => ['glow' => 'purple', 'icon_box' => 'purple'],
        'pink' => ['glow' => 'pink', 'icon_box' => 'violet'],
        'orange' => ['glow' => 'orange', 'icon_box' => 'orange'],
        'cyan' => ['glow' => 'cyan', 'icon_box' => 'teal'],
    ];

    protected $fillable = [
        'title',
        'description',
        'icon_class',
        'color_theme',
        'tags',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function glowClass(): string
    {
        return self::THEME_MAP[$this->color_theme]['glow'] ?? 'purple';
    }

    public function iconBoxClass(): string
    {
        return self::THEME_MAP[$this->color_theme]['icon_box'] ?? 'purple';
    }
}
