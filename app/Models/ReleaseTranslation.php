<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReleaseTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'release_id',
        'locale',
        'title',
        'content',
    ];

    public function release(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Release::class);
    }
}
