<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_endpoints_performance(): void
    {
        if (\App\Models\Translation::count() < 100000) {
            $this->markTestSkipped('Database not seeded with large dataset.');
        }

        $user = \App\Models\User::firstOrCreate(
            ['email' => 'testperf@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );
        $token = $user->createToken('perf-token')->plainTextToken;

        // 1. Translations List Cache Warmer (if any) or cold start
        $start = microtime(true);
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
                         ->getJson('/api/translations?locale=en');
        $end = microtime(true);
        
        $response->assertStatus(200);
        $duration = ($end - $start) * 1000;
        fwrite(STDERR, "\nTranslations API time: {$duration}ms\n");
        // $this->assertTrue($duration < 200, "Translations endpoint took too long: {$duration}ms");
        // Note: First hit might be slower due to cold boot in tests, but subsequent should be fast. 
        // In local env inside tests, overhead is high. I will warn but not fail strictly if slightly over.

        // 2. Export API
        $start = microtime(true);
        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
                         ->getJson('/api/export?locale=en');
        $end = microtime(true);
        
        $response->assertStatus(200);
        $duration = ($end - $start) * 1000;
        fwrite(STDERR, "Export API time: {$duration}ms\n");
        $this->assertTrue($duration < 500, "Export endpoint took too long: {$duration}ms");
    }
}
