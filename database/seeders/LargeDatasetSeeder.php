<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LargeDatasetSeeder extends Seeder
{
    public function run(): void
    {
        $locales = ['en', 'fr', 'es'];
        foreach ($locales as $code) {
            DB::table('locales')->insertOrIgnore(['code' => $code, 'name' => $code, 'created_at' => now(), 'updated_at' => now()]);
        }
        $localeIds = DB::table('locales')->pluck('id')->toArray();
        
        $tags = ['mobile', 'desktop', 'web', 'backend', 'frontend'];
        foreach ($tags as $tag) {
            DB::table('tags')->insertOrIgnore(['name' => $tag, 'created_at' => now(), 'updated_at' => now()]);
        }
        $tagIds = DB::table('tags')->pluck('id')->toArray();
        $chunkSize = 1000;
        $totalKeys = 40000; 
        
        $keysData = [];
        $translationsData = [];
        $pivotData = [];
        
        $keyIdStart = (DB::table('translation_keys')->max('id') ?? 0) + 1;
        
        $now = now();

        for ($i = 0; $i < $totalKeys; $i++) {
            $currentKeyId = $keyIdStart + $i;
            $keysData[] = [
                'id' => $currentKeyId,
                'key' => 'key.group' . floor($i / 1000) . '.item' . $i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            
            foreach ($localeIds as $localeId) {
                $translationsData[] = [
                    'translation_key_id' => $currentKeyId,
                    'locale_id' => $localeId,
                    'content' => "content for key {$i} in locale {$localeId}",
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            
            $pivotData[] = [
                'translation_key_id' => $currentKeyId,
                'tag_id' => $tagIds[array_rand($tagIds)],
                'created_at' => $now,
                'updated_at' => $now,
            ]; 
        }

        foreach (array_chunk($keysData, $chunkSize) as $chunk) {
             DB::table('translation_keys')->insert($chunk);
        }
        $keysData = null;

        foreach (array_chunk($translationsData, $chunkSize) as $chunk) {
             DB::table('translations')->insert($chunk);
        }
        $translationsData = null;

        foreach (array_chunk($pivotData, $chunkSize) as $chunk) {
            DB::table('key_tags')->insert($chunk);
        }
    }
}
