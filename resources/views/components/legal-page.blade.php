@props(['title', 'date' => null, 'datetime' => null, 'publisher', 'sections', 'relatedUrl', 'relatedTitle'])

<div class="kv-legal-frame">
  <div class="kv-legal">
    <section class="kv-legal__header" aria-labelledby="legal-title">
      <div class="kv-legal__shell">
        <h1 id="legal-title">{{ $title }}</h1>
        <p class="kv-legal__meta">
          <span>{{ $publisher }}</span>
          @if ($date && $datetime)
            <span>Last updated <time datetime="{{ $datetime }}">{{ $date }}</time></span>
          @endif
        </p>
      </div>
    </section>

    <div class="kv-legal__shell kv-legal__layout">
      <nav class="kv-legal__nav" aria-labelledby="legal-contents">
        <h2 id="legal-contents">On this page</h2>
        <ol>
          @foreach ($sections as $id => $heading)
            <li><a href="#{{ $id }}">{{ $heading }}</a></li>
          @endforeach
        </ol>
        <a class="kv-legal__related" href="{{ $relatedUrl }}">{{ $relatedTitle }}</a>
      </nav>

      <article class="kv-legal__article" aria-label="{{ $title }}">
        {{ $slot }}
      </article>
    </div>
  </div>
</div>
