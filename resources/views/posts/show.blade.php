@extends('layouts.public')

@php
  $published = $post->created_at ?? $post->updated_at;
  $cover = $post->coverImageUrl();
  $excerpt = $post->meta_description ?: Str::limit(strip_tags($post->content), 190);
  $description = $post->meta_description ?: Str::limit(strip_tags($post->content), 160);
  $articleUrl = url()->current();
  $shareUrl = rawurlencode($articleUrl);
  $shareTitle = rawurlencode($post->title);
@endphp

@section('title', $post->meta_title ?: $post->title)
@section('description', $description)
@section('canonical', $post->canonical_url ?: url()->current())

@section('head')
<meta property="og:type" content="article">
<meta property="og:title" content="{{ $post->meta_title ?: $post->title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $post->canonical_url ?: url()->current() }}">
<meta property="og:image" content="{{ $cover ?? asset('assets/img/koru_villa_1.webp') }}">
@if($published)
  <meta property="article:published_time" content="{{ $published->toAtomString() }}">
@endif
<meta name="twitter:card" content="summary_large_image">
@if($post->schema)
  {!! $post->schema !!}
@endif
@endsection

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/css/journal.css') }}">
<script src="{{ asset('assets/js/journal-article.js') }}" defer></script>
@endpush

@section('content')
<div class="kv-journal-progress" aria-hidden="true"><span data-journal-progress></span></div>

<article @class(['kv-journal', 'kv-journal--article', 'kv-journal--cover' => $cover])>
  @if($cover)
    <div class="kv-journal-cover">
      <img src="{{ $cover }}" alt="{{ $post->title }}" fetchpriority="high">
    </div>
  @endif

  <div class="kv-journal-article-body">
    <div class="kv-journal-shell kv-journal-layout">
      <div class="kv-journal-panel kv-journal-reading">
        <div class="kv-journal-article-heading">
          <a class="kv-journal-more" href="{{ route('posts.index') }}">All articles</a>
          <h1>{{ $post->title }}</h1>
          @if($excerpt)
            <p>{{ $excerpt }}</p>
          @endif
        </div>

        <div class="kv-journal-byline">
          <div class="kv-journal-editorial">
            <span class="kv-journal-avatar" aria-hidden="true">KV</span>
            <div>
              <strong>The Koru Ville Editorial</strong>
              <span>Kilawali · Jim Corbett</span>
            </div>
          </div>
          <dl class="kv-journal-stats">
            @if($published)
              <div>
                <dt>Published</dt>
                <dd><time datetime="{{ $published->toDateString() }}">{{ $published->format('M d, Y') }}</time></dd>
              </div>
            @endif
            <div>
              <dt>Reading time</dt>
              <dd>{{ $readMinutes }} min read</dd>
            </div>
          </dl>
        </div>

        <details class="kv-journal-toc kv-journal-toc--inline" data-journal-toc hidden>
          <summary>In this article</summary>
          <ol></ol>
        </details>

        <div @class(['kv-journal-prose', 'kv-journal-prose--plain' => strip_tags($post->content) === $post->content]) data-journal-content>
          {!! $post->content !!}
        </div>

        <div class="kv-journal-share">
          <p>Share this story</p>
          <div class="kv-journal-share__links">
            <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&amp;url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer">X</a>
            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer">Facebook</a>
            <button type="button" data-journal-copy="{{ $articleUrl }}">Copy link</button>
          </div>
          <span data-journal-copy-status role="status"></span>
        </div>

        <div class="kv-journal-author kv-journal-editorial">
          <span class="kv-journal-avatar" aria-hidden="true">KV</span>
          <div>
            <strong>The Koru Ville Editorial</strong>
            <p>Field notes on land, location and living around Jim Corbett, written by the team behind The Koru Ville in Kilawali.</p>
          </div>
          <a class="kv-journal-more" href="{{ route('posts.index') }}">All stories</a>
        </div>

        @if($prevPost || $nextPost)
          <nav class="kv-journal-neighbors" aria-label="Article navigation">
            @if($prevPost)
              <a href="{{ route('posts.show', $prevPost) }}"><span>Previous story</span><strong>{{ $prevPost->title }}</strong></a>
            @endif
            @if($nextPost)
              <a href="{{ route('posts.show', $nextPost) }}"><span>Next story</span><strong>{{ $nextPost->title }}</strong></a>
            @endif
          </nav>
        @endif
      </div>

      <aside class="kv-journal-aside" aria-label="Article contents and site visits">
        <details class="kv-journal-panel kv-journal-toc kv-journal-toc--sidebar" data-journal-toc open hidden>
          <summary>In this article</summary>
          <ol></ol>
        </details>
        <section class="kv-journal-visit-sidebar" aria-labelledby="article-sidebar-title">
          <span class="eyebrow">The Koru Ville</span>
          <h2 id="article-sidebar-title">Walk the land before you decide</h2>
          <p>RERA-registered residential plots in Kilawali, fifteen minutes from the Phato Gate of Jim Corbett.</p>
          <button type="button" class="gold-btn" data-kv-open="offer">Book a site visit</button>
          <a href="tel:+918377000300">+91 8377 000300</a>
        </section>
      </aside>
    </div>
  </div>

  @if($recentPosts->isNotEmpty())
    <section class="kv-journal-related" aria-labelledby="article-related-title">
      <div class="kv-journal-shell">
        <div class="kv-journal-related__heading">
          <div>
            <span class="eyebrow">Keep reading</span>
            <h2 id="article-related-title">More from the journal</h2>
          </div>
          <a class="kv-journal-visit__pricing" href="{{ route('posts.index') }}">All articles</a>
        </div>
        <div class="kv-journal-grid">
          @foreach($recentPosts as $relatedPost)
            @include('partials.journal.card', ['post' => $relatedPost])
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <section class="kv-journal-visit" aria-labelledby="article-visit-title">
    <div class="kv-journal-shell">
      <div class="kv-journal-visit__card kv-journal-article-cta">
        <div class="kv-journal-visit__copy">
          <p class="eyebrow">Ready to see it in person?</p>
          <h2 id="article-visit-title">Plots at the gateway to Jim Corbett</h2>
          <p>Share your details and our team will call with availability, pricing and a site-visit slot.</p>
        </div>
        <div class="kv-journal-visit__actions">
          <button type="button" class="gold-btn" data-kv-open="offer">Enquire About Plots</button>
          <a class="kv-journal-visit__pricing" href="{{ route('posts.index') }}">Back to the Blog</a>
        </div>
      </div>
    </div>
  </section>
</article>
@endsection
