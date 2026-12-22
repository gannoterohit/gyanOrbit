<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tag_id', 'locale', 'name', 'slug'])]
class TagTranslation extends Model
{
    public function tag(): BelongsTo
    {
        return $this->belongsTo(Tag::class);
    }
}
