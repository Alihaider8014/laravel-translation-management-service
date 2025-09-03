<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationApiTest extends TestCase
{
    use RefreshDatabase;

    protected function authenticate()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;
        return ['Authorization' => "Bearer {$token}"];
    }

    public function test_can_create_and_export_translation()
    {
        $headers = $this->authenticate();

        $payload = [
            'key' => 'welcome.message',
            'locale' => 'en',
            'value' => 'Welcome!',
            'tags' => ['web', 'mobile'],
        ];

        $this->postJson('/api/translations', $payload, $headers)
            ->assertStatus(201)
            ->assertJsonFragment(['key' => 'welcome.message']);

        $this->getJson('/api/export/en', $headers)
            ->assertStatus(200)
            ->assertJsonFragment(['welcome.message' => 'Welcome!']);
    }

    public function test_search_by_tag()
    {
        $headers = $this->authenticate();
        Translation::create(['key' => 'k1','locale'=>'en','value'=>'v1','tags'=>['web']]);
        Translation::create(['key' => 'k2','locale'=>'en','value'=>'v2','tags'=>['mobile']]);

        $this->getJson('/api/translations?tag=web', $headers)
            ->assertStatus(200)
            ->assertJsonFragment(['key' => 'k1']);
    }
}
