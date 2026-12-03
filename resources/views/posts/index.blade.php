@extends('layouts.public')

@section('title', 'Blog | Residential Plots News & Guides – The Koru Ville')

@section('description', 'Read guides and updates on residential plots near Jim Corbett, Kilawali, and Kashipur — insights from the team at The Koru Ville on land, location, and living.')

@php
$pageSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Blog',
            'name' => 'The Koru Ville Blog',
            'description' => 'Guides and location intelligence on residential plots near Jim Corbett, Kilawali, and Kashipur.',
            'url' => url()->current(),
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Sumiram Sai Realtors',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'G-192, Sector 63',
                    'addressLocality' => 'Noida',
                    'addressRegion' => 'Uttar Pradesh',
                    'addressCountry' => 'IN',
                ],
            ],
        ],
    ],
];
@endphp

@push('page-styles')
<link rel="stylesheet" href="{{ asset('assets/css/journal.css') }}">
<script src="{{ asset('assets/js/journal-listing.js') }}" defer></script>
@endpush

@section('content')
<div class="kv-journal kv-journal--listing">
  <div class="kv-journal-index">
    <div class="kv-journal-hero-frame">
      <section class="kv-journal-hero" aria-labelledby="journal-title">
        <div class="kv-journal-hero__copy">
          <p class="kv-journal-hero__label">The Koru Ville · Journal</p>
          <h1 id="journal-title">The Koru <span>Ville Blog</span></h1>
          <nav class="kv-journal-crumbs" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Blog</span>
          </nav>
        </div>
        <img src="{{ asset('assets/img/journal-hero.webp') }}" alt="" width="1672" height="941" fetchpriority="high">
      </section>
    </div>

    <section class="kv-journal-shell" aria-labelledby="journal-articles">
      <div class="kv-journal-intro">
        <span class="eyebrow">Latest Articles</span>
        <h2 id="journal-articles">Insights on land, location &amp; living</h2>
        <p>Guides, location intelligence and honest answers for anyone evaluating residential plots near Jim Corbett — written by the team behind The Koru Ville in Kilawali, Uttarakhand.</p>
      </div>

      <div class="kv-journal-layout">
        <aside class="kv-journal-aside" aria-label="Explore the blog">
          <div class="kv-journal-panel">
            <h3>Search</h3>
            <form id="journal-search-form" action="{{ route('posts.index') }}" method="POST" class="blog-search-form" role="search">
              @csrf
              <label for="journal-search" class="kv-visually-hidden">Search articles</label>
              <input id="journal-search" type="search" name="search" class="blog-search-input"
                     placeholder="Search articles…" value="{{ $search }}">
              <button type="submit" class="blog-search-btn" aria-label="Search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                  <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/>
                </svg>
              </button>
            </form>
            @include('partials.journal.recent')
          </div>
        </aside>

        <div class="kv-journal-results">
          <p id="journal-results-status" class="kv-visually-hidden" role="status"></p>
          <div id="journal-results">
            @include('partials.journal.results')
          </div>
        </div>
      </div>
    </section>

  </div>

  <section class="kv-journal-visit" aria-labelledby="journal-visit">
    <div class="kv-journal-shell">
      <div class="kv-journal-visit__card">
        <div class="kv-journal-visit__copy">
          <p class="eyebrow">Kilawali, Kashipur · Uttarakhand</p>
          <h2 id="journal-visit">See the plots for yourself</h2>
          <p>Walk the site with our team, compare plot sizes and ask about current availability and pricing.</p>
          <div class="kv-journal-visit__actions">
            <button type="button" class="gold-btn" data-kv-open="offer">Request a Site Visit</button>
            <a class="kv-journal-visit__pricing" href="{{ url('/') }}#layout-price">View Layout &amp; Price</a>
          </div>
        </div>
        <figure class="kv-journal-visit__media">
          <img src="{{ asset('assets/img/journal-hero.webp') }}" width="1672" height="941"
               alt="Architectural rendering of The Koru Ville in Kilawali" loading="lazy" decoding="async">
          <figcaption>Architectural rendering</figcaption>
        </figure>
      </div>
    </div>
  </section>
</div>
@endsection
