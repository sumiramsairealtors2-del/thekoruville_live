<?php

namespace App\Http\Controllers;

use App\Models\WebsitePost;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $search = is_string($search) ? trim($search) : '';

        $page = filter_var($request->input('page'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => intdiv(PHP_INT_MAX, 6)],
        ]) ?: 1;
        $published = WebsitePost::published();
        $posts = (clone $published)
            ->when($search !== '', function ($query) use ($search) {
                $pattern = '%'.$search.'%';

                $query->where(function ($matches) use ($pattern) {
                    $matches->whereLike('title', $pattern)
                        ->orWhereLike('meta_description', $pattern)
                        ->orWhereLike('content', $pattern);
                });
            })
            ->latest()->orderByDesc('id')->paginate(6, ['*'], 'page', $page);

        if ($request->ajax()) {
            return view('partials.journal.results', compact('posts', 'search'));
        }

        $recentPosts = $published->latest()->orderByDesc('id')->limit(3)->get();

        return view('posts.index', compact('posts', 'search', 'recentPosts'));
    }

    public function show(string $post)
    {
        $post = WebsitePost::published()->where('slug', $post)->firstOrFail();

        $otherPosts = WebsitePost::published()->whereKeyNot($post->id);
        $recentPosts = (clone $otherPosts)->latest()->orderByDesc('id')->limit(3)->get();
        $prevPost = $post->created_at ? $this->adjacentPost($post, '<', 'desc') : null;
        $nextPost = $post->created_at ? $this->adjacentPost($post, '>', 'asc') : null;
        $readMinutes = max(1, (int) ceil(str_word_count(html_entity_decode(strip_tags($post->content))) / 200));

        return view('posts.show', compact('post', 'readMinutes', 'recentPosts', 'prevPost', 'nextPost'));
    }

    private function adjacentPost(WebsitePost $post, string $comparison, string $direction): ?WebsitePost
    {
        return WebsitePost::published()
            ->where(function ($query) use ($post, $comparison) {
                $query->where('created_at', $comparison, $post->created_at)
                    ->orWhere(function ($sameDate) use ($post, $comparison) {
                        $sameDate->where('created_at', $post->created_at)
                            ->where('id', $comparison, $post->id);
                    });
            })
            ->orderBy('created_at', $direction)
            ->orderBy('id', $direction)
            ->first();
    }
}
