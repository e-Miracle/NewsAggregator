<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Source;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Source::query();
        if (! $request->boolean('include_inactive')) {
            $query->where('is_active', true);
        }
        $sources = $query->orderBy('name')->get();

        return response()->json(['data' => $sources]);
    }

    public function show(Source $source): JsonResponse
    {
        return response()->json($source);
    }
}
