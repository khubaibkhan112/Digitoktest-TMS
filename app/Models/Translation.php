<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Locale;
use App\Models\TranslationKey;

class Translation extends Model
{
    /** @use HasFactory<\Database\Factories\TranslationFactory> */
    use HasFactory;

    protected $fillable = ['translation_key_id', 'locale_id', 'content'];

    public function translationKey()
    {
        return $this->belongsTo(TranslationKey::class);
    }

    public function locale()
    {
        return $this->belongsTo(Locale::class);
    }
}
