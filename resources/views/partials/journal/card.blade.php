<article class="kv-journal-card">
    <a class="kv-journal-card__media" href="{{ route('posts.show', $post) }}" tabindex="-1" aria-hidden="true">
      <img src="{{ $post->coverImageUrl() ?? asset('assets/img/koru_villa_1.webp') }}"
           alt="" loading="lazy" decoding="async">
    </a>
    <div class="kv-journal-card__body">
      @if($date = $post->created_at ?? $post->updated_at)
        <time datetime="{{ $date->toDateString() }}">{{ $date->format('M d, Y') }}</time>
      @endif
      <h3><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
      <p>{{ $post->meta_description ?: Str::limit(strip_tags($post->content), 130) }}</p>
      <a class="kv-journal-more" href="{{ route('posts.show', $post) }}" aria-label="Read more about {{ $post->title }}">Read More</a>
    </div>
  </article>
