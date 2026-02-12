<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Article::query()->with(['source', 'category']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($qry) use ($q) {
                $qry->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%");
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('published_at', '>=', $request->input('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('published_at', '<=', $request->input('to'));
        }

        if ($request->filled('sources')) {
            $ids = is_array($request->input('sources')) ? $request->input('sources') : explode(',', $request->input('sources'));
            $query->whereIn('source_id', array_map('intval', $ids));
        }
        if ($request->filled('categories')) {
            $ids = is_array($request->input('categories')) ? $request->input('categories') : explode(',', $request->input('categories'));
            $query->whereIn('category_id', array_map('intval', $ids));
        }
        if ($request->filled('authors')) {
            $authors = is_array($request->input('authors')) ? $request->input('authors') : explode(',', $request->input('authors'));
            $query->where(function ($qry) use ($authors) {
                foreach ($authors as $author) {
                    $qry->orWhere('author', 'like', '%'.trim($author).'%');
                }
            });
        }

        $query->orderByDesc('published_at')->orderByDesc('created_at');

        $perPage = min((int) $request->input('per_page', 15), 100);
        $articles = $query->paginate($perPage);

        return response()->json($articles);
    }

    public function show(Article $article): JsonResponse
    {
        $article->load(['source', 'category']);

        return response()->json($article);
    }
}
