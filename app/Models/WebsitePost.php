<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class WebsitePost extends Post
{
    protected $table = 'posts';

    public static function published(): Builder
    {
        return static::query()->where('is_published', true);
    }

    public function coverImageUrl(): ?string
    {
        if (!$this->image) {
            return null;
        }

        // Laravel's public directory exposes the storage symlink. A project-root
        // deployment instead serves the existing public uploads directly.
        $documentRoot = request()->server('DOCUMENT_ROOT');
        $servesPublicDirectory = $documentRoot && realpath($documentRoot) === realpath(public_path());
        $prefix = $servesPublicDirectory ? 'storage/' : 'storage/app/public/';

        return asset($prefix.ltrim($this->image, '/'));
    }

    public function homepageImageUrl(): ?string
    {
        return $this->image ? route('posts.thumbnail', [$this->id, $this->thumbnailVersion()]) : null;
    }

    public function thumbnailVersion(): string
    {
        return substr(hash('sha256', 'card-webp-768-v1:'.$this->image), 0, 16);
    }
}
