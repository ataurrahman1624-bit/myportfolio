<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrdering;
use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasActiveOrdering;

    protected $fillable = [
        'title',
        'description',
        'image_path',
        'image_alt',
        'year',
        'role',
        'live_url',
        'github_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function imageUrl(): string
    {
        return MediaUrl::resolve($this->image_path) ?? asset('image/Thumbnail.png');
    }

    public function primaryUrl(): string
    {
        return $this->live_url ?: ($this->github_url ?: '#featProject');
    }
}
