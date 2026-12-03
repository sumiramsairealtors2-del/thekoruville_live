<div class="kv-journal-grid" data-journal-page="{{ $posts->currentPage() }}" data-journal-count="{{ $posts->total() }}">
  @forelse($posts as $post)
    @include('partials.journal.card', ['post' => $post])
  @empty
    <p class="kv-journal-panel kv-journal-empty">
      {{ $search !== '' ? 'No articles found for “'.$search.'”.' : 'No articles published yet. Check back soon.' }}
    </p>
  @endforelse
</div>
{{ $posts->onEachSide(1)->links('partials.journal.pagination') }}
