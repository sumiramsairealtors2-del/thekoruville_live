@if($paginator->hasPages())
  <nav class="kv-journal-pagination" aria-label="Blog pages">
    @if($paginator->currentPage() > 1)
      <button type="submit" form="journal-search-form" name="page" value="{{ $paginator->currentPage() - 1 }}">Previous</button>
    @endif
    @foreach($elements as $element)
      @if(is_string($element))
        <span aria-hidden="true">{{ $element }}</span>
      @else
        @foreach(array_keys($element) as $page)
          @if($page === $paginator->currentPage())
            <span aria-current="page">{{ $page }}</span>
          @else
            <button type="submit" form="journal-search-form" name="page" value="{{ $page }}" aria-label="Page {{ $page }}">{{ $page }}</button>
          @endif
        @endforeach
      @endif
    @endforeach
    @if($paginator->hasMorePages())
      <button type="submit" form="journal-search-form" name="page" value="{{ $paginator->currentPage() + 1 }}">Next</button>
    @endif
  </nav>
@endif
