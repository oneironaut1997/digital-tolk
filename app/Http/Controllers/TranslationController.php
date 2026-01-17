<?php

namespace App\Http\Controllers;

use App\Services\TranslationService;
use App\Models\Translation;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Http\Resources\TranslationResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * Controller for handling translation API endpoints.
 *
 * This controller manages CRUD operations, search, and export for translations.
 */
class TranslationController extends Controller
{
    /**
     * The translation service instance.
     *
     * @var TranslationService
     */
    protected TranslationService $translationService;

    /**
     * Create a new controller instance.
     *
     * @param TranslationService $translationService
     */
    public function __construct(TranslationService $translationService)
    {
        $this->translationService = $translationService;
    }

    /**
     * Display a paginated list of translations.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'tag', 'per_page']);
        $translations = $this->translationService->getAll($filters);
        return TranslationResource::collection($translations)->response();
    }

    /**
     * Store a newly created translation.
     *
     * @param StoreTranslationRequest $request
     * @return TranslationResource
     */
     public function store(StoreTranslationRequest $request): TranslationResource
    {
        $translation = $this->translationService->create($request->validated());
        return new TranslationResource($translation);
    }

    /**
     * Display the specified translation.
     *
     * @param Translation $translation
     * @return TranslationResource
     */
     public function show(Translation $translation): TranslationResource
    {
        $translation = $this->translationService->find($translation->id);
        return new TranslationResource($translation);
    }

    /**
     * Update the specified translation.
     *
     * @param UpdateTranslationRequest $request
     * @param Translation $translation
     * @return TranslationResource
     */
     public function update(UpdateTranslationRequest $request, Translation $translation): TranslationResource
    {
        $translation = $this->translationService->update($translation, $request->validated());
        return new TranslationResource($translation);
    }

    /**
     * Remove the specified translation.
     *
     * @param Translation $translation
     * @return JsonResponse
     */
    public function destroy(Translation $translation): JsonResponse
    {
        $this->translationService->delete($translation);
        return response()->json(['message' => 'Translation deleted']);
    }

    /**
     * Search translations based on filters.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $filters = $request->only(['key', 'content', 'tag', 'locale']);
        $translations = $this->translationService->search($filters);
        return TranslationResource::collection($translations)->response();
    }

    /**
     * Export all translations as JSON.
     *
     * @return JsonResponse
     */
    public function export(): JsonResponse
    {
        $grouped = $this->translationService->export();
        return response()->json($grouped);
    }
}