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

@push('styles')
<style>
    /* =========================================================
       BLOG PAGE
       ========================================================= */

    .blog-container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 20px;
        box-sizing: border-box;
    }

    /* ============ HERO ============ */
    .blog-hero {
        padding: 64px 0 32px;
        text-align: center;
    }
    .blog-hero .blog-h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(28px, 5vw, 48px);
        line-height: 1.15;
        margin: 12px 0;
        color: #313922;
    }
    .blog-hero .blog-h1 em {
        color: #8A8F69;
        font-style: normal;
    }
    .blog-hero .blog-lede {
        max-width: 680px;
        margin: 0 auto;
        font-size: clamp(15px, 2vw, 18px);
        line-height: 1.6;
        color: #5a5a45;
    }

    /* ============ LISTING ============ */
    .blog-listing {
        padding: 20px 0 64px;
    }

    /* ============ HEADER STACK ============ */
    .blog-header-stack {
        text-align: center;
        max-width: 720px;
        margin: 0 auto 35px;
    }
    .blog-header-stack .eyebrow {
        display: block;
        margin-bottom: 14px;
        font-family: 'Jost', sans-serif;
        text-transform: uppercase;
        letter-spacing: 0.28em;
        font-size: 12px;
        color: #8A8F69;
        font-weight: 500;
    }
    .blog-latest-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(26px, 4vw, 40px);
        font-weight: 600;
        line-height: 1.2;
        color: #313922;
        margin: 0 0 14px;
    }
    .blog-latest-subtitle {
        font-size: 15px;
        line-height: 1.7;
        color: #5a5a45;
        margin: 0;
        font-weight: 300;
    }

    /* ============ LAYOUT GRID ============ */
    .blog-layout-grid {
        display: grid;
        grid-template-columns: minmax(0, 2.2fr) minmax(300px, 1fr);
        gap: 40px;
        align-items: start;
    }

    .blog-main { min-width: 0; }

    .blog-sidebar {
        width: 100%;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    /* ============ SEARCH BAR ============ */
    .blog-search-form {
        display: flex;
        width: 100%;
        margin: 0 0 25px 0;
        height: 50px;
    }
    .blog-search-input {
        flex: 1;
        min-width: 0;
        padding: 0 16px;
        border: 1px solid #ddd5b8;
        border-right: none;
        border-radius: 6px 0 0 6px;
        outline: none;
        background: #fff;
        font-size: 14px;
        font-family: inherit;
        color: #313922;
        box-sizing: border-box;
    }
    .blog-search-input:focus { border-color: #8A8F69; }
    .blog-search-btn {
        flex: 0 0 50px;
        width: 50px;
        border: 1px solid #8A8F69;
        cursor: pointer;
        border-radius: 0 6px 6px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #8A8F69;
        color: #fff;
        transition: background 0.25s ease;
    }
    .blog-search-btn:hover { background: #7B825D; }
    .blog-search-btn svg { width: 18px; height: 18px; }

    /* ============ BLOG GRID ============ */
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 28px;
    }

    .blog-card {
        background: #fff;
        border: 1px solid #eee5c8;
        border-radius: 4px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        min-width: 0;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .blog-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 35px rgba(49, 57, 34, 0.1);
    }

    .blog-card-media {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        position: relative;
    }
    .blog-card-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .blog-card:hover .blog-card-media img { transform: scale(1.04); }
    .blog-card-media-fallback {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ebe4cc;
        color: #8A8F69;
    }
    .blog-card-media-fallback svg { width: 50px; height: 50px; }
    .blog-card-tag {
        position: absolute;
        left: 12px;
        bottom: 12px;
        padding: 5px 10px;
        font-size: 11px;
        border-radius: 20px;
        background: #313922;
        color: #ebe4cc;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }

    .blog-card-body {
        padding: 18px 18px 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .blog-card-date {
        display: block;
        margin-bottom: 7px;
        font-size: 11px;
        color: #8A8F69;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        font-weight: 500;
    }
    .blog-card-title {
        margin: 0 0 10px;
        font-family: 'Cormorant Garamond', serif;
        font-size: 21px;
        line-height: 1.3;
        font-weight: 600;
        color: #313922;
    }
    .blog-card-title a {
        text-decoration: none;
        color: inherit;
        transition: color 0.25s ease;
    }
    .blog-card-title a:hover { color: #8A8F69; }
    .blog-card-excerpt {
        margin: 0;
        font-size: 14px;
        line-height: 1.65;
        color: #5a5a45;
        font-weight: 300;
    }
    .blog-card-footer {
        display: flex;
        align-items: center;
        padding: 12px 18px 18px;
        border-top: 1px solid #f0ebd9;
        margin-top: auto;
    }
    .blog-read-more {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 12px;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-weight: 600;
        color: #313922;
        transition: color 0.25s ease;
    }
    .blog-read-more:hover { color: #8A8F69; }
    .blog-read-more svg {
        width: 17px;
        height: 17px;
        transition: transform 0.25s ease;
    }
    .blog-read-more:hover svg { transform: translateX(4px); }

    /* ============ FORM CARD ============ */
    .blog-form-card {
        background: #fff;
        border: 1px solid #eee5c8;
        border-radius: 4px;
        padding: 28px 24px;
        box-shadow: 0 10px 30px rgba(49, 57, 34, 0.06);
        box-sizing: border-box;
    }
    .blog-form-card .eyebrow {
        display: block;
        margin-bottom: 18px;
        font-family: 'Jost', sans-serif;
        text-transform: uppercase;
        letter-spacing: 0.28em;
        font-size: 12px;
        color: #8A8F69;
        font-weight: 500;
    }

    .blog-enquiry-form .blog-field { margin-bottom: 16px; }
    .blog-enquiry-form label {
        display: block;
        font-size: 11px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #8a8a68;
        margin-bottom: 7px;
    }
    .blog-enquiry-form input,
    .blog-enquiry-form textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #ded8bd;
        border-radius: 2px;
        font-family: inherit;
        font-size: 14px;
        background: #ebe4cc;
        color: #313922;
        box-sizing: border-box;
        transition: border-color 0.25s ease, background 0.25s ease;
    }
    .blog-enquiry-form input:focus,
    .blog-enquiry-form textarea:focus {
        outline: none;
        border-color: #8A8F69;
        background: #fff;
    }
    .blog-form-submit {
        width: 100%;
        padding: 14px;
        background: #313922;
        color: #fff;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        font-size: 13px;
        font-weight: 600;
        border-radius: 2px;
        border: 0;
        cursor: pointer;
        margin-top: 6px;
        transition: background 0.3s ease;
    }
    .blog-form-submit:hover { background: #8A8F69; }
    .blog-form-disclaimer {
        font-size: 11px;
        color: #a6a681;
        text-align: center;
        margin-top: 14px;
        line-height: 1.5;
    }

    /* ============ EMPTY STATE ============ */
    .blog-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 50px 20px;
        color: #8A8F69;
    }
    .blog-empty svg {
        width: 50px;
        height: 50px;
        margin-bottom: 12px;
    }

    /* ============ PAGINATION ============ */
    .blog-pagination {
        margin-top: 40px;
        display: flex;
        justify-content: center;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 900px) {
        .blog-layout-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        .blog-sidebar { order: 2; }
        .blog-main { order: 1; }
        .blog-form-card {
            max-width: 650px;
            margin: 0 auto;
        }
        .blog-search-form {
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 25px;
        }
    }

    @media (max-width: 600px) {
        .blog-container {
            padding-left: 16px;
            padding-right: 16px;
        }
        .blog-hero { padding: 40px 0 25px; }
        .blog-hero .blog-h1 { font-size: 31px; }
        .blog-latest-title { font-size: 26px; }
        .blog-latest-subtitle { font-size: 14px; }
        .blog-header-stack { margin-bottom: 25px; }
        .blog-listing { padding: 15px 0 45px; }
        .blog-grid {
            grid-template-columns: 1fr;
            gap: 25px;
        }
        .blog-card-media { aspect-ratio: 16 / 10; }
        .blog-card-title { font-size: 19px; }
        .blog-card-excerpt { font-size: 13px; }
        .blog-search-form { margin-bottom: 20px; }
    }
</style>
@endpush

@section('content')

{{-- =========================================================
HERO
========================================================= --}}
<section class="blog-hero reveal">
    <div class="blog-container">
        <span class="eyebrow">The Koru Ville &middot; Blog</span>
        <h1 class="blog-h1">The Koru Ville <em>Blog</em></h1>
        <p class="blog-lede">
            Guides, location intelligence, and honest answers for anyone evaluating residential
            plots near Jim Corbett &mdash; written by the team behind The Koru Ville in Kilawali, Uttarakhand.
        </p>
    </div>
</section>

{{-- =========================================================
BLOG LISTING
========================================================= --}}
<section class="blog-listing">
    <div class="blog-container">

        {{-- HEADER — INLINE MARGIN FOR GUARANTEED GAP --}}
        <div class="blog-header-stack reveal" style="margin-bottom: 35px;">
            <span class="eyebrow">Latest Articles</span>
            <h2 class="blog-latest-title">Insights on Land, Location &amp; Living</h2>
            <p class="blog-latest-subtitle">
                Fresh perspectives on residential plots near Jim Corbett, buying guides,
                and everything you need to know about owning land in the Kilawali belt.
            </p>
        </div>

        {{-- MAIN + SIDEBAR --}}
        <div class="blog-layout-grid">

            {{-- LEFT: BLOG CARDS --}}
            <main class="blog-main">
                <div class="blog-grid">

                    @forelse($posts as $post)
                        <article class="blog-card reveal">
                            <a href="{{ route('posts.show', $post) }}" class="blog-card-media">
                                @if($post->image)
                                    <img
                                        src="{{ asset('storage/app/public/' . $post->image) }}"
                                        alt="{{ $post->title }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="blog-card-media-fallback">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                                            <rect x="3" y="5" width="18" height="14" rx="1"/>
                                            <circle cx="8.5" cy="10" r="1.6"/>
                                            <path d="M21 15l-5-5-9 9"/>
                                        </svg>
                                    </div>
                                @endif

                                @if($post->category ?? false)
                                    <span class="blog-card-tag">{{ $post->category }}</span>
                                @endif
                            </a>

                            <div class="blog-card-body">
                                <span class="blog-card-date">
                                    {{ $post->created_at->format('M d, Y') }}
                                </span>
                                <h2 class="blog-card-title">
                                    <a href="{{ route('posts.show', $post) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                <p class="blog-card-excerpt">
                                    {{ $post->meta_description ?? Str::limit($post->content, 120) }}
                                </p>
                            </div>

                            <div class="blog-card-footer">
                                <a href="{{ route('posts.show', $post) }}" class="blog-read-more">
                                    Read More
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14M13 6l6 6-6 6"/>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @empty
                        <div class="blog-empty">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2">
                                <rect x="3" y="4" width="18" height="16" rx="1"/>
                                <path d="M7 8h10M7 12h10M7 16h6"/>
                            </svg>
                            <p>No articles published yet. Check back soon.</p>
                        </div>
                    @endforelse

                </div>

                @if($posts->hasPages())
                    <div class="blog-pagination reveal">
                        {{ $posts->links() }}
                    </div>
                @endif
            </main>

            {{-- RIGHT: SEARCH BAR + FORM --}}
            <aside class="blog-sidebar reveal">

                {{-- SEARCH BAR — INLINE MARGIN FOR GUARANTEED GAP --}}
                <form
                    action="{{ route('posts.index') }}"
                    method="GET"
                    class="blog-search-form"
                    style="margin-bottom: 25px;"
                >
                    <input
                        type="text"
                        name="search"
                        placeholder="Search articles..."
                        value="{{ request('search') }}"
                        class="blog-search-input"
                        aria-label="Search articles"
                    >
                    <button type="submit" class="blog-search-btn" aria-label="Search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="M21 21l-4.35-4.35"/>
                        </svg>
                    </button>
                </form>

                {{-- FORM CARD --}}
                <div class="blog-form-card">
                    <span class="eyebrow">Get In Touch</span>

                    <form id="blogEnquiryForm" class="blog-enquiry-form" novalidate>

                        <div class="blog-field">
                            <label for="bgName">Full Name</label>
                            <input type="text" id="bgName" name="name">
                            <span class="blog-err-msg" id="bgNameErr">Please enter your full name</span>
                        </div>

                        <div class="blog-field">
                            <label for="bgEmail">Email</label>
                            <input type="email" id="bgEmail" name="email">
                            <span class="blog-err-msg" id="bgEmailErr">Please enter a valid email</span>
                        </div>

                        <div class="blog-field">
                            <label for="bgPhone">Phone</label>
                            <input type="tel" id="bgPhone" name="phone">
                            <span class="blog-err-msg" id="bgPhoneErr">Please enter a valid phone number</span>
                        </div>

                        <div class="blog-field">
                            <label for="bgMessage">Message</label>
                            <textarea id="bgMessage" name="message" rows="3" placeholder="Optional"></textarea>
                        </div>

                        <button type="submit" class="blog-form-submit">Send Enquiry</button>

                        <p class="blog-form-disclaimer">
                            By submitting, you agree to be contacted about Sumiram Sai Realtors.
                            No spam, ever.
                        </p>
                    </form>
                </div>
            </aside>

        </div>

    </div>
</section>

@endsection