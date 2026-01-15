<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Tag;
use App\Models\Translation;

class TranslationKey extends Model
{
    /** @use HasFactory<\Database\Factories\TranslationKeyFactory> */
    use HasFactory;

    protected $fillable = ['key'];

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'key_tags');
    }

    public function translations()
    {
        return $this->hasMany(Translation::class);
    }
}
