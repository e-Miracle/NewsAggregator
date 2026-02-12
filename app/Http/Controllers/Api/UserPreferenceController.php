<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserPreference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserPreferenceController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $preference = $this->resolvePreference($request);

        if ($preference === null) {
            return response()->json([
                'data' => [
                    'selected_sources' => [],
                    'selected_categories' => [],
                    'selected_authors' => [],
                ],
            ]);
        }

        return response()->json([
            'data' => [
                'selected_sources' => $preference->selected_sources ?? [],
                'selected_categories' => $preference->selected_categories ?? [],
                'selected_authors' => $preference->selected_authors ?? [],
            ],
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'selected_sources' => 'nullable|array',
            'selected_sources.*' => 'integer|exists:sources,id',
            'selected_categories' => 'nullable|array',
            'selected_categories.*' => 'integer|exists:categories,id',
            'selected_authors' => 'nullable|array',
            'selected_authors.*' => 'string|max:255',
            'session_key' => 'nullable|string|max:64',
        ]);

        $preference = $this->resolvePreference($request, true);

        if ($preference === null) {
            return response()->json(['message' => 'Cannot save preferences without user or session_key'], 422);
        }

        $preference->fill([
            'selected_sources' => $validated['selected_sources'] ?? $preference->selected_sources,
            'selected_categories' => $validated['selected_categories'] ?? $preference->selected_categories,
            'selected_authors' => $validated['selected_authors'] ?? $preference->selected_authors,
        ]);
        $preference->save();

        return response()->json([
            'data' => [
                'selected_sources' => $preference->selected_sources ?? [],
                'selected_categories' => $preference->selected_categories ?? [],
                'selected_authors' => $preference->selected_authors ?? [],
            ],
        ]);
    }

    private function resolvePreference(Request $request, bool $create = false): ?UserPreference
    {
        $user = $request->user();
        if ($user) {
            $preference = $create
                ? UserPreference::firstOrNew(['user_id' => $user->id])
                : UserPreference::where('user_id', $user->id)->first();
        } else {
            $sessionKey = $request->input('session_key') ?? $request->header('X-Session-Key');
            if (blank($sessionKey)) {
                return null;
            }
            $preference = $create
                ? UserPreference::firstOrNew(['session_key' => $sessionKey])
                : UserPreference::where('session_key', $sessionKey)->first();
        }

        if ($create && $preference !== null && ! $preference->exists) {
            if ($user) {
                $preference->user_id = $user->id;
            } else {
                $preference->session_key = $request->input('session_key') ?? $request->header('X-Session-Key');
            }
            $preference->save();
        }

        return $preference;
    }
}
