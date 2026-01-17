<?php

namespace App\Services;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Service class for handling translation business logic.
 *
 * This class encapsulates operations related to translations,
 * including CRUD, search, and export functionalities.
 */
class TranslationService
{
    /**
     * Get all translations with optional filters.
     *
     * @param array $filters Optional filters for search, tag, and per_page.
     * @return LengthAwarePaginator Paginated list of translations.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Translation::with(['locale', 'tag']);

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where('key', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
        }

        if (isset($filters['tag'])) {
            $query->whereHas('tag', function ($q) use ($filters) {
                $q->where('name', $filters['tag']);
            });
        }

        $perPage = $filters['per_page'] ?? 50;
        return $query->paginate($perPage);
    }

    /**
     * Create a new translation.
     *
     * @param array $data Validated data for creating translation.
     * @return Translation The created translation instance.
     */
    public function create(array $data): Translation
    {
        return Translation::create($data);
    }

    /**
     * Find a translation by ID.
     *
     * @param int $id The translation ID.
     * @return Translation The found translation with relations loaded.
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If not found.
     */
    public function find(int $id): Translation
    {
        return Translation::with(['locale', 'tag'])->findOrFail($id);
    }

    /**
     * Update an existing translation.
     *
     * @param Translation $translation The translation to update.
     * @param array $data Validated data for updating.
     * @return Translation The updated translation instance.
     */
    public function update(Translation $translation, array $data): Translation
    {
        $translation->update($data);
        return $translation;
    }

    /**
     * Delete a translation.
     *
     * @param Translation $translation The translation to delete.
     * @return void
     */
    public function delete(Translation $translation): void
    {
        $translation->delete();
    }

    /**
     * Search translations based on filters.
     *
     * @param array $filters Filters for key, content, tag, locale.
     * @return Collection Collection of matching translations.
     */
    public function search(array $filters): Collection
    {
        $query = Translation::with(['locale', 'tag']);

        if (isset($filters['key'])) {
            $query->where('key', 'like', "%{$filters['key']}%");
        }

        if (isset($filters['content'])) {
            $query->where('content', 'like', "%{$filters['content']}%");
        }

        if (isset($filters['tag'])) {
            $query->whereHas('tag', function ($q) use ($filters) {
                $q->where('name', $filters['tag']);
            });
        }

        if (isset($filters['locale'])) {
            $query->whereHas('locale', function ($q) use ($filters) {
                $q->where('code', $filters['locale']);
            });
        }

        return $query->get();
    }

    /**
     * Export all translations as grouped JSON structure.
     * Always returns updated translations from the database.
     *
     * @return array Grouped translations by locale and tag.
     */
    public function export(): array
    {
        return Cache::remember('translations_export', 300, function () {
            $results = DB::select("
                SELECT l.code as locale_code, t.name as tag_name, tr.key, tr.content
                FROM translations tr
                JOIN locales l ON tr.locale_id = l.id
                JOIN tags t ON tr.tag_id = t.id
                ORDER BY l.code, t.name, tr.key
            ");

            $grouped = [];
            foreach ($results as $row) {
                $grouped[$row->locale_code][$row->tag_name][$row->key] = $row->content;
            }
            return $grouped;
        });
    }

}