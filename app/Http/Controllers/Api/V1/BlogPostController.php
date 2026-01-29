<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with(['category', 'author'])
            ->where('status', 'published')
            ->orderByDesc('created_at');

        if ($request->filled('search')) {
            $search = '%' . $request->input('search') . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('excerpt', 'like', $search)
                    ->orWhere('content', 'like', $search);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('categoryId')) {
            $query->where('blog_category_id', $request->input('categoryId'));
        }

        $posts = $query->paginate(10);


        // Transform posts to include media image URL and limit author fields
        $posts->getCollection()->transform(function ($post) {
            $postArray = $post->toArray();
            $postArray['featured_image_url'] = $post->getFirstMediaUrl('featured_image');
            if (isset($postArray['author'])) {
                $author = $postArray['author'];
                $postArray['author'] = [
                    'id' => $author['id'] ?? null,
                    'first_name' => $author['first_name'] ?? null,
                    'middle_name' => $author['middle_name'] ?? null,
                    'last_name' => $author['last_name'] ?? null,
                ];
            }
            return $postArray;
        });

        return response()->json($posts);
    }

    public function show($identifier)
    {
        $post = BlogPost::with(['category', 'author'])
            ->where('status', 'published')
            ->where(function ($query) use ($identifier) {
                $query->where('id', $identifier)
                    ->orWhere('slug', $identifier);
            })
            ->first();

        if (! $post) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $postArray = $post->toArray();
        $postArray['featured_image_url'] = $post->getFirstMediaUrl('featured_image');
        if (isset($postArray['author'])) {
            $author = $postArray['author'];
            $postArray['author'] = [
                'id' => $author['id'] ?? null,
                'first_name' => $author['first_name'] ?? null,
                'middle_name' => $author['middle_name'] ?? null,
                'last_name' => $author['last_name'] ?? null,
            ];
        }

        return response()->json($postArray);
    }
}
