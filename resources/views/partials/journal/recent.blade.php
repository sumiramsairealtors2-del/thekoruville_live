@if($recentPosts->isNotEmpty())
  <div class="kv-journal-recent">
    <h3>Recent Posts</h3>
    <ul>
      @foreach($recentPosts as $entry)
        <li>
          <a href="{{ route('posts.show', $entry) }}">
            <img src="{{ $entry->coverImageUrl() ?? asset('assets/img/koru_villa_1.webp') }}"
                 alt="" loading="lazy" decoding="async" width="60" height="57">
            <span>
              @if($date = $entry->created_at ?? $entry->updated_at)
                <time datetime="{{ $date->toDateString() }}">{{ $date->format('M d, Y') }}</time>
              @endif
              <strong>{{ $entry->title }}</strong>
            </span>
          </a>
        </li>
      @endforeach
    </ul>
  </div>
@endif
