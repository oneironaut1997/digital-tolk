<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Feature tests for Translation API endpoints.
 *
 * This test class covers CRUD operations, search, and export for translations.
 */
class TranslationApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Locale $locale;
    protected Tag $tag;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->locale = Locale::factory()->create();
        $this->tag = Tag::factory()->create();
    }

    /**
     * Test user can list translations.
     */
    public function test_user_can_list_translations()
    {
        $this->actingAs($this->user, 'sanctum');

        Translation::factory()->count(3)->create();

        $response = $this->getJson('/api/translations');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => [
                             'id',
                             'locale',
                             'tag',
                             'key',
                             'content',
                             'created_at',
                             'updated_at',
                         ]
                     ]
                 ]);
    }

    /**
     * Test user can create a translation.
     */
    public function test_user_can_create_translation()
    {
        $this->actingAs($this->user, 'sanctum');

        $data = [
            'locale_id' => $this->locale->id,
            'tag_id' => $this->tag->id,
            'key' => 'welcome_message',
            'content' => 'Welcome to our application',
        ];

        $response = $this->postJson('/api/translations', $data);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'data' => [
                         'id',
                         'locale',
                         'tag',
                         'key',
                         'content',
                         'created_at',
                         'updated_at',
                     ]
                 ]);

        $this->assertDatabaseHas('translations', $data);
    }

    /**
     * Test user can show a translation.
     */
    public function test_user_can_show_translation()
    {
        $this->actingAs($this->user, 'sanctum');

        $translation = Translation::factory()->create();

        $response = $this->getJson("/api/translations/{$translation->id}");

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         'id',
                         'locale',
                         'tag',
                         'key',
                         'content',
                         'created_at',
                         'updated_at',
                     ]
                 ]);
    }

    /**
     * Test user can update a translation.
     */
    public function test_user_can_update_translation()
    {
        $this->actingAs($this->user, 'sanctum');

        $translation = Translation::factory()->create();
        $data = [
            'key' => 'updated_key',
            'content' => 'Updated content',
        ];

        $response = $this->putJson("/api/translations/{$translation->id}", $data);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         'id',
                         'locale',
                         'tag',
                         'key',
                         'content',
                         'created_at',
                         'updated_at',
                     ]
                 ]);

        $this->assertDatabaseHas('translations', array_merge(['id' => $translation->id], $data));
    }

    /**
     * Test user can delete a translation.
     */
    public function test_user_can_delete_translation()
    {
        $this->actingAs($this->user, 'sanctum');

        $translation = Translation::factory()->create();

        $response = $this->deleteJson("/api/translations/{$translation->id}");

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Translation deleted']);

        $this->assertDatabaseMissing('translations', ['id' => $translation->id]);
    }

    /**
     * Test user can search translations.
     */
    public function test_user_can_search_translations()
    {
        $this->actingAs($this->user, 'sanctum');

        Translation::factory()->create(['key' => 'search_key', 'content' => 'Search content']);
        Translation::factory()->create(['key' => 'other_key', 'content' => 'Other content']);

        $response = $this->getJson('/api/translations/search?key=search_key');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => [
                             'id',
                             'locale',
                             'tag',
                             'key',
                             'content',
                             'created_at',
                             'updated_at',
                         ]
                     ]
                 ])
                 ->assertJsonCount(1, 'data');
    }

    /**
     * Test user can export translations.
     */
    public function test_user_can_export_translations()
    {
        $locale = Locale::factory()->create(['code' => 'nl', 'name' => 'Dutch']);
        $tag = Tag::factory()->create(['name' => 'export']);
        Translation::factory()->create(['locale_id' => $locale->id, 'tag_id' => $tag->id, 'key' => 'hello', 'content' => 'Hello']);
        Translation::factory()->create(['locale_id' => $locale->id, 'tag_id' => $tag->id, 'key' => 'bye', 'content' => 'Bye']);

        $response = $this->getJson('/api/translations/export');

        $response->assertStatus(200);
    }

    /**
     * Test unauthenticated user cannot access protected endpoints.
     */
    public function test_unauthenticated_user_cannot_access_protected_endpoints()
    {
        $response = $this->getJson('/api/translations');

        $response->assertStatus(401);
    }

    /**
     * Test validation errors on create.
     */
    public function test_validation_errors_on_create()
    {
        $this->actingAs($this->user, 'sanctum');

        $data = [
            'locale_id' => 999, // Non-existent
            'tag_id' => $this->tag->id,
            'key' => '',
            'content' => '',
        ];

        $response = $this->postJson('/api/translations', $data);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['locale_id', 'key', 'content']);
    }
}