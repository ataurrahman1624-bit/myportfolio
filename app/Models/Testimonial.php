<?php

namespace App\Models;

use App\Models\Concerns\HasActiveOrdering;
use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasActiveOrdering;

    protected $fillable = [
        'author_name',
        'author_role',
        'quote',
        'avatar_path',
        'rating',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function avatarUrl(): string
    {
        return MediaUrl::resolve($this->avatar_path) ?? asset('image/smile-removebg-preview.png');
    }

    public function clampedRating(): int
    {
        return max(1, min(5, (int) $this->rating));
    }
}
