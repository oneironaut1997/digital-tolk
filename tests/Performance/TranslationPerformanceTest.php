<?php

namespace Tests\Performance;

use App\Models\Translation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Performance tests for Translation API endpoints.
 *
 * This test class focuses on benchmarking response times for critical API endpoints
 * to ensure they meet performance requirements.
 */
class TranslationPerformanceTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $translation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $locale = \App\Models\Locale::factory()->create();
        $tag = \App\Models\Tag::factory()->create();
        $this->translation = \App\Models\Translation::factory()->create([
            'locale_id' => $locale->id,
            'tag_id' => $tag->id,
        ]);
    }

    /**
     * Test performance of the index endpoint.
     */
    public function test_index_performance()
    {
        $start = microtime(true);
        $this->actingAs($this->user, 'sanctum')->getJson('/api/translations');
        $end = microtime(true);
        $this->assertLessThan(0.2, $end - $start, 'Index endpoint should respond in less than 200ms');
    }

    /**
     * Test performance of the store endpoint.
     */
    public function test_store_performance()
    {
        $data = [
            'key' => 'new_key',
            'content' => 'New content',
            'locale_id' => $this->translation->locale_id,
            'tag_id' => $this->translation->tag_id,
        ];
        $start = microtime(true);
        $this->actingAs($this->user, 'sanctum')->postJson('/api/translations', $data);
        $end = microtime(true);
        $this->assertLessThan(0.2, $end - $start, 'Store endpoint should respond in less than 200ms');
    }

    /**
     * Test performance of the show endpoint.
     */
    public function test_show_performance()
    {
        $start = microtime(true);
        $this->actingAs($this->user, 'sanctum')->getJson('/api/translations/' . $this->translation->id);
        $end = microtime(true);
        $this->assertLessThan(0.2, $end - $start, 'Show endpoint should respond in less than 200ms');
    }

    /**
     * Test performance of the update endpoint.
     */
    public function test_update_performance()
    {
        $data = [
            'key' => 'updated_key',
            'content' => 'Updated content',
            'locale_id' => $this->translation->locale_id,
            'tag_id' => $this->translation->tag_id,
        ];
        $start = microtime(true);
        $this->actingAs($this->user, 'sanctum')->putJson('/api/translations/' . $this->translation->id, $data);
        $end = microtime(true);
        $this->assertLessThan(0.2, $end - $start, 'Update endpoint should respond in less than 200ms');
    }

    /**
     * Test performance of the destroy endpoint.
     */
    public function test_destroy_performance()
    {
        $start = microtime(true);
        $this->actingAs($this->user, 'sanctum')->deleteJson('/api/translations/' . $this->translation->id);
        $end = microtime(true);
        $this->assertLessThan(0.2, $end - $start, 'Destroy endpoint should respond in less than 200ms');
    }

    /**
     * Test performance of the search endpoint.
     */
    public function test_search_performance()
    {
        $start = microtime(true);
        $this->actingAs($this->user, 'sanctum')->getJson('/api/translations/search?key=test');
        $end = microtime(true);
        $this->assertLessThan(0.2, $end - $start, 'Search endpoint should respond in less than 200ms');
    }

    /**
     * Test performance of the export endpoint.
     */
    public function test_export_performance()
    {
        $start = microtime(true);
        $this->getJson('/api/translations/export');
        $end = microtime(true);
        $this->assertLessThan(0.5, $end - $start, 'Export endpoint should respond in less than 500ms');
    }
}