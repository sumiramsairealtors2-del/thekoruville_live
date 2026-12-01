@extends('layouts.public')

@section('title', $post->meta_title ?? $post->title)

{{-- ===================================================================
     SEO — pulled straight from the posts table
     (title, slug, meta_title, meta_description, canonical_url, schema)
     If your layout doesn't yet have @stack('meta') inside <head>,
     add it right after the <title> tag in layouts/public.blade.php
     =================================================================== --}}
@push('meta')
    <meta name="description" content="{{ $post->meta_description ?? Str::limit(strip_tags($post->content), 160) }}">
    <link rel="canonical" href="{{ $post->canonical_url ?? url()->current() }}">

    {{-- Open Graph / Twitter --}}
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->meta_title ?? $post->title }}">
    <meta property="og:description" content="{{ $post->meta_description ?? Str::limit(strip_tags($post->content), 160) }}">
    <meta property="og:url" content="{{ $post->canonical_url ?? url()->current() }}">
    @if($post->image)
        <meta property="og:image" content="{{ asset('storage/' . $post->image) }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">

    {{-- structured data --}}
    @if($post->schema)
        <script type="application/ld+json">{!! $post->schema !!}</script>
    @endif
@endpush

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
@endpush

@section('content')
<section class="pd-hero reveal">
    <div class="pd-container">
       
        <span class="eyebrow">Blog</span>
        <h1 class="pd-h1">{{ $post->title }}</h1>
        <p class="pd-meta-row">Published on {{ $post->created_at->format('F d, Y') }}</p>
    </div>
</section>

<section class="pd-body-section">
    <div class="pd-container">
        <div class="pd-layout-grid">

            {{-- ===== main article column ===== --}}
            <div class="pd-main">
                <article class="pd-article reveal">
                    @if($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="pd-article-image">
                    @endif

                    <!-- FIX: Unescaped tag renders TinyMCE/CKEditor HTML cleanly -->
                    <div class="pd-article-content">
                        {!! $post->content !!}
                    </div>
                </article>

                {{-- ===== prev / next navigation ===== --}}
                @if(($prevPost ?? null) || ($nextPost ?? null))
                    <nav class="pd-prevnext reveal" aria-label="Post navigation">
                        @if($prevPost ?? null)
                            <a href="{{ route('posts.show', $prevPost) }}" class="pd-nav-card pd-nav-prev">
                                <span class="pd-nav-dir">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                                    Previous
                                </span>
                                <span class="pd-nav-title">{{ $prevPost->title }}</span>
                            </a>
                        @else
                            <span class="pd-nav-card pd-nav-empty"></span>
                        @endif

                        @if($nextPost ?? null)
                            <a href="{{ route('posts.show', $nextPost) }}" class="pd-nav-card pd-nav-next">
                                <span class="pd-nav-dir">
                                    Next
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                </span>
                                <span class="pd-nav-title">{{ $nextPost->title }}</span>
                            </a>
                        @else
                            <span class="pd-nav-card pd-nav-empty"></span>
                        @endif
                    </nav>
                @endif
            </div>

            {{-- ===== sidebar: fixed enquiry form + recent posts ===== --}}
            <aside class="pd-sidebar reveal">

                <div class="pd-form-card">
                    <span class="eyebrow">Get In Touch</span>
                    <!--<h3 class="pd-form-title">Have a Question?</h3>-->
                     <!--<p class="pd-form-sub">Leave your details and our team will get back to you shortly.</p>-->

                    <form id="pdEnquiryForm" class="pd-enquiry-form" novalidate>
                        <div class="pd-field">
                            <label for="pdName">Full Name</label>
                            <input type="text" id="pdName" name="name">
                            <span class="pd-err-msg" id="pdNameErr">Please enter your full name</span>
                        </div>
                        <div class="pd-field">
                            <label for="pdEmail">Email</label>
                            <input type="email" id="pdEmail" name="email">
                            <span class="pd-err-msg" id="pdEmailErr">Please enter a valid email</span>
                        </div>
                        <div class="pd-field">
                            <label for="pdPhone">Phone</label>
                            <input type="tel" id="pdPhone" name="phone">
                            <span class="pd-err-msg" id="pdPhoneErr">Please enter a valid phone number</span>
                        </div>
                        <div class="pd-field">
                            <label for="pdMessage">Message</label>
                            <textarea id="pdMessage" name="message" rows="3" placeholder="Optional"></textarea>
                        </div>
                        <button type="submit" class="pd-form-submit">Send Enquiry</button>
                        <p class="pd-form-disclaimer">By submitting, you agree to be contacted about Sumiram Sai Realtors. No spam, ever.</p>
                    </form>

                    <div class="pd-form-progress" id="pdFormProgress">
                        <svg class="pd-spin" viewBox="0 0 60 60" fill="none">
                            <path stroke="currentColor" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/>
                        </svg>
                        <div class="pd-progress-status" id="pdProgressStatus">Submitting&hellip;</div>
                        <div class="pd-progress-track"><div class="pd-progress-fill" id="pdProgressFill"></div></div>
                    </div>

                    <div class="pd-form-success" id="pdFormSuccess">
                        <div class="pd-check-circle">
                            <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4">
                                <path d="M20 6L9 17l-5-5"/>
                            </svg>
                        </div>
                        <h4>Thank You!</h4>
                        <p>We&rsquo;ve received your enquiry and will reach out shortly.</p>
                    </div>
                </div>

                @if(($recentPosts ?? collect())->count())
                    <div class="pd-recent-card">
                        <h3 class="pd-recent-title">Recent Posts</h3>
                        <ul class="pd-recent-list">
                            @foreach($recentPosts as $recent)
                                <li class="pd-recent-item">
                                    <a href="{{ route('posts.show', $recent) }}" class="pd-recent-link">
                                        <span class="pd-recent-thumb">
                                            @if($recent->image)
                                                <img src="{{ asset('storage/' . $recent->image) }}" alt="{{ $recent->title }}" loading="lazy">
                                            @else
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="3" y="5" width="18" height="14" rx="1"/><circle cx="8.5" cy="10" r="1.6"/><path d="M21 15l-5-5-9 9"/></svg>
                                            @endif
                                        </span>
                                        <span class="pd-recent-meta">
                                            <span class="pd-recent-post-title">{{ $recent->title }}</span>
                                            <span class="pd-recent-date">{{ $recent->created_at->format('M d, Y') }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            </aside>

        </div>
    </div>
</section>
@endsection