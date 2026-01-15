<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TranslationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min((int) $request->input('per_page', 50), 200);

        $query = Translation::query()
            ->select(['id', 'translation_key_id', 'locale_id', 'content'])
            ->with(['translationKey.tags', 'locale']);

        if ($request->filled('tag')) {
            $tag = $request->input('tag');
            $query->whereHas('translationKey.tags', function ($q) use ($tag) {
                $q->where('name', $tag);
            });
        }

        if ($request->filled('key')) {
            $keyFilter = $request->input('key');
            $query->whereHas('translationKey', function ($q) use ($keyFilter) {
                $q->where('key', 'like', "%{$keyFilter}%");
            });
        }

        if ($request->filled('content')) {
            $query->where('content', 'like', '%' . $request->input('content') . '%');
        }

        if ($request->filled('locale')) {
            $localeCode = $request->input('locale');
            $query->whereHas('locale', function ($q) use ($localeCode) {
                $q->where('code', $localeCode);
            });
        }

        return response()->json($query->paginate($perPage));
    }

    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|unique:translation_keys,key',
            'tags' => 'array',
            'translations' => 'required|array',
            'translations.*' => 'required|string',
        ]);

        $key = TranslationKey::create(['key' => $request->input('key')]);

        if ($request->filled('tags')) {
            $tagIds = [];
            foreach ($request->input('tags', []) as $tagName) {
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
            $key->tags()->sync($tagIds);
        }

        foreach ($request->input('translations') as $localeCode => $content) {
            $locale = Locale::firstOrCreate(['code' => $localeCode], ['name' => $localeCode]);
            Translation::create([
                'translation_key_id' => $key->id,
                'locale_id' => $locale->id,
                'content' => $content,
            ]);
            Cache::forget('translations_export_' . $localeCode);
        }

        Cache::forget('translations_export_all');

        return response()->json($key->load('translations.locale', 'tags'), 201);
    }

    public function show($id)
    {
        return TranslationKey::with(['translations.locale', 'tags'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $translation = Translation::findOrFail($id);

        $request->validate([
            'content' => 'required|string',
        ]);

        $translation->update(['content' => $request->input('content')]);

        Cache::forget('translations_export_' . $translation->locale->code);
        Cache::forget('translations_export_all');

        return response()->json($translation);
    }
}
