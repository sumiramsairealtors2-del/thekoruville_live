<header @class(['kv-header', 'kv-header--light' => request()->routeIs('posts.index', 'posts.show') || request()->is('privacy-policy', 'terms-and-conditions')]) id="kvHeader">
  <div class="kv-crown" aria-hidden="true">
    <svg class="kv-crown__shape" viewBox="185.19 27.72 522 70.74" preserveAspectRatio="none" aria-hidden="true" focusable="false">
      <defs>
        <linearGradient id="kvNavbarGoldGradient" x1="0%" y1="0%" x2="100%" y2="0%">
          <stop offset="0%" stop-color="#D4BC85" stop-opacity="0"/>
          <stop offset="10%" stop-color="#D4BC85" stop-opacity=".10"/>
          <stop offset="25%" stop-color="#D4BC85" stop-opacity=".35"/>
          <stop offset="40%" stop-color="#C5A76A" stop-opacity=".80"/>
          <stop offset="50%" stop-color="#B89A55"/>
          <stop offset="60%" stop-color="#C5A76A" stop-opacity=".80"/>
          <stop offset="75%" stop-color="#D4BC85" stop-opacity=".35"/>
          <stop offset="90%" stop-color="#D4BC85" stop-opacity=".10"/>
          <stop offset="100%" stop-color="#D4BC85" stop-opacity="0"/>
        </linearGradient>
      </defs>
      <path d="M707.17,27.73H185.19v11.83h96.82c19.03,1.18,34.56,12.92,45.28,31.17,9.19,15.67,25.07,27.62,42.02,27.63l145.93.1c18.41.01,33.57-13.18,43.27-30.25,9.54-16.79,24.76-28.18,42.47-28.66h106.2v-11.83Z"/>
      {{-- The exposed contour from the fill path, without its closing edges. --}}
      <path class="kv-crown__contour" d="M185.19,39.56h96.82c19.03,1.18,34.56,12.92,45.28,31.17,9.19,15.67,25.07,27.62,42.02,27.63l145.93.1c18.41.01,33.57-13.18,43.27-30.25,9.54-16.79,24.76-28.18,42.47-28.66h106.2"/>
    </svg>
  </div>

  <nav class="kv-nav kv-nav--left" aria-label="Primary">
    <a class="kv-nav-link" title="Home" href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>
      <span class="kv-nav-label">Home</span>
    </a>
    <a class="kv-nav-link" title="Amenities" href="{{ url('/') }}#stand-out">
      <span class="kv-nav-label">Amenities</span>
    </a>
    <a class="kv-nav-link" title="Layout &amp; Price" href="{{ url('/') }}#layout-price">
      <span class="kv-nav-label">Layout &amp; Price</span>
    </a>
    <a class="kv-nav-link" title="Blog" href="{{ route('posts.index') }}" @if(request()->routeIs('posts.index', 'posts.show')) aria-current="page" @endif>
      <span class="kv-nav-label">Blog</span>
    </a>
  </nav>

  <div class="kv-header__logo">
    <a href="{{ url('/') }}">
      @if ($showHolidaySnow)
        <img src="{{ asset('assets/img/Festive%20Koruville%20Christmas%20Emblem.webp') }}"
             width="1751" height="898" alt="The Koru Ville">
      @else
        <img src="{{ asset('assets/img/website_new.webp') }}"
             srcset="{{ asset('assets/img/website-logo-240.webp') }} 240w, {{ asset('assets/img/website_new.webp') }} 394w"
             sizes="160px" width="394" height="201" alt="The Koru Ville">
      @endif
    </a>
  </div>

  <nav class="kv-nav kv-nav--right" aria-label="Secondary">
    <a class="kv-nav-link" title="Contact" href="{{ url('/') }}#contact">
      <span class="kv-nav-label">Contact</span>
    </a>
    <a class="kv-nav-link" title="About" href="{{ url('/') }}#about">
      <span class="kv-nav-label">About</span>
    </a>
    <a class="kv-phone-pill" href="tel:+918377000300">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.9 2.3Z"/></svg>
      +91 8377 000300
    </a>
    <button class="kv-burger" id="kvBurger" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="kvDrawer">
      <span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>
    </button>
  </nav>

  {{-- phone shortcut shown next to the burger on tablets/phones --}}
  <a class="kv-phone-pill kv-header__mobile-phone" href="tel:+918377000300" aria-label="Call +91 8377 000300">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.9 2.3Z"/></svg>
    <span class="kv-phone-label">+91 8377 000300</span>
  </a>
</header>

{{-- Mobile drawer --}}
<dialog class="kv-drawer" id="kvDrawer" aria-label="Site menu">
  <div class="kv-drawer__top">
    <img src="{{ asset('assets/img/koru-logo-300.webp') }}" alt="The Koru Ville" width="300" height="162" loading="lazy" decoding="async">
    <button type="button" class="kv-drawer__close" data-kv-close aria-label="Close menu"></button>
  </div>

  <nav aria-label="Mobile">
    <a href="{{ url('/') }}" @if(request()->is('/')) aria-current="page" @endif>Home</a>
    <a href="{{ url('/') }}#about">About</a>
    <a href="{{ url('/') }}#stand-out">Amenities</a>
    <a href="{{ url('/') }}#layout-price">Layout &amp; Price</a>
    <a href="{{ url('/') }}#why-this-location">Why This Location</a>
    <a href="{{ url('/') }}#map">Map</a>
    <a href="{{ route('posts.index') }}" @if(request()->routeIs('posts.index', 'posts.show')) aria-current="page" @endif>Blog</a>
    <a href="{{ url('/') }}#faq">FAQ</a>
    <a href="{{ url('/') }}#contact">Contact</a>
  </nav>

  <div class="kv-drawer__foot">
    <a href="tel:+918377000300">Office — +91 8377 000300</a>
    <a href="mailto:info@thekoruville.com">info@thekoruville.com</a>
    <button type="button" class="kv-drawer__enquiry" data-kv-open="offer">Enquire Now</button>
  </div>
</dialog>
