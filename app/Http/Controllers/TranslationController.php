<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreTranslationRequest;
use App\Http\Requests\UpdateTranslationRequest;
use App\Models\Translation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TranslationController extends Controller
{
    public function index(Request $request)
    {
        $query = Translation::query();

        if ($request->filled('key')) {
            $query->where('key', 'like', '%' . $request->key . '%');
        }

        if ($request->filled('locale')) {
            $query->where('locale', $request->locale);
        }

        if ($request->filled('tag')) {
            $query->whereJsonContains('tags', $request->tag);
        }

        if ($request->filled('content')) {
            $query->where('value', 'like', '%' . $request->content . '%');
        }

        $perPage = (int) $request->get('per_page', 25);
        $perPage = max(1, min(200, $perPage));

        $result = $query->orderBy('key')->paginate($perPage);

        return response()->json($result);
    }

    public function show(Translation $translation)
    {
        return response()->json($translation);
    }

    public function store(StoreTranslationRequest $request)
    {
        $payload = $request->only(['key', 'locale', 'value', 'tags']);
        $translation = Translation::updateOrCreate(
            ['key' => $payload['key'], 'locale' => $payload['locale']],
            ['value' => $payload['value'], 'tags' => $payload['tags'] ?? []]
        );

        Cache::forget("translations_{$translation->locale}");

        return response()->json($translation, 201);
    }

    public function update(UpdateTranslationRequest $request, Translation $translation)
    {
        $translation->fill($request->only(['value', 'tags']));
        $translation->save();

        Cache::forget("translations_{$translation->locale}");

        return response()->json($translation);
    }

    // JSON export for frontend (Vue)
    public function export($locale, Request $request)
    {
        $cacheKey = "translations_{$locale}";

        // To ensure latest always, set small TTL or use cache invalidation on writes (we already do)
        $translations = Cache::remember($cacheKey, 300, function () use ($locale) {
            return Translation::where('locale', $locale)
                ->orderBy('key')
                ->pluck('value', 'key')
                ->toArray();
        });

        return response()->json($translations);
    }
}
