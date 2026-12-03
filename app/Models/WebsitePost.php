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
        return $this->image ? asset('storage/app/public/' . ltrim($this->image, '/')) : null;
    }

    public function homepageImageUrl(): ?string
    {
        return $this->coverImageUrl();
    }
}
