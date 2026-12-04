<?php

namespace App\Http\Controllers;

use App\Models\WebsitePost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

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

    public function thumbnail(Request $request, string $post, string $version)
    {
        $post = WebsitePost::published()->findOrFail($post);
        abort_unless($post->image && hash_equals($post->thumbnailVersion(), $version), 404);

        $path = Storage::disk('public')->path(ltrim($post->image, '/'));
        abort_unless(is_file($path), 404);

        $headers = ['Cache-Control' => 'public, max-age=86400'];
        $thumbnail = null;

        if (function_exists('imagewebp')) {
            $thumbnail = Cache::store('file')->remember(
                'journal-thumbnail:'.$post->id.':'.$version,
                now()->addDays(7),
                fn () => $this->makeThumbnail($path),
            );
        }

        if ($thumbnail === null) {
            return redirect()->to($post->coverImageUrl(), 302, ['Cache-Control' => 'no-store']);
        }

        $response = response($thumbnail, 200, $headers + ['Content-Type' => 'image/webp']);
        $response->setEtag($version);
        $response->isNotModified($request);

        return $response;
    }

    private function makeThumbnail(string $path): ?string
    {
        $size = @getimagesize($path);
        if (!$size || $size[0] * $size[1] > 24_000_000) {
            return null;
        }

        $image = match ($size[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default => false,
        };
        if (!$image) {
            return null;
        }

        $scale = min(1, 768 / max($size[0], $size[1]));
        $thumbnail = imagescale($image, max(1, (int) round($size[0] * $scale)), max(1, (int) round($size[1] * $scale)));
        if (!$thumbnail) {
            return null;
        }

        imagepalettetotruecolor($thumbnail);
        imagesavealpha($thumbnail, true);
        ob_start();
        $encoded = imagewebp($thumbnail, null, 77);
        $bytes = ob_get_clean();

        return $encoded && $bytes !== '' ? $bytes : null;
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
