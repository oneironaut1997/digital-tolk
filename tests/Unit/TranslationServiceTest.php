<?php

namespace Tests\Unit;

use App\Models\Translation;
use App\Models\Locale;
use App\Models\Tag;
use App\Services\TranslationService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

/**
 * Unit tests for TranslationService
 *
 * @covers \App\Services\TranslationService
 */
class TranslationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TranslationService $service;
    protected Locale $locale;
    protected Tag $tag;

    protected function setUp(): void
    {
        parent::setUp();

        // Create service instance
        $this->service = new TranslationService();

        // Create test data
        $this->locale = Locale::factory()->create(['code' => 'en']);
        $this->tag = Tag::factory()->create(['name' => 'mobile']);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * Test getting all translations without filters
     */
    public function testGetAllWithoutFilters()
    {
        Translation::factory()->count(3)->create(['locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);

        $result = $this->service->getAll();

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertCount(3, $result);
    }

    /**
     * Test getting all translations with search filter
     */
    public function testGetAllWithSearchFilter()
    {
        Translation::factory()->create(['key' => 'hello', 'content' => 'Hello', 'locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);
        Translation::factory()->create(['key' => 'world', 'content' => 'World', 'locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);

        $result = $this->service->getAll(['search' => 'hello']);

        $this->assertCount(1, $result);
        $this->assertEquals('hello', $result->first()->key);
    }

    /**
     * Test getting all translations with tag filter
     */
    public function testGetAllWithTagFilter()
    {
        $tag2 = Tag::factory()->create(['name' => 'desktop']);
        Translation::factory()->create(['locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);
        Translation::factory()->create(['locale_id' => $this->locale->id, 'tag_id' => $tag2->id]);

        $result = $this->service->getAll(['tag' => 'mobile']);

        $this->assertCount(1, $result);
    }

    /**
     * Test creating a new translation
     */
    public function testCreate()
    {
        $data = ['key' => 'hello', 'content' => 'Hello', 'locale_id' => $this->locale->id, 'tag_id' => $this->tag->id];

        $result = $this->service->create($data);

        $this->assertInstanceOf(Translation::class, $result);
        $this->assertEquals('hello', $result->key);
        $this->assertDatabaseHas('translations', $data);
    }

    /**
     * Test finding a translation by ID
     */
    public function testFind()
    {
        $translation = Translation::factory()->create(['locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);

        $result = $this->service->find($translation->id);

        $this->assertInstanceOf(Translation::class, $result);
        $this->assertEquals($translation->id, $result->id);
    }

    /**
     * Test updating an existing translation
     */
    public function testUpdate()
    {
        $translation = Translation::factory()->create(['locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);
        $data = ['content' => 'Updated Hello'];

        $result = $this->service->update($translation, $data);

        $this->assertInstanceOf(Translation::class, $result);
        $this->assertEquals('Updated Hello', $result->content);
    }

    /**
     * Test deleting a translation
     */
    public function testDelete()
    {
        $translation = Translation::factory()->create(['locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);

        $this->service->delete($translation);

        $this->assertDatabaseMissing('translations', ['id' => $translation->id]);
    }

    /**
     * Test searching translations
     */
    public function testSearch()
    {
        Translation::factory()->create(['key' => 'hello', 'locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);
        Translation::factory()->create(['key' => 'world', 'locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);

        $result = $this->service->search(['key' => 'hello']);

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(1, $result);
        $this->assertEquals('hello', $result->first()->key);
    }

    /**
     * Test exporting translations
     */
    public function testExport()
    {
        Translation::factory()->create(['key' => 'hello', 'content' => 'Hello', 'locale_id' => $this->locale->id, 'tag_id' => $this->tag->id]);

        $expected = ['en' => ['mobile' => ['hello' => 'Hello']]];

        $dbResults = [(object)['locale_code' => 'en', 'tag_name' => 'mobile', 'key' => 'hello', 'content' => 'Hello']];

        DB::shouldReceive('select')->with(Mockery::on(function ($query) {
            return strpos($query, 'SELECT l.code as locale_code') !== false;
        }))->andReturn($dbResults);

        Cache::shouldReceive('remember')->with('translations_export', 300, Mockery::type('Closure'))->andReturnUsing(function ($key, $ttl, $callback) {
            return $callback();
        });

        $result = $this->service->export();

        $this->assertEquals($expected, $result);
    }
}