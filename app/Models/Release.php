<?php

namespace App\Models;

use App\Enums\ReleaseStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ReleaseTranslation;
use App\Events\ReleaseSaved;

class Release extends Model
{
    use HasFactory;

    protected $fillable = [
        'version',
        'status',
        'published_at',
    ];

    protected $casts = [
        'status' => ReleaseStatus::class,
        'published_at' => 'datetime'
    ];

    protected $dispatchesEvents = [
        'saved' => ReleaseSaved::class,
    ];

    public function scopePublished($query)
    {
        return $query->where('status', ReleaseStatus::PUBLISHED)
            ->where('published_at', '<=', now());
    }

    public function translations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReleaseTranslation::class);
    }

    public function getTranslation(string $locale): ?ReleaseTranslation
    {
        return $this->translations->where('locale', $locale)->first()
            ?? $this->translations->where('locale', 'en')->first();
    }
}
