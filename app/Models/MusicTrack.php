<?php

namespace App\Models;

use App\Support\WeddingHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MusicTrack extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'artist',
        'culture_tag',
        'file_path',
        'duration_seconds',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'duration_seconds' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class, 'music_track_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function audioUrl(): string
    {
        return WeddingHelper::mediaUrl($this->file_path, 'audio/romantis-nusantara.wav');
    }
}
