<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TranslationFeatureTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    public function test_user_can_create_and_view_translation(): void
    {
        $user = \App\Models\User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
                         ->postJson('/api/translations', [
                             'key' => 'auth.failed',
                             'tags' => ['mobile', 'backend'],
                             'translations' => ['en' => 'Failed', 'fr' => 'Echoué']
                         ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('translation_keys', ['key' => 'auth.failed']);
        $this->assertDatabaseHas('tags', ['name' => 'mobile']);
        
        // View
        $response = $this->withHeaders(['Authorization' => 'Bearer test-token'])
                         ->getJson('/api/translations?key=auth.failed');
        $response->assertStatus(200)
                 ->assertJsonFragment(['key' => 'auth.failed']);
    }

    public function test_user_can_export_translations(): void
    {
        $user = \App\Models\User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        // Create data
        $this->withHeaders(['Authorization' => 'Bearer ' . $token])
             ->postJson('/api/translations', [
                 'key' => 'menu.home',
                 'translations' => ['en' => 'Home']
             ]);

        $response = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
                         ->getJson('/api/export?locale=en');

        $response->assertStatus(200)
                 ->assertJsonFragment(['menu.home' => 'Home']);
    }
}
