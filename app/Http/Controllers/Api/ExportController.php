<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ExportController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $cacheKey = 'translations_export_' . ($request->locale ?? 'all');

        $data = Cache::remember($cacheKey, 60 * 60, function () use ($request) {
            $query = DB::table('translations')
                ->join('translation_keys', 'translations.translation_key_id', '=', 'translation_keys.id')
                ->join('locales', 'translations.locale_id', '=', 'locales.id')
                ->select('translations.id', 'locales.code as locale', 'translation_keys.key', 'translations.content')
                ->orderBy('translations.id');

            if ($request->has('locale')) {
                $query->where('locales.code', $request->locale);
            }

            $data = [];
            $query->chunkById(5000, function ($rows) use (&$data) {
                foreach ($rows as $row) {
                    $data[$row->locale][$row->key] = $row->content;
                }
            }, 'translations.id');

            return $data;
        });

        return response()->json($data);
    }
}
