<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = ['name', 'icon', 'href'];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** Platform definition from config/social.php */
    public function platformConfig(): array
    {
        return config('social.' . $this->platform, [
            'label' => ucfirst((string) $this->platform),
            'icon' => 'fa-solid fa-link',
            'same_as' => false,
        ]);
    }

    public function getNameAttribute(): string
    {
        return $this->label ?: $this->platformConfig()['label'];
    }

    public function getIconAttribute(): string
    {
        return $this->platformConfig()['icon'];
    }

    public function getHrefAttribute(): string
    {
        return $this->platform === 'email' ? 'mailto:' . $this->url : $this->url;
    }

    public function isProfile(): bool
    {
        return (bool) ($this->platformConfig()['same_as'] ?? false);
    }
}
