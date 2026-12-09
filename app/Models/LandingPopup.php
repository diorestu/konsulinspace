<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LandingPopup extends Model
{
    use HasFactory;

    protected $fillable = [
        'badge_text',
        'title',
        'description',
        'image_path',
        'link_url',
        'cta_text',
        'status',
    ];

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image_path)) {
            return null;
        }

        if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
            return $this->image_path;
        }

        if (Storage::disk('public')->exists($this->image_path)) {
            return asset('storage/' . ltrim($this->image_path, '/'));
        }

        return asset($this->image_path);
    }

    public function getSafeLinkUrlAttribute(): ?string
    {
        $url = trim((string) ($this->link_url ?? ''));
        if ($url === '') {
            return null;
        }

        if (preg_match('/^(https?:\/\/|\/|#|tel:|mailto:)/i', $url)) {
            return $url;
        }

        return null;
    }

    public function getIsExternalLinkAttribute(): bool
    {
        $url = $this->safe_link_url;

        return $url !== null && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'));
    }

    public function getHasContentAttribute(): bool
    {
        return !empty($this->image_url)
            || !empty(trim((string) $this->title))
            || !empty(trim((string) $this->description));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }
}
