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

<article class="kv-journal kv-journal--article">
  <div class="kv-journal-article-hero">
    <div @class(['kv-journal-shell', 'kv-journal-hero-layout', 'kv-journal-hero-layout--with-cover' => $cover])>
      <div class="kv-journal-article-heading">
        <nav class="kv-journal-article-crumbs" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Home</a>
          <a href="{{ route('posts.index') }}">Blog</a>
        </nav>
        <h1>{{ $post->title }}</h1>
        @if($excerpt)
          <p>{{ $excerpt }}</p>
        @endif
      </div>

      @if($cover)
        <div class="kv-journal-cover">
          <img src="{{ $cover }}" alt="{{ $post->title }}" fetchpriority="high">
        </div>
      @endif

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
    </div>
  </div>

  <div class="kv-journal-article-body">
    <div class="kv-journal-shell kv-journal-layout">
      <nav class="kv-journal-share" aria-label="Share this article">
        <div class="share">
          <button type="button" data-journal-copy="{{ $articleUrl }}" aria-label="Copy link" title="Copy link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M10 13a4 4 0 0 0 6 .6l4-4a4 4 0 0 0-5.7-5.7L12 6m0 12-2.3 2.1a4 4 0 0 1-5.7-5.7l4-4a4 4 0 0 1 6 .6"/></svg>
          </button>
          <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp" title="WhatsApp">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 12a8.5 8.5 0 0 1-12.7 7.4L3.5 21l1.4-4.5A8.5 8.5 0 1 1 20.5 12Z"/><path d="M9 8.5c-1 0-1.3 1.2-.8 2.4.7 1.8 2.2 3.4 4.1 4.2 1.4.6 2.7.2 2.7-.8l-2.2-1.2-.9.8a6 6 0 0 1-2.3-2.3l.7-.9L9 8.5Z"/></svg>
          </a>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn" title="LinkedIn">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm6.5 0h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05C21 8.65 22 10.7 22 14v7h-4v-6.2c0-1.5-.03-3.4-2.07-3.4-2.07 0-2.38 1.6-2.38 3.3V21h-4V9Z"/></svg>
          </a>
          <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&amp;url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X" title="X">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="m4 20 6.6-7.6m2.8-2.8L20 4M4 4h4l12 16h-4L4 4Z"/></svg>
          </a>
          <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook" title="Facebook">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 21v-7h2.4l.4-3H14V9.2c0-.9.3-1.5 1.6-1.5H17V5.1c-.3 0-1.3-.1-2.4-.1-2.2 0-4 1.4-4 4.1V11H8v3h2.6v7H14Z"/></svg>
          </a>
        </div>
        <span class="kv-journal-share__status" data-journal-copy-status role="status"></span>
      </nav>

      <div class="kv-journal-panel kv-journal-reading">
        <details class="kv-journal-toc kv-journal-toc--inline" data-journal-toc hidden>
          <summary>In this article</summary>
          <ol></ol>
        </details>

        <div @class(['kv-journal-prose', 'kv-journal-prose--plain' => strip_tags($post->content) === $post->content]) data-journal-content>
          {!! $post->content !!}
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

      <aside class="kv-journal-aside" aria-label="Article contents">
        <details class="kv-journal-panel kv-journal-toc kv-journal-toc--sidebar" data-journal-toc open hidden>
          <summary>In this article</summary>
          <ol></ol>
        </details>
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
