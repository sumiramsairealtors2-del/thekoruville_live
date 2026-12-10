@extends('layouts.public')



@section('title', 'Residential Plots Near Jim Corbett | The Koru Ville')

@section('description', 'Looking for plots near Jim Corbett? The Koru Ville offers resort-style residential plots in Kilawali, Kashipur. 15 mins from Phato Gate. Enquire now!')



@php
  $availableImage = function (string ...$paths): string {
    foreach ($paths as $path) {
      if (is_file(public_path('assets/img/'.$path))) return $path;
    }

    return $paths[array_key_last($paths)];
  };

  $heroImages = [
    ['image' => $availableImage('hero1-desktop-1920.webp', 'hero1-desktop.webp', 'hero-desktop.webp'), 'mobile' => $availableImage('hero1-mobile-900.webp', 'hero1-mobile.webp', 'hero-mobile.webp'), 'width' => 1920, 'height' => 1080, 'alt' => 'Architectural rendering of The Koru Ville in Kilawali'],
    ['image' => $availableImage('kv/gallery-1920w.webp', 'kv/gallery-1920.webp'), 'mobile' => $availableImage('hero2-mobile-864.webp', 'hero2-mobile.webp', 'kv/about-1000.webp'), 'width' => 1920, 'height' => 1072, 'alt' => 'Architectural rendering of The Koru Ville at dusk'],
    ['image' => $availableImage('kv/why-1920w.webp', 'kv/why-1040.webp'), 'mobile' => $availableImage('hero3-mobile-864.webp', 'hero3-mobile.webp', 'kv/plot-2-860.webp'), 'width' => 1920, 'height' => 1072, 'alt' => 'Architectural rendering of a villa overlooking wooded hills'],
  ];

  $locationImage = $availableImage('koru-villa-1920.webp', 'koru_villa_2.webp');
  $hasLocationSrcset = $locationImage === 'koru-villa-1920.webp' && is_file(public_path('assets/img/koru-villa-960.webp'));
@endphp

@php
  $homeFaqs = [
    ['What is The Koru Ville?', 'The Koru Ville is a resort-style community of plots and villas in Kilawali, Kashipur, Uttarakhand, spread across 3.5 acres. Buyers choose from three plot categories — Mayoora, Mriga or Simha — each built to a fixed design by the project team. The township also includes a clubhouse, a common pool and a restaurant-themed plot cluster. Bookings are now open.'],
    ['Where are The Koru Ville plots in Kashipur Uttarakhand located?', 'The Koru Ville plots are in Kilawali, Kashipur, Uttarakhand – 244712, along the Kashipur–Ramnagar highway corridor in Udham Singh Nagar district. The project sits just outside the notified boundary of Jim Corbett National Park, at the park\'s gateway.'],
    ['How far is the project from Jim Corbett National Park?', 'The Koru Ville is just 15 minutes by drive from Phato Gate, one of the few Jim Corbett safari gates open all year round, including through the monsoon season.'],
    ['What plot sizes are available?', 'The Koru Ville plots are available starting from 111 sq. yd, with additional sizes at 125 sq. yd and 139 sq. yd.'],
    ['Is Kilawali located inside Jim Corbett National Park?', 'No. The Koru Ville is located just outside the notified boundary of Jim Corbett National Park, along the highway corridor that serves as the gateway to the park — not inside the reserve itself.'],
    ['Is the project suitable for full-time living or only weekend stays?', 'Both. With a school roughly 15 minutes away and a hospital around 34 minutes out, along with nearby rail and highway access, The Koru Ville Kilawali is designed to support full-time residents as well as weekend and holiday owners.'],
    ['How large is the township?', 'The township spans 3.5 acres of thoughtfully planned, resort-themed residential plots.'],
    ['When will the project officially launch?', 'The project is now launched and bookings are open. Final pricing, the allotment process, and site visit scheduling are shared with buyers at the time of enquiry — contact our team for the latest details.'],
    ['What makes residential plots in Jim Corbett different from plots elsewhere in Uttarakhand?', 'Plots in the Jim Corbett belt sit in the Terai region, where sal forests, seasonal rivers, and proximity to India\'s oldest national park create a cooler climate and a different pace of life compared to plains-based townships elsewhere in the state. The draw here isn\'t just land — it\'s direct access to a wildlife corridor that has attracted visitors for close to a century, along with the highway and market infrastructure that has grown up around it.'],
    ['What should buyers verify before purchasing residential plots in Jim Corbett?', 'As with any land purchase near an eco-sensitive zone, buyers should confirm clear land title, check zoning status with a local advocate, and verify that the project has the necessary regulatory approvals before booking. It\'s also worth visiting the site in person to confirm access roads and terrain match what\'s shown in marketing material, rather than relying on photos alone.'],
    ['What can owners of residential plots in Jim Corbett actually do in the area?', 'Beyond the safari itself, the region around Jim Corbett is suited to birdwatching, riverside walks near the dam, and short treks through the surrounding forest belt. For owners who visit periodically rather than living full-time, this gives the plot a purpose even outside of construction — a base for repeat visits tied to the park\'s activities and seasons.'],
    ['What is the official website for The Koru Ville?', 'The official website for The Koru Ville is www.thekoruville.com. The Koru Ville is a resort-themed residential plotted township located in Kilawali, Uttarakhand, at the gateway to Jim Corbett National Park. Any other website, landing page, or listing claiming to represent The Koru Ville is not authorized.'],
    ['What is the RERA status of The Koru Ville?', 'The Koru Ville is registered with RERA. The registration number is UKREP10260000768.'],
    ['Can The Koru Ville be used as a weekend home near Jim Corbett?', 'Yes. The Koru Ville is planned as a second home or holiday retreat, with villas that have private pools and a project team that looks after the community between visits. Delhi NCR is roughly 5–6 hours by road. Owner stay days and rental terms are shared in full at the time of booking.'],
    ['What are the Jim Corbett safari zones?', 'Jim Corbett\'s safari zones include Dhikala, Bijrani, Jhirna, Dhela, Durga Devi, Garjia and Phato, and some operators also list Sitabani, Pakhro and Sonanadi. Opening dates differ by zone and season, so check the Uttarakhand Forest Department\'s official booking portal before planning. Phato Gate, the nearest gate to The Koru Ville, is about 15 minutes by drive.'],
    ['Which is the best gate for a Jim Corbett safari?', 'No single gate is best for everyone; it depends on the season and what you want to see. Sources list Jhirna and Dhela as open through the year, while Dhikala and Bijrani run in the cooler months. Phato Gate is the most convenient from The Koru Ville, about 15 minutes by drive.'],
    ['Which hill stations are near Kashipur?', 'Kumaon hill stations such as Nainital, Bhimtal, Sattal, Mukteshwar and Ranikhet are popular trips from the Kashipur–Ramnagar belt. Travel times depend on the route and season, so check them on a map before planning a visit.'],
    ['What is the Ramnagar Dehradun Express?', 'The Ramnagar–Dehradun Express is the first direct express train between Ramnagar and Dehradun, flagged off on 18 July 2026. It runs on Wednesdays and Fridays (trains 15310 and 15309) and halts at Kashipur, Roshanpur, Pipalsana, Moradabad, Najibabad and Haridwar. Please check the current timetable on IRCTC or National Train Enquiry System before travelling.'],
    ['Does The Koru Ville offer properties in Jim Corbett?', 'offers residential plots with fixed villa designs at the gateway to Jim Corbett, in Kilawali, Kashipur, just outside the notified boundary of Jim Corbett National Park. As with any land purchase, buyers should confirm the title, zoning and approvals before booking.'],
    ['Looking for plots near me in the Kashipur–Ramnagar area?', 'The Koru Ville\'s plots are in Kilawali on the Kashipur–Ramnagar corridor. You can find the site on the map in the contact section and book a private site visit through the enquiry form or by phone.'],
  ];
  $homeFaqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn (array $faq) => [
      '@type' => 'Question',
      'name' => $faq[0],
      'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
    ], $homeFaqs),
  ];

  $businessSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'RealEstateAgent',
    'name' => 'The Koru Ville',
    'image' => 'https://thekoruville.com/assets/img/koru-logo-300.webp',
    '@id' => '',
    'url' => 'https://thekoruville.com/',
    'telephone' => '83770 00300',
    'priceRange' => '34990',
    'address' => [
      '@type' => 'PostalAddress',
      'streetAddress' => 'The Koru Ville near jim corbett, Kilawali',
      'addressLocality' => 'Kashipur, Uttarakhand',
      'postalCode' => '244712',
      'addressCountry' => 'IN',
    ],
    'geo' => [
      '@type' => 'GeoCoordinates',
      'latitude' => 29.31397340513213,
      'longitude' => 78.95543068040571,
    ],
    'sameAs' => [
      'https://www.facebook.com/TheKoruVille',
      'https://x.com/TheKoruVille',
      'https://www.instagram.com/thekoruville/',
      'https://www.youtube.com/@TheKoruVilleOfficial',
      'https://in.pinterest.com/thekoruville/',
      'https://thekoruville.com/',
    ],
  ];
@endphp

@section('head')
<script type="application/ld+json">@json($homeFaqSchema)</script>
<script type="application/ld+json">@json($businessSchema)</script>
<link rel="preload" as="image" href="{{ asset('assets/img/'.$heroImages[0]['mobile']) }}" media="(max-width: 720px)" fetchpriority="high">
<link rel="preload" as="image" href="{{ asset('assets/img/'.$heroImages[0]['image']) }}" media="(width > 720px)" fetchpriority="high">
<link rel="stylesheet" href="{{ asset('assets/css/home-hero.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/home-intro.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/home-plots.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/home-gallery.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/home-pricing-blog.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/home-visit.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/home-content.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/home-dialogs.css') }}">
<script src="{{ asset('assets/js/home-carousels.js') }}" defer></script>
<script src="{{ asset('assets/js/home-gallery.js') }}" defer></script>
<script src="{{ asset('assets/js/home-hero.js') }}" defer></script>

@verbatim

<style>

/* =========================================================

    WHATSAPP FLOATING BUTTON

    ========================================================= */



.pd-whatsapp {

    position: fixed;

    right: 24px;

    bottom: 24px;

    width: 58px;

    height: 58px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #25D366;

    color: #fff;

    text-decoration: none;

    z-index: 9999;

    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.18), 0 3px 8px rgba(0, 0, 0, 0.12);

    transition: transform 0.25s ease, box-shadow 0.25s ease;

}



.pd-whatsapp svg { width: 31px; height: 31px; fill: #fff; display: block; }



.pd-whatsapp:hover {

    transform: translateY(-4px) scale(1.04);

    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22), 0 4px 10px rgba(0, 0, 0, 0.12);

    color: #fff;

}



.pd-whatsapp-tooltip {

    position: absolute;

    right: 70px;

    top: 50%;

    transform: translateY(-50%);

    white-space: nowrap;

    padding: 9px 13px;

    border-radius: 4px;

    background: #163c32;

    color: #fff;

    font-family: 'Fraunces', serif;

    font-size: 14px;

    font-weight: 500;

    opacity: 0;

    visibility: hidden;

    pointer-events: none;

    transition: opacity 0.2s ease, transform 0.2s ease;

}



.pd-whatsapp-tooltip::after {

    content: "";

    position: absolute;

    right: -6px;

    top: 50%;

    width: 12px;

    height: 12px;

    transform: translateY(-50%) rotate(45deg);

    background: #163c32;

}



.pd-whatsapp:hover .pd-whatsapp-tooltip { opacity: 1; visibility: visible; transform: translateY(-50%); }



.pd-whatsapp::before {

    content: "";

    position: absolute;

    inset: 0;

    border-radius: 50%;

    border: 2px solid #25D366;

    animation: pdWhatsappPulse 2.2s infinite;

    pointer-events: none;

}



@keyframes pdWhatsappPulse {

    0% { transform: scale(1); opacity: 0.7; }

    70% { transform: scale(1.35); opacity: 0; }

    100% { transform: scale(1.35); opacity: 0; }

}



@media (max-width: 600px) {

    .pd-whatsapp { right: 16px; bottom: 18px; width: 54px; height: 54px; }

    .pd-whatsapp svg { width: 28px; height: 28px; }

    .pd-whatsapp-tooltip { display: none; }

}



@media (max-width: 380px) {

    .pd-whatsapp { right: 13px; bottom: 14px; width: 50px; height: 50px; }

    .pd-whatsapp svg { width: 26px; height: 26px; }

}



@media (prefers-reduced-motion: reduce) {

    .pd-whatsapp { transition: none; }

    .pd-whatsapp::before { animation: none; }

}



/* =========================================================

   KORU VILLA COMPARISON TABLE

   ========================================================= */



.koru-table-wrap {

    width: 100%;

    max-width: 1200px;

    margin: 40px auto;

    padding: 0 20px;

    overflow-x: auto;

}



.koru-table {

    width: 100%;

    border-collapse: collapse;

    font-family: 'Fraunces', serif;

    background: #ffffff;

    border-radius: 12px;

    overflow: hidden;

    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);

}



.koru-table thead {

    background: #1a3528;

}



.koru-table thead th {

    padding: 18px 20px;

    text-align: left;

    font-size: 12px;

    color: #ffffff;

    letter-spacing: 2px;

    text-transform: uppercase;

    font-weight: 500;

    border-bottom: 2px solid #8A8F69;

}



.koru-table tbody tr {

    border-bottom: 1px solid #ebe4cc;

    transition: background 0.25s ease;

}



.koru-table tbody tr:last-child {

    border-bottom: none;

}



.koru-table tbody tr:hover {

    background: #f9f6ee;

}



.koru-table tbody td {

    padding: 20px;

    font-size: 13px;

    color: #333;

    line-height: 1.6;

    vertical-align: top;

    text-align: justify;

}



.koru-table tbody td strong {

    color: #1a3528;

    font-size: 15px;

    font-weight: 600;

    letter-spacing: 1.5px;

    text-transform: uppercase;

    display: block;

    margin-bottom: 4px;

}



.koru-table tbody td span {

    display: block;

    font-size: 11px;

    color: #888;

    font-style: italic;

    margin-top: 2px;

}



@media (max-width: 768px) {

    .koru-table thead {

        display: none;

    }



    .koru-table,

    .koru-table tbody,

    .koru-table tr,

    .koru-table td {

        display: block;

        width: 100%;

    }



    .koru-table tbody tr {

        margin-bottom: 20px;

        border: 1px solid #ebe4cc;

        border-radius: 10px;

        padding: 10px;

        background: #fdfcf7;

    }



    .koru-table tbody td {

        padding: 10px 14px;

        border-bottom: 1px solid #f0ebd9;

        text-align: left;

        position: relative;

        padding-left: 130px;

    }



    .koru-table tbody td:last-child {

        border-bottom: none;

    }



    .koru-table tbody td::before {

        content: attr(data-label);

        position: absolute;

        left: 14px;

        top: 10px;

        font-size: 10px;

        letter-spacing: 1.5px;

        text-transform: uppercase;

        color: #8A8F69;

        font-weight: 600;

    }

}

/* =========================================================

   PREMIUM ANIMATIONS — The Koru Ville

   ========================================================= */

.gold-btn,

.outline-btn {

    position: relative;

    overflow: hidden;

    transition: all 0.35s cubic-bezier(0.22, 1, 0.36, 1);

}

.gold-btn:hover,

.outline-btn:hover {

    transform: translateY(-3px);

    box-shadow: 0 12px 28px rgba(49, 57, 34, 0.22);

}

.gold-btn::after,

.outline-btn::after {

    content: "";

    position: absolute;

    top: 0;

    left: -100%;

    width: 100%;

    height: 100%;

    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);

    transition: left 0.6s ease;

    pointer-events: none;

}

.gold-btn:hover::after,

.outline-btn:hover::after {

    left: 100%;

}



.who-card,

.why-card,

.loc-card,

.amen-card,

.unlock-card {

    transform-style: preserve-3d;

    transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1),

                box-shadow 0.4s ease;

    will-change: transform;

}

.who-card:hover,

.why-card:hover,

.loc-card:hover,

.amen-card:hover,

.unlock-card:hover {

    transform: translateY(-6px) scale(1.02);

    box-shadow: 0 20px 45px rgba(49, 57, 34, 0.15);

}



.section-vine svg path {

    fill: var(--c-forest-olive);

    fill-opacity: 0;

    stroke: var(--c-forest-olive);

    stroke-width: 1;

    vector-effect: non-scaling-stroke;

    transition: fill-opacity 1s ease-out;

}



.marquee-wrap:hover .marquee-track,

.top-marquee:hover .top-marquee-track {

    animation-play-state: paused;

}



.reveal {

    opacity: 0;

    transform: translateY(28px);

    transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1),

                transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);

}

.reveal.is-visible {

    opacity: 1;

    transform: translateY(0);

}



@media (prefers-reduced-motion: reduce) {

    .gold-btn, .outline-btn,

    .who-card, .why-card, .loc-card, .amen-card, .unlock-card {

        transition: none !important;

    }

    .gold-btn::after, .outline-btn::after {

        display: none !important;

    }

    .reveal {

        opacity: 1 !important;

        transform: none !important;

    }

}



/* =========================================================

   FAQ READ MORE / SHOW LESS  — NEW ADDITION

   ========================================================= */

.faq-hidden {

    max-height: 0;

    overflow: hidden;

    opacity: 0;

    transition: max-height 0.55s cubic-bezier(0.4, 0, 0.2, 1),

                opacity 0.4s ease;

}



.faq-hidden.faq-open {

    max-height: 8000px;

    opacity: 1;

}



.faq-readmore-wrap {

    text-align: center;

    margin-top: 34px;

}



.faq-readmore-btn {

    display: inline-flex;

    align-items: center;

    gap: 10px;

    padding: 14px 36px;

    background: transparent;

    border: 1px solid #313922;

    color: #313922;

    font-family: 'Jost', sans-serif;

    font-size: 13px;

    letter-spacing: .14em;

    text-transform: uppercase;

    font-weight: 600;

    border-radius: 2px;

    cursor: pointer;

    transition: all 0.35s ease;

}



.faq-readmore-btn:hover {

    background: #313922;

    color: #EBE4CC;

    transform: translateY(-2px);

    box-shadow: 0 12px 28px rgba(49, 57, 34, 0.18);

}



.faq-readmore-icon {

    transition: transform 0.4s ease;

    stroke: currentColor;

    flex-shrink: 0;

}



.faq-readmore-btn.faq-expanded .faq-readmore-icon {

    transform: rotate(180deg);

}

</style>








@endverbatim

@endsection



@section('content')



<!-- ============ HERO ============ -->

<div class="kv-home-hero-frame">
<section class="kv-hero" id="home">
  <div class="kv-hero__frame">


    @foreach ($heroImages as $heroImage)
      <div @class(['kv-hero__slide', 'is-active' => $loop->first])
           aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
        <picture>
          <source media="(max-width: 720px)" srcset="{{ asset('assets/img/'.$heroImage['mobile']) }}">
          <img src="{{ asset('assets/img/'.$heroImage['image']) }}"
               width="{{ $heroImage['width'] }}" height="{{ $heroImage['height'] }}" alt="{{ $heroImage['alt'] }}"
               @if($loop->first) fetchpriority="high" @else fetchpriority="low" decoding="async" @endif>
        </picture>
      </div>
    @endforeach

    <aside class="kv-hero__rera" aria-label="RERA and collection account details">
      @include('partials.chrome.rera-details', ['qrLoading' => 'eager'])
    </aside>

    <div class="kv-hero__copy">
      <span class="kv-hero__eyebrow">The Koru Ville &middot; Kilawali, Uttarakhand</span>
      <h1>The Koru Ville</h1>
      <p class="kv-hero__sub">Resort-Themed Plots at the Gateway to Jim Corbett</p>
      <div class="kv-hero__actions">
        <button type="button" class="kv-hero__button" data-hero-enquiry onclick="openModal('offer')">Enquire About Plots</button>
        <button type="button" class="kv-hero__button" onclick="openModal('brochure')">Download Brochure</button>
      </div>
    </div>

    <div class="kv-hero__dots" role="group" aria-label="Hero images" hidden>
      <button type="button" class="kv-hero__arrow kv-hero__arrow--prev" aria-label="Previous image">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
      </button>
      @foreach ($heroImages as $heroImage)
        <button type="button" aria-current="{{ $loop->first ? 'true' : 'false' }}" aria-label="Image {{ $loop->iteration }}"></button>
      @endforeach
      <button type="button" class="kv-hero__arrow kv-hero__arrow--next" aria-label="Next image">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
      </button>
      <button type="button" class="kv-hero__rotation" data-hero-rotation aria-label="Pause slideshow" hidden>
        <span aria-hidden="true">Ⅱ</span>
      </button>
    </div>
  </div>
</section>
</div>

<section class="kv-home-about" id="about" aria-label="About The Koru Ville">
  <div class="kv-home-about__shell">
    <div class="kv-about__grid">
      <div class="kv-stats" data-mv-count-group>
        <div class="kv-stat">
          <b>3.5 Acres</b>
          <span>Resort-Themed Township</span>
        </div>
        <div class="kv-stat">
          <b>15 Min</b>
          <span>Drive to Phato Gate</span>
        </div>
        <a href="#about-details" class="kv-link-arrow kv-about__link">
          About The Koru Ville
          <i aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></i>
        </a>
      </div>

      <div class="kv-about__copy">
        <p>Welcome to The Koru Ville Kilawali &mdash; an exclusive resort style community of plots and villas in Kashipur, Uttarakhand, just 15 minutes by drive from Phato Gate, one of the Jim Corbett safari gates.</p>
        <ul class="kv-about__figures">
          <li><strong>(111-139) sq.yd</strong> Plots Onwards</li>
          <li><strong>Starting Price</strong> 34,990*/Sq.Yd</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="kv-home-location" id="why-this-location" aria-labelledby="kvLocationTitle">
  <figure class="kv-location__media">
    <img src="{{ asset('assets/img/'.$locationImage) }}"
         @if ($hasLocationSrcset) srcset="{{ asset('assets/img/koru-villa-960.webp') }} 960w, {{ asset('assets/img/koru-villa-1920.webp') }} 1920w"
         sizes="100vw" @endif width="1920" height="823"
         alt="Illustration of the hills and reservoir near Kilawali" loading="lazy" decoding="async">
    <figcaption>Kilawali, Uttarakhand</figcaption>
  </figure>

  <div class="kv-location__body">
    <div>
      <span class="kv-home-location__label">Why This Location</span>
      <h2 id="kvLocationTitle">Kilawali: Close to the Forest, Connected to What Matters</h2>
    </div>
    <a href="#location-details" class="kv-link-arrow kv-location-link">
      Explore the Location
      <i aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></i>
    </a>
  </div>
</section>

<section class="kv-content kv-content--sand" id="about-details">

  <div class="kv-content__shell kv-content__split kv-content__split--photos">

    <div class="kv-content__photos">

      <img class="kv-content__photo" src="{{ asset('assets/img/tigerzindahai.webp') }}"
           srcset="{{ asset('assets/img/tigerzindahai-640.webp') }} 640w, {{ asset('assets/img/tigerzindahai.webp') }} 941w"
           sizes="(max-width: 980px) 90vw, 42vw" loading="lazy" decoding="async" alt="Forest landscape near Jim Corbett National Park">

      <div class="kv-content__photo-detail"><img src="{{ asset('assets/img/thekoruville.webp') }}"
           srcset="{{ asset('assets/img/thekoruville-640.webp') }} 640w, {{ asset('assets/img/thekoruville.webp') }} 1282w"
           sizes="(max-width: 720px) 90vw, (max-width: 980px) 50vw, 24vw" loading="lazy" decoding="async" alt="The Koru Ville site in Kilawali, Uttarakhand"></div>

    </div>

    <div class="kv-content__intro">

      <span class="kv-content__label">About The Koru Ville</span>

      <h2 class="kv-content__title">A Resort Style Community at the Gateway to Jim Corbett</h2>

      <p class="kv-content__lede">The Koru Ville is a gated, resort-style plotted township in Kilawali, Udham Singh Nagar, on the Kashipur–Ramnagar road. It is about 15 minutes from Phato Gate, one of the Jim Corbett safari gates, and within walking distance of Tumaria Dam.</p>

      <p class="kv-content__lede" id="amenities">Choose one of three plot categories, 111, 125 or 139 sq. yd, and the Koru Ville team builds a duplex villa to that category’s fixed design within two years of purchase. Every villa design includes a private pool, and residents share a clubhouse and a common pool across the 3.5-acre township. Planned as a second home near Jim Corbett for families in Delhi NCR and other cities, it comes with owner stay days and a managed rental model, while the project team handles upkeep.</p>

      <p class="kv-content__lede">Koru is a Māori word for the unfurling fern frond, a symbol of new beginnings.</p>


     <!-- <ul class="about-list">

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> Gated township across 3.5 acres</li>

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> three plot categories on 111, 125 and 139 sq. yd plots</li>

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> A resort style community with one design theme throughout</li>

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> A private pool in every villa, plus a clubhouse and a common pool</li>

        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> A managed second home with owner stay days and a managed rental model</li>

      </ul> -->

    </div>

  </div>

</section>



<!-- ============ WHY INVEST ============ -->

<section class="kv-content" id="connectivity">



    <div class="kv-content__shell">



        <div class="kv-content__split">



            <!-- TEXT -->

            <div class="kv-content__copy">



                <div class="kv-content__intro">



                    <span class="kv-content__label">Why Invest Here</span>



                    <h2 class="kv-content__title">

                        Why Invest in Residential Plots Near Jim Corbett & Kashipur?

                    </h2>



                    <p class="kv-content__lede">

                        Kilawali already sits on a working road network. National highways link it to Delhi-NCR, Moradabad, Kashipur and Ramnagar, Ramnagar’s railway station gives it a direct rail connection to the capital, and Pantnagar Airport is a short drive away for domestic flights.

                    </p>



                    <p class="kv-content__lede">

                        Rail connectivity has also improved. The Ramnagar–Dehradun Express, the first direct express between Ramnagar and Dehradun, was flagged off in July 2026 and halts at Kashipur, Roshanpur, Pipalsana, Moradabad, Najibabad and Haridwar, linking the Kumaon and Garhwal regions by rail. A road connectivity project through Moradabad, Kashipur and Ramnagar, and tourism infrastructure upgrades around Ramnagar, have also been proposed, and their timelines rest with the authorities concerned.

                    </p>



                </div>



            </div>





            <!-- IMAGE -->

            <div class="kv-content__image">



                <img

                    src="{{ asset('assets/img/villaview.webp') }}"
                    srcset="{{ asset('assets/img/villaview-640.webp') }} 640w, {{ asset('assets/img/villaview.webp') }} 1222w"
                    sizes="(max-width: 768px) 90vw, 45vw"

                    alt="Why Invest in The Koru Ville"

                    loading="lazy" decoding="async"

                >



            </div>



        </div>



    </div>



</section>



<!-- ============ THE PLOTS: WHAT'S COMING ============ -->

<section class="kv-content kv-content--olive" id="plots">

  <div class="kv-content__shell">

    <div class="kv-content__intro">

      <h2 class="kv-content__title">Resort-Themed Residential Plots in Kashipur, Uttarakhand</h2>

      <p class="kv-content__lede">A resort-themed plotted community designed for the way you want to live, gather and build.</p>

    </div>

    <div class="kv-content__cards kv-content__cards--bento kv-mobile-carousel" role="group" aria-label="Residential plot features" tabindex="0">

      <div class="kv-content__card kv-content__card--wide"><h3>Resort-Themed Residential Plots in Kashipur</h3><p>Choose from plots starting at 111 sq. yd., with 125 and 139 sq. yd. options, all planned within a resort-inspired layout rather than a conventional residential grid.</p></div>

      <div class="kv-content__card kv-content__card--bottom"><h3>Restaurant-Themed Plot Cluster</h3><p>A dedicated cluster of restaurant-themed plots is planned around open dining areas and shared gathering spots for owners who think of their home as somewhere to host as much as somewhere to live.</p></div>

      <div class="kv-content__card kv-content__card--half kv-content__card--alternate"><h3>Gated, Resort-Style Infrastructure</h3><p>Wide internal roads, a secured boundary wall, clearly marked plot divisions, and shared resort-style common areas define the layout — built around green, open surroundings.</p></div>

      <div class="kv-content__card kv-content__card--half kv-content__card--alternate"><h3>Build It Around Your Life</h3><p>Give a shape to your plot into a luxury villa through three resort-themed designs: Simha, Mrigha, and Mayoora.</p></div>

      <div class="kv-content__card kv-content__card--wide"><h3>A Destination That Pauses Fast-Paced Life</h3><p>Jim Corbett has been a central attraction for wildlife enthusiasts and travellers for generations. Its forests, open landscapes, and slower pace offer a natural escape from the constant rush of city life.</p></div>

      <div class="kv-content__card kv-content__card--bottom"><h3>A Destination in Its Early Chapter</h3><p>Compared to established hill stations like Nainital or Mussoorie, the Kashipur–Ramnagar corridor is still developing, with rail connectivity such as the new Ramnagar–Dehradun Express taking shape around it.</p></div>

    </div>

  </div>

</section>



<!-- ============ PLOT CATEGORIES ============ -->

<section class="kv-plots" id="stand-out" aria-labelledby="kvPlotsTitle">
  <div class="kv-plots__shell">
    <div class="kv-plots__heading">
      <span>Plot Categories &amp; Villa Designs</span>
      <h2 id="kvPlotsTitle">Residential Plots Near Jim Corbett: Mayoora, Mriga &amp; Simha</h2>
    </div>

    @php
      $plotCards = [
        ['name' => 'Mayoora', 'image' => 1, 'yardage' => 111, 'bedrooms' => 2, 'area' => '1,000', 'description' => 'Cosy duplex, plunge pool', 'featured' => false],
        ['name' => 'Simha', 'image' => 3, 'yardage' => 139, 'bedrooms' => 3, 'area' => '1,250', 'description' => 'Most space, private pool.', 'featured' => true],
        ['name' => 'Mriga', 'image' => 2, 'yardage' => 125, 'bedrooms' => 2, 'area' => '1,125', 'description' => 'Room to relax, hill views.', 'featured' => false],
      ];
    @endphp

    <div class="kv-cards" role="region" aria-label="Villa plot cards" tabindex="0">
      @foreach ($plotCards as $plot)
        <article @class(['kv-plot', 'kv-plot--featured' => $plot['featured']])>
          <div class="kv-plot__media">
            @if ($plot['featured'])
              <span class="kv-plot__badge">Largest plot</span>
            @endif
            <img src="{{ asset('assets/img/'.$availableImage('kv/plot-'.$plot['image'].'-840.webp', 'kv/plot-'.$plot['image'].'-860.webp')) }}"
                 width="840" height="1214"
                 alt="Architectural illustration for the {{ $plot['yardage'] }} sq yd plot option" loading="lazy" decoding="async">
          </div>
          <div class="kv-plot__body">
            <svg class="kv-plot__crown" viewBox="0 0 320 44" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 44V36H62C91 36 92 1 118 1H202C228 1 229 36 258 36H320V44Z"/></svg>
            <span class="kv-plot__emblem" aria-hidden="true">
              @include('partials.plots.'.strtolower($plot['name']).'-emblem')
            </span>
            <h3>{{ $plot['name'] }}</h3>
            <p>{{ $plot['description'] }}</p>
            <div class="kv-plot__meta">
              <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-6h6v6"/></svg>{{ $plot['bedrooms'] }}BHK</span>
              <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="1"/><path d="M4 10h16M10 4v16"/></svg>{{ $plot['area'] }} sq.ft</span>
              <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M3 15c2 0 2-2 4.5-2s2.5 2 4.5 2 2-2 4.5-2 2.5 2 4.5 2M3 20c2 0 2-2 4.5-2s2.5 2 4.5 2 2-2 4.5-2 2.5 2 4.5 2M9 12V5a2 2 0 0 0-4 0m9 8V5a2 2 0 0 0-4 0"/></svg>Private Pool</span>
            </div>
            <button type="button" class="kv-link-arrow kv-plot__enquire" onclick="openModal('offer')" aria-label="Enquiry Now for the {{ $plot['yardage'] }} sq yd plot">
              Enquiry Now
              <i aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></i>
            </button>
          </div>
        </article>
      @endforeach
    </div>

    {{-- <div class="kv-plots__details-link">
      <a href="#villa-details">
        View Plot Sizes and Villa Details
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div> --}}

  </div>
</section>

<section class="kv-content" aria-label="Villa details">
  <div class="kv-content__shell kv-content__villas" id="villa-details">
    <p>Every villa at The Koru Ville is a ground-floor + first-floor duplex with its own private pool. You choose the category that fits your plot size and the number of people who will stay. The Koru Ville team then builds it to that category’s fixed design, so all three sit in the same resort-style layout. To learn about residential plot prices near Jim Corbett, don’t hesitate to connect with our dedicated team.</p>
    <div class="kv-content__cards kv-content__cards--comparison">
      <!-- MAYOORA -->
      <div class="kv-content__card">
        <h3>Mayoora: 111 sq. yd</h3>
        <p class="kv-content__meta">Plot area: 1,000 sq. ft | Built-up area: 1,390.3 sq. ft</p>
        <p>Mayoora is the most compact size of these three designs. It has a green lawn and a front porch, and each floor has a living area, a bedroom, a dresser and a washroom. The balcony on the first floor looks down onto the private plunge pool (8' x 8').</p>
      </div>
      <!-- MRIGA -->
      <div class="kv-content__card">
        <h3>Mriga: 125 sq. yd</h3>
        <p class="kv-content__meta">Plot area: 1,125 sq. ft | Built-up area: 1,426.8 sq. ft</p>
        <p>Mriga keeps the same duplex plan with a little more space, giving you a bigger living area and bedroom on both floors. It has a green lawn and a private plunge pool (9’ x 7’). The first-floor balcony is framed by greenery and faces the surrounding hills and forest.</p>
      </div>
      <!-- SIMHA -->
      <div class="kv-content__card">
        <h3>Simha: 139 sq. yd</h3>
        <p class="kv-content__meta">Plot area: 1,250 sq. ft | Built-up area: 1,589.5 sq. ft</p>
        <p>Simha is the largest category. The ground floor has two bedrooms and two washrooms. Upstairs there is a third bedroom, another washroom and a large open terrace (13'-2" x 20'-7"). Simha is also the only category with a full private swimming pool (10' x 7') instead of a plunge pool.</p>
      </div>
    </div>
  </div>
</section>

<section class="kv-gallery" id="gallery" aria-label="The Koru Ville site film">
  <div class="kv-gallery__media">
    <video class="kv-gallery__video" id="kvGalleryVideo"
           muted loop playsinline disablepictureinpicture preload="none"
           src="{{ route('media.gallery') }}"
           aria-label="The Koru Ville site film"></video>
    <p class="kv-gallery__error" id="kvGalleryError" role="status" hidden>The site film couldn’t play.</p>
  </div>
</section>

<section class="kv-invest" id="layout-price" aria-labelledby="kvPricingTitle">
  <div class="kv-shell">
    <div class="kv-section-head">
      <span class="kv-eyebrow">Site Layout &amp; Investment</span>
      <h2 class="kv-display" id="kvPricingTitle">Layout Plan &amp; Pricing</h2>
    </div>

    @php
      $pricingDocuments = [
        ['key' => 'price', 'title' => 'Price List', 'description' => 'Get the current, plot-wise price breakup for residential and restaurant-themed plots.'],
        ['key' => 'layout', 'title' => 'Layout Plan', 'description' => 'Share a few details to unlock the full site layout and plot numbering for The Koru Ville.'],
      ];
    @endphp

    <div class="kv-unlock-grid">
      @foreach($pricingDocuments as $document)
        <article class="kv-unlock">
          <div class="kv-unlock__preview" aria-hidden="true">
            <img src="{{ asset('assets/img/kv/unlock-'.$document['key'].'.webp') }}" alt="" loading="lazy" decoding="async">
          </div>
          <span class="kv-unlock__lock" aria-hidden="true">
            <svg width="24" height="32" viewBox="0 0 24 32" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="4" y="13" width="16" height="15" rx="1.5"/><path d="M8 13V9a4 4 0 0 1 8 0v4"/><circle cx="12" cy="20" r="1.4" fill="currentColor"/></svg>
          </span>
          <div class="kv-unlock__body">
            <h3>{{ $document['title'] }}</h3>
            <p>{{ $document['description'] }}</p>
            <button type="button" class="kv-btn kv-btn--outline kv-unlock__action" onclick="_lpTarget='{{ $document['key'] }}';openModal('unlock')">
              Unlock {{ $document['title'] }}
            </button>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ==================================================== BLOG ==================================================== --}}
@php
  $posts = \App\Models\WebsitePost::published()->latest()->take(3)->get();
  $featured = $posts->first();

  $postSummary = function ($post) {
      return $post->meta_description ?? \Illuminate\Support\Str::limit(strip_tags($post->content ?? ''), 100);
  };
  $postImage = function ($post, ?string $fallback = null) use ($availableImage) {
      if ($post?->image && is_file(\Illuminate\Support\Facades\Storage::disk('public')->path(ltrim($post->image, '/')))) {
          return $post->homepageImageUrl();
      }

      return asset($fallback ?? 'assets/img/'.$availableImage('kv/gallery-1920w.webp', 'kv/gallery-1920.webp'));
  };

  $featuredTitle = $featured?->title ?? '';
  $featuredCopy = $featured ? $postSummary($featured) : 'No articles have been published yet.';
  $featuredUrl = $featured ? route('posts.show', $featured->slug ?? $featured->id) : url('/blog');
@endphp
<div class="kv-blog-wrap" id="recent-posts" data-blog-slider>
<section class="kv-blog" id="blog" aria-labelledby="kvBlogTitle">
  <div class="kv-blog__bg" aria-hidden="true">
    @forelse($posts as $post)
      <img src="{{ $postImage($post) }}" alt="" loading="lazy" decoding="async" @class(['is-active' => $loop->first]) data-blog-bg-img>
    @empty
      <img src="{{ $postImage(null) }}" alt="" loading="lazy" class="is-active">
    @endforelse
  </div>

  <div class="kv-blog__label">
    <span class="kv-eyebrow">News &amp; Articles</span>
    <h2 class="kv-display" id="kvBlogTitle">Latest Blogs</h2>
    <p class="kv-blog__intro">Explore life near Jim Corbett, property insights and local news.</p>
    <a href="{{ route('posts.index') }}" class="kv-link-arrow kv-blog__all">
      View All Articles
      <i aria-hidden="true"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></i>
    </a>
  </div>

  <div class="kv-blog__inner">
    <div class="kv-blog__feature" data-blog-feature>
      @if($featured)
        <h3 class="kv-blog__heading" data-blog-title aria-live="polite">{{ $featuredTitle }}</h3>
      @endif
      <p data-blog-copy>{{ $featuredCopy }}</p>
      @if($featured)
        <a href="{{ $featuredUrl }}" class="kv-btn kv-btn--outline kv-blog__cta" data-blog-cta>
          Read More
          <span class="kv-blog__cta-arrow" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
          </span>
        </a>
      @endif
    </div>
  </div>
</section>

{{-- The post carousel is its own section: side rail on desktop, a separate
     block under the featured panel on phones and tablets. --}}
@if($posts->isNotEmpty())
<section class="kv-blog__posts" aria-label="More articles">
    <div class="kv-blog__rail">
      <button type="button" class="kv-blog__arrow kv-blog__arrow--prev" data-prev hidden aria-label="Previous article">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 19l-7-7 7-7"/></svg>
      </button>

      <div class="kv-blog__track" data-track>
        @foreach($posts as $post)
          <a @class(['kv-post', 'is-active' => $loop->first]) href="{{ route('posts.show', $post->slug ?? $post->id) }}"
             data-slide
             data-title="{{ $post->title }}"
             data-copy="{{ $postSummary($post) }}">
            <div class="kv-post__media">
              <img src="{{ $postImage($post, 'assets/img/kv/about-1000.webp') }}" alt="" loading="lazy">
            </div>
            <div class="kv-post__body">
              <svg class="kv-post__crown" viewBox="0 0 320 53" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H320V17C304.09 17.72 291.09 24.92 282.11 36.08C274.44 45.69 261.16 53 247 53H73C58.84 53 45.56 45.69 37.89 36.08C28.91 24.92 15.91 17.72 0 17V0Z"/></svg>
              <h3>{{ $post->title }}</h3>
              @if($post->updated_at)
                <time datetime="{{ $post->updated_at->format('Y-m-d') }}">{{ $post->updated_at->format('M Y') }}</time>
              @endif
            </div>
          </a>
        @endforeach
      </div>

      <button type="button" class="kv-blog__arrow kv-blog__arrow--next" data-next hidden aria-label="Next article">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 5l7 7-7 7"/></svg>
      </button>

      <div class="kv-blog__dots" data-dots aria-hidden="true"></div>
    </div>
</section>
@endif
</div>

<!-- ============ HOW TO BOOK ============ -->

<section class="kv-content" id="how-to-book">

  <div class="kv-content__shell">

    <div class="kv-content__intro">

      <span class="kv-content__label">A Managed Second Home</span>

      <h2 class="kv-content__title">A Weekend Home Near Jim Corbett, Looked After While You Are Away</h2>

      <p class="kv-content__lede">A weekend home near Jim Corbett works best when it stays well maintained between visits. The Koru Ville is a planned community, so every villa is looked after by the project team while you are away. Terms for stay days and rental are shared in full at the time of booking.</p>

    </div>

    <div class="kv-content__cards kv-content__cards--spotlight kv-mobile-carousel" role="group" aria-label="Managed second-home features" tabindex="0">

      <div class="kv-content__card"><h3>Dedicated Stay Privileges</h3><p>Enjoy ownership when you stay at your villa each year, which gives you the freedom to unwind and reconnect with nature at your own retreat. </p></div>

      <div class="kv-content__card"><h3>Year-around Maintenance</h3><p>The Koru Ville team handles maintenance, security, and management of community villas. </p></div>

      <div class="kv-content__card"><h3>Guest Bookings When You Are Away</h3><p>The villa can be offered for holidays, weekend getaways, events and leisure stays.</p></div>

      <div class="kv-content__card"><h3>Rental Payout Per Agreed Terms</h3><p>The team pays a fixed rental payout as per the agreement. Rental income and occupancy are not guaranteed beyond what the agreement states.</p></div>

      <div class="kv-content__card"><h3>Share Your Retreat In Your Absence</h3><p>The villa can be booked for special occasions, weekend holidays, corporate events, and leisure stays.</p></div>

      <div class="kv-content__card"><h3>Clear Ownership Details</h3><p>Everything you find clearly in the agreement, including stay days, rental payout, and management responsibilities.</p></div>

    </div>

  </div>

</section>



<!-- ============ AMENITIES ============ -->

<!-- ============ LOCATION INTELLIGENCE ============ -->

<section class="kv-content kv-content--sand" id="location-details">

  <div class="kv-content__shell">



    <div class="kv-content__intro kv-location-detail__heading">
      <img class="kv-location-detail__image" src="{{ asset('assets/img/'.$locationImage) }}"
           @if ($hasLocationSrcset) srcset="{{ asset('assets/img/koru-villa-960.webp') }} 960w, {{ asset('assets/img/koru-villa-1920.webp') }} 1920w"
           sizes="(max-width: 1300px) 100vw, 1180px" @endif width="1920" height="823"
           alt="" loading="lazy" decoding="async">

      <span class="kv-content__label">Why This Location</span>

      <h2 class="kv-content__title">Kilawali: Close to the Forest, Connected to What Matters</h2>
    </div>

    <div class="kv-location-detail__body">
      <p class="kv-content__lede">Kilawali offers a perfect balance of being close to the forest without feeling disconnected from everyday convenience. Existing at a prime location along the highway corridor, the beautiful village connects directly to the Phato Gate of Jim Corbett and allows access to Kashipur markets, hospitals, and the railway station. Unlike deeper forest belt locations where connectivity can become a compromise, or more established areas near Ramnagar where land is increasingly limited, Kilawali sits comfortably between nature, accessibility, and opportunity. Nainital, Bhimtal, Sattal and Mukteshwar are among the Kumaon hill stations near Kashipur that families can pair with a Corbett getaway.</p>



      <!-- LOCATION CARDS -->

      <div class="kv-content__facts kv-mobile-carousel" role="group" aria-label="Kilawali location facts" tabindex="0">

        <div class="kv-content__fact">

          <div class="kv-content__fact-title"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2C8 6 5 9 5 13a7 7 0 0014 0c0-4-3-7-7-11z"/></svg><h3>Nature and wildlife</h3></div>

          <table class="kv-content__table">

            <tr><th scope="row">Phato Gate (Phato safari zone, Jim Corbett)</th><td>about 15 minutes by drive</td></tr>

            <tr><th scope="row">Tumaria Dam</th><td>Walking distance</td></tr>

            <tr><th scope="row">Garjia Devi Temple</th><td>Short drive</td></tr>

          </table>

        </div>

        <div class="kv-content__fact">

          <div class="kv-content__fact-title"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 8h6M9 12h6M9 16h3"/></svg><h3>Everyday Essentials</h3></div>

          <table class="kv-content__table">

            <tr><th scope="row">Nearest School</th><td>about 15 minutes</td></tr>

            <tr><th scope="row">AIIMS Hospital</th><td>about 34 minutes</td></tr>

            <tr><th scope="row">Kashipur Town</th><td>about 22 km</td></tr>

          </table>

        </div>

        <div class="kv-content__fact">

          <div class="kv-content__fact-title"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 19h16M6 19V9l6-5 6 5v10"/></svg><h3>Rail and Air</h3></div>

          <table class="kv-content__table">

            <tr><th scope="row">Gaushala Railway Station</th><td>about 11 km</td></tr>

            <tr><th scope="row">Kashipur Junction</th><td>about 20 km</td></tr>

            <tr><th scope="row">Ramnagar Railway Station</th><td>about 23 km</td></tr>

            <tr><th scope="row">Pantnagar Airport</th><td>about 66 km</td></tr>

          </table>

        </div>

        <div class="kv-content__fact">

          <div class="kv-content__fact-title"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M3 20l6-10 4 6 3-5 5 9z"/></svg><h3>Delhi NCR and Hill Stations Near Kashipur</h3></div>

          <table class="kv-content__table">

            <tr><th scope="row">Delhi NCR</th><td>roughly 5&ndash;6 hrs by road</td></tr>

            <tr><th scope="row">Kashipur&ndash;Ramnagar Highway</th><td>Direct corridor</td></tr>

            <tr><th scope="row">Nainital</th><td>about 56 km</td></tr>

          </table>

        </div>

      </div>



    </div>
  </div>

</section>



<!-- ============ STRATEGIC LOCATION (FULLY CENTERED) ============ -->

<section class="kv-content" id="strategic-location">

  <div class="kv-content__shell">



    <div class="kv-content__intro">

        <span class="kv-content__label">Strategic Location</span>

        <h2 class="kv-content__title">The Koru Ville's Strategic Location in Uttarakhand</h2>

        <p class="kv-content__lede">A location matters for any real estate purchase, and The Koru Ville sits on the Kashipur&ndash;Ramnagar corridor at the gateway to Jim Corbett, in Kilawali, Udham Singh Nagar district. Key places around the project include Phato Gate, a Jim Corbett safari entry point in the Phato safari zone that is listed as open through the year (please check current dates on the official booking portal); Tumaria Dam, within walking distance; and Kashipur town, about 20 km away, which gives residents access to daily necessities, healthcare facilities such as AIIMS, and other major amenities.</p>

      </div>



    <!-- LOCATION CARDS -->

    <div class="kv-content__facts kv-content__facts--timeline">

      <div class="kv-content__fact">

        <div class="kv-content__fact-title"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2C8 6 5 9 5 13a7 7 0 0014 0c0-4-3-7-7-11z"/></svg><h3>Photo Safari Gate</h3></div>

        <table class="kv-content__table">

          <tr><th scope="row">Safari zone</th><td>Phato zone, listed as open through the year</td></tr> <tr><th scope="row">Dates</th><td>Check the official booking portal</td></tr>

        </table>

      </div>

      <div class="kv-content__fact">

        <div class="kv-content__fact-title"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 19h16M6 19V9l6-5 6 5v10"/></svg><h3>Tumaria Dam</h3></div>

        <table class="kv-content__table">

          <tr><th scope="row">Position</th><td>Adjacent to the project</td></tr>

        </table>

      </div>

      <div class="kv-content__fact">

        <div class="kv-content__fact-title"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 8h6M9 12h6M9 16h3"/></svg><h3>Kashipur Town</h3></div>

        <table class="kv-content__table">

          <tr><th scope="row">Distance</th><td>~20 km</td></tr>

          <tr><th scope="row">Access to</th><td>Markets, AIIMS &amp; healthcare</td></tr>

        </table>

      </div>

      <div class="kv-content__fact">

        <div class="kv-content__fact-title"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 8h6M9 12h6M9 16h3"/></svg><h3>Sitabani Reserve Forest</h3></div>

        <table class="kv-content__table">

          <tr><th scope="row">Distance</th><td>about 10 km from Ramnagar</td></tr>

          <tr><th scope="row">Access to</th><td>Corbett Tiger Reserve, for walks and birdwatching</td></tr>

        </table>

      </div>

    </div>



  </div>

</section>



<!-- ============ FUTURE INFRASTRUCTURE ============ -->

<section class="kv-content kv-content--sand" id="why-invest" aria-labelledby="ramnagar-connectivity-title">
  <div class="kv-content__shell">
    <div class="kv-rail-story__feature">
      <div class="kv-rail-story__heading">
        <span class="kv-content__label">What's Ahead</span>
        <h2 id="ramnagar-connectivity-title" class="kv-content__title">The Ramnagar Dehradun Express and Connectivity Around Ramnagar</h2>
      </div>
      <div class="kv-rail-story__image">
        <img loading="lazy" decoding="async" src="{{ asset('assets/img/FutureInfrastructureAroundRamnagar.webp') }}" alt="Connectivity around Ramnagar near The Koru Ville" width="687" height="809">
      </div>
    </div>

    <div class="kv-rail-story__article">
      <p class="kv-content__lede">Kilawali already sits on a working road network &mdash; national highways link it to Delhi-NCR, Moradabad, Kashipur and Ramnagar, Ramnagar's railway station gives it a direct rail connection to the capital, and Pantnagar Airport is a short drive away for domestic flights.</p>
      <p class="kv-content__lede">Rail connectivity has also improved. The Ramnagar&ndash;Dehradun Express, the first direct express train between Ramnagar and Dehradun, was flagged off in July 2026 and halts at Kashipur, Moradabad, Najibabad and Haridwar, linking the Kumaon and Garhwal regions by rail. Kashipur Junction and Ramnagar are among the Uttarakhand stations being redeveloped. A road connectivity project to improve access from Delhi-NCR and western Uttar Pradesh through Moradabad, Kashipur and Ramnagar, and tourism infrastructure upgrades around Ramnagar, have also been proposed, and their timelines rest with the authorities concerned.</p>
      <p class="kv-content__lede">A planned expressway linking Ramnagar and Dehradun would open direct connectivity to the Kumaon and Garhwal regions, an upcoming road connectivity project aims to improve access from Delhi-NCR and western Uttar Pradesh through Moradabad, Kashipur and Ramnagar, and tourism infrastructure upgrades are proposed in and around Ramnagar to expand hospitality and convention facilities in the belt.</p>
    </div>
  </div>
</section>



<!-- ============ WHO IT'S FOR (FULL WIDTH, LEFT ALIGNED) ============ -->

<section class="kv-content" id="who-invests">

  <div class="kv-content__shell">



    <div class="kv-content__intro kv-buyer-profiles__intro">



      <span class="kv-content__label">Who It Suits</span>



      <h2 class="kv-content__title">What Kind of Second Home Are You Looking For?</h2>



      <p class="kv-content__lede">A second home investment earns its value based on how you use your real estate asset on leisure days. Some families often visit to feel like guests in their holiday homes, while others prefer them for kids’ summer holidays, festivals, and long weekends. They do not need to worry about making packing lists and advance bookings. This resort-themed plotting project is one of the good places to invest in Uttarakhand real estate that is solely dedicated to villa owners.</p>



      <p class="kv-content__lede">From confirmation on the villa design to sharing common amenities with other residents, it creates a harmonious community in the heart of Uttarakhand. Once you agree to the terms and conditions, our sales team will describe to you the second home investment project that reflects your lifestyle and budget. </p>



    </div>



    <div class="kv-buyer-profiles__grid kv-mobile-carousel" role="group" aria-label="Second-home buyer profiles" tabindex="0">

      <article class="kv-content__card">
        <h3>Weekend Home Seekers from Any City</h3>
        <p>Whether you live in Delhi-NCR, Mumbai, Bengaluru, Jaipur, Lucknow, or any other major city, The Koru Ville offers a weekend home near Jim Corbett in Uttarakhand.</p>
      </article>

      <article class="kv-content__card">
        <h3>Wildlife and nature enthusiasts</h3>
        <p>If you like wildlife adventures, a weekend home near Jim Corbett offers an opportunity for a jungle safari close to Phato Gate.</p>
      </article>

      <article class="kv-content__card">
        <h3>Retirees</h3>
        <p>Make your retirement plan memorable by booking a quiet, lush green villa with access to all daily essentials.</p>
      </article>

      <article class="kv-content__card">
        <h3>NRIs and outstation buyers</h3>
        <p>Diversify your real estate portfolio with a second home investment that is managed well, even if you’re settled abroad.</p>
      </article>

      <article class="kv-content__card">
        <h3>Multi-generation families</h3>
        <p>Book a property for sale in Uttarakhand for family gatherings that suits all generations. It is equipped with a play area, a jogging track, and a common pool on the site.</p>
      </article>

      <article class="kv-content__card">
        <h3>Patient, long-term buyers</h3>
        <p>If you are comfortable holding property with documented paperwork for years and plan to use it yourself, this project is perfectly suitable for you.</p>
      </article>

    </div>



  </div>

</section>



<!-- ============ ADVANTAGES OF A SECOND HOME ============ -->

<section class="kv-content kv-content--olive" id="second-home-advantages">

  <div class="kv-content__shell">

    <div class="kv-content__intro">

      <span class="kv-content__label">Second Homes in Kilawali</span>

      <h2 class="kv-content__title">Advantages of a Second Home and Weekend Home in Kilawali</h2>

      <p class="kv-content__lede">Kilawali is a serene, small village near Jim Corbett National Park. Here's what a holiday home here gives a family that a city home can't.</p>

    </div>

    <div class="kv-content__cards kv-content__cards--mosaic kv-mobile-carousel" role="group" aria-label="Advantages of a second home" tabindex="0">

      <div class="kv-content__card kv-content__card--image kv-content__card--woodland"><h3>Access to Nature</h3><p>Trees, gardens and fresh air to enjoy every single day.</p></div>

      <div class="kv-content__card"><h3>Near Jim Corbett National Park</h3><p>Spend family time visiting the park and seeing its wildlife, birds and forests up close.</p></div>

      <div class="kv-content__card kv-content__card--alternate"><h3>A Serene Environment</h3><p>A hushed, peaceful place to relax and unwind.</p></div>

      <div class="kv-content__card kv-content__card--alternate"><h3>An Ideal Holiday Destination</h3><p>A ready base to return to for holidays and weekends.</p></div>

      <div class="kv-content__card"><h3>Fresh, Clean Air</h3><p>Far less pollution than the city, for a genuinely healthy environment.</p></div>

      <div class="kv-content__card"><h3>Plenty to Explore Nearby</h3><p>Jim Corbett National Park, Garjiya Devi Temple, Corbett Falls, the Kosi River and Tumaria Dam are all within easy reach for quality family time.</p></div>

      <div class="kv-content__card kv-content__card--alternate"><h3>Easy Access</h3><p>Well-connected roads to Ramnagar and Kashipur keep the peaceful setting within easy driving distance.</p></div>

    </div>

  </div>

</section>



<!-- ============ VIRTUAL TOUR ============ -->

<section class="kv-panel kv-panel--cream2 kv-map" id="map" aria-labelledby="kvMapTitle">
  <div class="kv-shell">
    <div class="kv-map__header">
      <div>
        <span class="kv-eyebrow">Virtual Tour</span>
        <h2 class="kv-display" id="kvMapTitle">Walk the Site Before You Visit</h2>
        <p>Explore the project's prime location in Kilawali on the map below, or book a private site visit for a guided tour.</p>
      </div>
      <a href="https://maps.app.goo.gl/JKDBpER1bCGxZoM29" target="_blank" rel="noopener noreferrer" class="kv-link-arrow kv-map__directions">
        Open in Google Maps
        <i aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 18 18 6M8 6h10v10"/></svg></i>
      </a>
    </div>

    <div class="kv-map__frame">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3179.9305532452545!2d78.9545938!3d29.314656299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6bbfe6b542d9f67f%3A0x79cc09e76313c64a!2sThe%20KoruVille!5e1!3m2!1sen!2sin!4v1783059642503!5m2!1sen!2sin"
              referrerpolicy="no-referrer-when-downgrade" title="The Koru Ville location map" allowfullscreen loading="lazy"></iframe>
      <ul class="kv-map__facts">
        <li><strong>15 Min Drive</strong> to Phato Gate</li>
        <li><strong>Walking Distance</strong> to Tumaria Dam</li>
        <li><strong>Guided Site Visits</strong> Daily</li>
      </ul>
    </div>
  </div>
</section>

<section class="kv-reviews" id="reviews" aria-labelledby="kvReviewsTitle">
  <div class="kv-shell">
    <div class="kv-reviews__head">
      <h2 id="kvReviewsTitle">Featured Reviews</h2>
      <a href="https://maps.app.goo.gl/JKDBpER1bCGxZoM29" target="_blank" rel="noopener noreferrer" class="kv-link-arrow">
        <svg class="kv-reviews__g" viewBox="0 0 48 48" aria-hidden="true">
          <path fill="#4285F4" d="M45 24c0-1.6-.1-2.8-.4-4H24v7.6h12c-.2 2-1.5 5-4.4 7l6.7 5.2C42.7 36.1 45 30.6 45 24Z"/>
          <path fill="#34A853" d="M24 46c6.2 0 11.4-2 15.3-5.6l-6.7-5.2c-1.9 1.3-4.4 2.2-8.6 2.2-5.9 0-10.9-3.9-12.7-9.3l-7 5.4C8.3 41.1 15.5 46 24 46Z"/>
          <path fill="#FBBC05" d="M11.3 28.1A13.8 13.8 0 0 1 10.6 24c0-1.4.2-2.8.6-4.1l-7-5.4A21.7 21.7 0 0 0 2 24c0 3.5.8 6.8 2.3 9.5l7-5.4Z"/>
          <path fill="#EA4335" d="M24 10.2c3.3 0 6 .9 8.2 2.9l6-6C34.5 3.5 29.8 2 24 2 15.5 2 8.3 6.9 4.3 14.5l7 5.4C13.1 14.1 18.1 10.2 24 10.2Z"/>
        </svg>
        Read Reviews on Google Maps
      </a>
    </div>

    @php
    $kvReviews = [
      ['name'=>'Aman Verma','text'=>'A well-planned, thematic township in a beautiful setting near Jim Corbett. The team was transparent about the layout and pricing, and the site visit was genuinely useful.'],
      ['name'=>'Priya Nair','text'=>'The location is genuinely close to the park boundary while still connected to Kashipur. Exactly what we were looking for — quiet, green and easy to reach.'],
      ['name'=>'Rahul Singh','text'=>'Visited the site in person — the resort-style layout and wide internal roads stood out. A good early-stage opportunity for anyone wanting land near Corbett.'],
    ];
    @endphp
    <div class="kv-reviews__rail">
      <div class="kv-reviews__track" tabindex="0" role="region" aria-label="Featured review cards">
        @foreach ($kvReviews as $review)
          <article class="kv-review">
            <div class="kv-review__author">
              <span aria-hidden="true">{{ strtoupper(substr($review['name'], 0, 1)) }}</span>
              <h3>{{ $review['name'] }}</h3>
            </div>
            <p>{{ $review['text'] }}</p>
          </article>
        @endforeach
      </div>

      <div class="kv-reviews__arrows" hidden>
        <button type="button" data-prev aria-label="Previous reviews">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" data-next aria-label="Next reviews">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->

<section class="kv-panel kv-panel--cream kv-faq" id="faq" aria-labelledby="kvFaqTitle">
  <div class="kv-shell kv-faq__grid">
    <div class="kv-faq__heading">
      <span class="kv-eyebrow">Common Questions</span>
      <h2 class="kv-display" id="kvFaqTitle">Frequently Asked Questions</h2>
    </div>
    <div class="kv-faq__box">
      @foreach ($homeFaqs as [$question, $answer])
        @if ($loop->index === 5)
          <details class="kv-faq__more">
            <summary><span>Read More FAQs</span><span>Show Less</span></summary>
        @endif
        <details class="kv-faq__item" name="home-faq">
          <summary class="kv-faq__q">
            <span>{{ $question }}</span>
            <i aria-hidden="true">+</i>
          </summary>
          <div class="kv-faq__a"><p>{{ $answer }}</p></div>
        </details>
        @if ($loop->last)
          </details>
        @endif
      @endforeach
    </div>
  </div>
</section>



<!-- ============ CONTACT ============ -->

<section class="kv-panel kv-panel--cream2 kv-contact" id="contact" aria-labelledby="kvContactTitle">
  <div class="kv-shell">
    <div class="kv-contact__grid">
      <div class="kv-contact__intro">
        <span class="kv-eyebrow">Get In Touch</span>
        <h2 class="kv-display" id="kvContactTitle">Plan a Private Visit</h2>
        <p>Plots near Jim Corbett National Park are more than just an investment — Buyers and investors have a chance to build a luxury villa that reflects their lifestyle. The Koru Ville is a thoughtfully designed thematic township for those seeking a closer connection to nature and a welcome escape from the city’s hustle. Our team will help you explore suitable plots, experience the site personally, and understand the pricing clearly.</p>

        <div class="kv-contact__rows">
          <div class="kv-contact__row">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.9 2.3Z"/></svg>
            <div><b>Office</b><a href="tel:+918377000300">+91 8377 000300</a></div>
          </div>
          <div class="kv-contact__row">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            <div><b>Email</b><a href="mailto:info@thekoruville.com">info@thekoruville.com</a></div>
          </div>
          <div class="kv-contact__row">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 22s7-6.4 7-12a7 7 0 1 0-14 0c0 5.6 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <div><b>Corporate Office</b><span>G-192, Sector 63, Noida, Uttar Pradesh – 201301</span></div>
          </div>
          <div class="kv-contact__row">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 22s7-6.4 7-12a7 7 0 1 0-14 0c0 5.6 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <div><b>Site Address</b><a href="https://maps.app.goo.gl/JKDBpER1bCGxZoM29" target="_blank" rel="noopener noreferrer">The Koru Ville, Kilawali, Kashipur, Uttarakhand – 244712</a></div>
          </div>
        </div>
      </div>

      <div class="kv-form">
        <form id="contactForm" onsubmit="submitContactForm(event)" novalidate>
          <div class="field kv-field">
            <label for="cFirst">Full Name</label>
            <input type="text" id="cFirst" name="name" autocomplete="name" aria-describedby="cFirstErr" required>
            <span class="err-msg" id="cFirstErr">Please enter your full name</span>
          </div>
          <div class="field kv-field">
            <label for="cEmail">Email</label>
            <input type="email" id="cEmail" name="email" autocomplete="email" aria-describedby="cEmailErr" required>
            <span class="err-msg" id="cEmailErr">Please enter a valid email</span>
          </div>
          <div class="field kv-field">
            <label for="cPhone">Phone</label>
            <input type="tel" id="cPhone" name="mobile" autocomplete="tel" inputmode="tel" aria-describedby="cPhoneErr" required>
            <span class="err-msg" id="cPhoneErr">Please enter a valid phone number</span>
          </div>
          <div class="field kv-field">
            <label for="cMessage">Message</label>
            <textarea id="cMessage" name="message" rows="4" placeholder="Tell us what you're looking for..."></textarea>
          </div>
          <button type="submit" class="kv-contact__submit">Send Enquiry</button>
        </form>
        <div class="progress-step" id="contactProgress" role="status">
          <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>
          <div class="progress-status" id="contactProgressStatus">Sending your enquiry&hellip;</div>
          <div class="progress-bar-track"><div class="progress-bar-fill" id="contactProgressBar"></div></div>
          <div class="progress-pct" id="contactProgressText">0%</div>
        </div>
        <div class="success-step" id="contactSuccess" role="status">
          <div class="check-circle"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>
          <h3>Thank You</h3>
          <p>We've received your enquiry. Our team will call you within 24 hours.</p>
        </div>
      </div>
    </div>
  </div>
</section>



<!-- WhatsApp Floating Button -->

<a

    href="https://wa.me/918377000300?text=Hello%20The%20Koru%20Ville,%20I%20would%20like%20to%20know%20more%20about%20your%20property."

    class="pd-whatsapp"

    target="_blank"

    rel="noopener noreferrer"

    aria-label="Chat with us on WhatsApp"

>

    <svg viewBox="0 0 32 32" aria-hidden="true">

        <path d="M16.02 3.2c-7.07 0-12.8 5.72-12.8 12.78 0 2.25.59 4.44 1.71 6.36L3.2 28.8l6.61-1.69a12.8 12.8 0 0 0 6.2 1.59h.01c7.06 0 12.78-5.73 12.78-12.79S23.08 3.2 16.02 3.2zm0 23.28h-.01c-1.94 0-3.85-.52-5.5-1.5l-.4-.24-3.92 1 1.05-3.82-.26-.41a10.55 10.55 0 1 1 9.04 4.97zm5.79-7.91c-.32-.16-1.9-.94-2.2-1.04-.3-.11-.52-.16-.74.16-.22.32-.84 1.04-1.03 1.26-.19.22-.38.24-.7.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.9-1.77-2.22-.19-.32-.02-.49.14-.65.14-.14.32-.38.48-.57.16-.19.21-.32.32-.54.11-.22.05-.41-.03-.57-.08-.16-.74-1.78-1.01-2.44-.27-.64-.54-.55-.74-.56h-.63c-.22 0-.57.08-.87.41-.3.32-1.14 1.11-1.14 2.7 0 1.59 1.17 3.13 1.33 3.35.16.22 2.3 3.51 5.58 4.92.78.34 1.39.55 1.87.7.79.25 1.51.21 2.08.13.64-.1 1.9-.78 2.17-1.54.27-.76.27-1.41.19-1.54-.08-.13-.3-.21-.62-.37z"/>

    </svg>

    <span class="pd-whatsapp-tooltip">Chat on WhatsApp</span>

</a>



<!-- ============ MARQUEE ============ -->

@include('partials.chrome.marquee', [
    'beforeFooter' => true,
    'items' => [
        'Resort-Themed Plots From 111 sq.yd',
        '15 Min From Phato Gate, Jim Corbett',
        'Book Your Private Site Visit',
        'Bookings Open at Kilawali',
        'Resort-Themed Plots From 111 to 139 sq.yd',
        '15 Min From Phato Gate, Jim Corbett',
        'Book Your Private Site Visit',
    ],
])

<!-- ============ READ MORE TOGGLE ============ -->

<script>

function toggleReadMore(btn) {

  var wrap = btn.closest('.expandable-block');

  if (!wrap) return;

  var hidden = wrap.querySelector('.read-more-content');

  if (!hidden) return;

  var isHidden = hidden.style.display === 'none';

  hidden.style.display = isHidden ? 'inline' : 'none';

  btn.textContent = isHidden ? 'Read Less' : 'Read More';

}

</script>



<!-- ============ ABOUT STATS NUMBER COUNTER ============ -->

<script>

(function() {

    'use strict';



    function animateCounter(el) {

        const text = el.textContent.trim();

        const match = text.match(/^([\d.,]+)/);

        if (!match) return;



        const numberStr = match[1].replace(/,/g, '');

        const endValue = parseFloat(numberStr);

        if (isNaN(endValue)) return;



        const suffix = text.slice(match[1].length);

        const decimalPlaces = numberStr.includes('.')

            ? numberStr.split('.')[1].length

            : 0;



        let startTime = null;

        const duration = 1800;



        function step(timestamp) {

            if (!startTime) startTime = timestamp;

            const progress = Math.min((timestamp - startTime) / duration, 1);

            const eased = 1 - Math.pow(1 - progress, 3);

            const currentValue = endValue * eased;

            el.textContent = currentValue.toFixed(decimalPlaces) + suffix;

            if (progress < 1) {

                requestAnimationFrame(step);

            } else {

                el.textContent = endValue.toFixed(decimalPlaces) + suffix;

            }

        }

        requestAnimationFrame(step);

    }



    function initCounters() {

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;



        const stats = document.querySelectorAll('.kv-home-about .kv-stat b');

        if (!stats.length) return;



        const observer = new IntersectionObserver((entries) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {

                    animateCounter(entry.target);

                    observer.unobserve(entry.target);

                }

            });

        }, { threshold: 0.5 });



        stats.forEach(el => observer.observe(el));

    }



    if (document.readyState === 'loading') {

        document.addEventListener('DOMContentLoaded', initCounters);

    } else {

        initCounters();

    }

})();

</script>



<!-- ============ STICKY SIDEBAR CTA ============ -->




<!-- ============ MODAL: OFFER / UNLOCK / BROCHURE ============ -->

<div class="modal-overlay kv-home-dialog" id="modal-offer" role="dialog" aria-modal="true" aria-labelledby="home-offer-title">

  <div class="modal-box modal-box-split">
    <button type="button" class="modal-close" onclick="closeModal('offer')" aria-label="Close">&times;</button>

    <div class="modal-split-media">

      <img loading="eager" decoding="async" src="{{ asset('assets/img/popup.webp') }}" alt="The Koru Ville — resort-themed residence at Kilawali">

      <span class="modal-split-tag">The Koru Ville &middot; Kilawali</span>

    </div>

    <div class="modal-split-content">

      <div class="modal-head">

        <span class="eyebrow">Limited Time</span>

        <h3 id="home-offer-title">Get in Touch</h3>

      </div>

      <div class="modal-body">

        <form id="form-offer" class="lp-form" data-prefix="of" onsubmit="submitGenericForm(event,'offer')" novalidate>

          <div class="field"><label for="ofFirst">Full Name</label><input type="text" id="ofFirst" aria-describedby="ofFirstErr"><span class="err-msg" id="ofFirstErr">Please enter your full name</span></div>

          <div class="field"><label for="ofEmail">Email</label><input type="email" id="ofEmail" aria-describedby="ofEmailErr"><span class="err-msg" id="ofEmailErr">Please enter a valid email</span></div>

          <div class="field"><label for="ofPhone">Phone</label><input type="tel" id="ofPhone" aria-describedby="ofPhoneErr"><span class="err-msg" id="ofPhoneErr">Please enter a valid phone number</span></div>

          <button type="submit" class="modal-submit">Claim My Offer</button>

          <p class="modal-disclaimer">By submitting, you agree to be contacted about The Koru Ville. No spam, ever.</p>

        </form>

        <div class="progress-step" id="progress-offer">

          <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>

          <div class="progress-status" id="status-offer">Verifying your details&hellip;</div>

          <div class="progress-bar-track"><div class="progress-bar-fill" id="bar-offer"></div></div>

          <div class="progress-pct" id="pct-offer">0%</div>

        </div>

        <div class="success-step" id="success-offer">

          <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>

          <h3>Offer Unlocked</h3>

          <p>A member of our team will call you shortly with your exclusive pricing.</p>

          <div class="success-actions"><button class="outline-btn" style="color:var(--maroon);border-color:var(--maroon);" onclick="closeModal('offer')">Close</button></div>

        </div>

      </div>

    </div>

  </div>

</div>



<div class="modal-overlay" id="modal-unlock">

  <div class="modal-box">

    <div class="modal-head">

      <button class="modal-close" onclick="closeModal('unlock')">&times;</button>

      <span class="eyebrow">Unlock Content</span>

      <h3 id="unlockTitle">Unlock Layout Plan</h3>

    </div>

    <div class="modal-body">

      <form id="form-unlock" class="lp-form" onsubmit="submitGenericForm(event,'unlock')" novalidate>

        <div class="field"><label>Full Name</label><input type="text" id="lpFirst"><span class="err-msg" id="lpFirstErr">Please enter your Full name</span></div>

        <div class="field"><label>Email</label><input type="email" id="lpEmail"><span class="err-msg" id="lpEmailErr">Please enter a valid email</span></div>

        <div class="field"><label>Phone</label><input type="tel" id="lpPhone"><span class="err-msg" id="lpPhoneErr">Please enter a valid phone number</span></div>

        <button type="submit" class="modal-submit">Unlock Now</button>

        <p class="modal-disclaimer">By submitting, you agree to be contacted about The Koru Ville. No spam, ever.</p>

      </form>

      <div class="progress-step" id="progress-unlock">

        <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>

        <div class="progress-status" id="status-unlock">Verifying your details&hellip;</div>

        <div class="progress-bar-track"><div class="progress-bar-fill" id="bar-unlock"></div></div>

        <div class="progress-pct" id="pct-unlock">0%</div>

      </div>

      <div class="success-step" id="success-unlock">

        <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>

        <h3 id="unlockSuccessTitle">Unlocked</h3>

        <p>Our team has received your request and will share the document shortly. You can also preview it below.</p>

        <div class="success-actions">

          <button class="gold-btn" onclick="viewUnlockedDoc()">View Full Screen</button>

          <button class="outline-btn" style="color:var(--maroon);border-color:var(--maroon);" onclick="closeModal('unlock')">Close</button>

        </div>

      </div>

    </div>

  </div>

</div>



<div class="modal-overlay kv-home-dialog" id="modal-brochure" role="dialog" aria-modal="true" aria-labelledby="home-brochure-title">

  <div class="modal-box">
    <button type="button" class="modal-close" onclick="closeModal('brochure')" aria-label="Close">&times;</button>

    <div class="modal-head">

      <span class="eyebrow">Download</span>

      <h3 id="home-brochure-title">Get the Koru Ville Brochure</h3>

    </div>

    <div class="modal-body">

      <form id="form-brochure" class="lp-form" onsubmit="submitGenericForm(event,'brochure')" novalidate>

        <div class="field"><label for="brFirst">Full Name</label><input type="text" id="brFirst" aria-describedby="brFirstErr"><span class="err-msg" id="brFirstErr">Please enter your full name</span></div>

        <div class="field"><label for="brEmail">Email</label><input type="email" id="brEmail" aria-describedby="brEmailErr"><span class="err-msg" id="brEmailErr">Please enter a valid email</span></div>

        <div class="field"><label for="brPhone">Phone</label><input type="tel" id="brPhone" aria-describedby="brPhoneErr"><span class="err-msg" id="brPhoneErr">Please enter a valid phone number</span></div>

        <button type="submit" class="modal-submit">Download Brochure</button>

        <p class="modal-disclaimer">By submitting, you agree to be contacted about The Koru Ville. No spam, ever.</p>

      </form>

      <div class="progress-step" id="progress-brochure">

        <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>

        <div class="progress-status" id="status-brochure">Verifying your details&hellip;</div>

        <div class="progress-bar-track"><div class="progress-bar-fill" id="bar-brochure"></div></div>

        <div class="progress-pct" id="pct-brochure">0%</div>

      </div>

      <div class="success-step" id="success-brochure">

        <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>

        <h3>Brochure Ready</h3>

        <p>Your brochure has been generated. View it below or check your inbox.</p>

        <div class="success-actions">

          <button class="gold-btn" onclick="openPdfViewer('brochure')">View Brochure</button>

          <button class="outline-btn" style="color:var(--maroon);border-color:var(--maroon);" onclick="closeModal('brochure')">Close</button>

        </div>

      </div>

    </div>

  </div>

</div>



<!-- ============ DOCUMENT / PDF VIEWER MODAL ============ -->

<div class="viewer-overlay" id="pdfViewer">

  <div class="viewer-box">

    <div class="viewer-head">

      <h3 id="pdfViewerTitle">Document</h3>

      <button onclick="closePdfViewer()">&times;</button>

    </div>

    <div class="viewer-content" id="pdfViewerContent"></div>

  </div>

</div>



<script>

/* ============================================================

   THE KORU VILLE — shared submission logic

   ============================================================ */

const CRM_ENDPOINT = "https://sumiramsairealtors.in/public/c/the-koruville-0b3hk/submit";



let _lpTarget = 'layout';



function isValidEmail(v){ return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((v||'').trim()); }

function isValidPhone(v){ return /^[0-9+\-\s()]{7,15}$/.test((v||'').trim()); }

function setError(input, errEl, hasError){

  if(!input) return;

  input.classList.toggle('error', !!hasError);

  if(errEl) errEl.classList.toggle('show', !!hasError);

}






function openModal(key){

  resetModalForm(key);

  if(key === 'unlock'){

    document.getElementById('unlockTitle').textContent =

      _lpTarget === 'price' ? 'Unlock Price List' : 'Unlock Layout Plan';

  }

  document.getElementById('modal-' + key).classList.add('show');

  document.body.style.overflow = 'hidden';

}

function closeModal(key){

  document.getElementById('modal-' + key).classList.remove('show');

  document.body.style.overflow = '';

}

function resetModalForm(key){

  const form = document.getElementById('form-' + key);

  if(form){

    form.reset();

    form.querySelectorAll('input').forEach(i => i.classList.remove('error'));

    form.querySelectorAll('.err-msg').forEach(e => e.classList.remove('show'));

    form.style.display = 'block';

  }

  const progress = document.getElementById('progress-' + key);

  const success = document.getElementById('success-' + key);

  if(progress) progress.style.display = 'none';

  if(success) success.style.display = 'none';

}



const FIELD_PREFIX = { offer: 'of', unlock: 'lp', brochure: 'br' };



function submitGenericForm(e, key){

  e.preventDefault();

  const p = FIELD_PREFIX[key];

  const first = document.getElementById(p + 'First');

  const last  = document.getElementById(p + 'Last');

  const email = document.getElementById(p + 'Email');

  const phone = document.getElementById(p + 'Phone');



  let valid = true;

  setError(first, document.getElementById(p + 'FirstErr'), !first.value.trim());

  if(!first.value.trim()) valid = false;



  setError(email, document.getElementById(p + 'EmailErr'), !isValidEmail(email.value));

  if(!isValidEmail(email.value)) valid = false;



  setError(phone, document.getElementById(p + 'PhoneErr'), !isValidPhone(phone.value));

  if(!isValidPhone(phone.value)) valid = false;



  if(!valid) return;



  const formData = new FormData();

  formData.append('name', (first.value.trim() + ' ' + (last ? last.value.trim() : '')).trim());

  formData.append('email', email.value.trim());

  formData.append('mobile', phone.value.trim());

  formData.append('source', 'The Koru Ville Website');

  formData.append('message',

    key === 'unlock'

      ? (_lpTarget === 'price' ? 'Requested Price List via website unlock form.' : 'Requested Layout Plan via website unlock form.')

      : key === 'brochure'

        ? 'Requested Brochure via website download form.'

        : 'Requested exclusive offer via popup form.'

  );



  runProgressAndSubmit(key, formData);

}



function submitContactForm(e){

  e.preventDefault();

  const first = document.getElementById('cFirst');

  const email = document.getElementById('cEmail');

  const phone = document.getElementById('cPhone');

  const message = document.getElementById('cMessage');



  let valid = true;

  setError(first, document.getElementById('cFirstErr'), !first.value.trim());

  if(!first.value.trim()) valid = false;

  setError(email, document.getElementById('cEmailErr'), !isValidEmail(email.value));

  if(!isValidEmail(email.value)) valid = false;

  setError(phone, document.getElementById('cPhoneErr'), !isValidPhone(phone.value));

  if(!isValidPhone(phone.value)) valid = false;

  if(!valid) return;



  const formData = new FormData();

  formData.append('name', first.value.trim());

  formData.append('email', email.value.trim());

  formData.append('mobile', phone.value.trim());

  formData.append('message', message.value.trim() || 'General enquiry via contact form.');

  formData.append('source', 'The Koru Ville Website — Contact Section');



  document.getElementById('contactForm').style.display = 'none';

  document.getElementById('contactProgress').style.display = 'block';

  animateProgress('contact', formData, () => {

    document.getElementById('contactProgress').style.display = 'none';

    document.getElementById('contactSuccess').style.display = 'block';

  });

}



function runProgressAndSubmit(key, formData){

  document.getElementById('form-' + key).style.display = 'none';

  document.getElementById('progress-' + key).style.display = 'block';

  animateProgress(key, formData, () => {

    document.getElementById('progress-' + key).style.display = 'none';

    document.getElementById('success-' + key).style.display = 'block';



    if(key === 'unlock'){

      document.getElementById('unlockSuccessTitle').textContent =

        _lpTarget === 'price' ? 'Price List Unlocked' : 'Layout Plan Unlocked';

    }

  });

}



function animateProgress(key, formData, onDone){

  const bar = document.getElementById('bar-' + key) || document.getElementById(key + 'ProgressBar');

  const pct = document.getElementById('pct-' + key) || document.getElementById(key + 'ProgressText');

  const status = document.getElementById('status-' + key) || document.getElementById(key + 'ProgressStatus');



  const statuses = [

    { at: 0,  msg: 'Verifying your details…' },

    { at: 25, msg: 'Submitting your request…' },

    { at: 55, msg: 'Preparing document…' },

    { at: 80, msg: 'Almost ready…' },

    { at: 95, msg: 'Finalising…' },

  ];

  function updateStatus(v){

    const matched = statuses.filter(s => v >= s.at).pop();

    if(matched && status) status.textContent = matched.msg;

  }



  let progress = 0;

  const interval = setInterval(() => {

    if(progress < 90){

      progress += (90 - progress) * 0.045;

      if(bar) bar.style.width = progress + '%';

      if(pct) pct.textContent = Math.floor(progress) + '%';

      updateStatus(Math.floor(progress));

    }

  }, 60);



  fetch(CRM_ENDPOINT, { method: 'POST', body: formData, headers: { 'Accept': 'application/json' } })

    .catch(() => {})

    .finally(() => {

      clearInterval(interval);

      if(bar){ bar.style.width = '100%'; bar.style.background = 'var(--success)'; }

      if(pct) pct.textContent = '100%';

      if(status) status.textContent = 'Done!';

      setTimeout(() => {

        if(bar){ bar.style.width = '0%'; bar.style.background = ''; }

        if(pct) pct.textContent = '0%';

        onDone();

      }, 650);

    });

}



function openPdfViewer(type){

  const title = document.getElementById('pdfViewerTitle');

  const content = document.getElementById('pdfViewerContent');

  if(type === 'brochure'){

    title.textContent = 'The Koru Ville Brochure';

    content.innerHTML = '<img src="https://images.unsplash.com/photo-1602491453631-e2a5ad90a131?auto=format&fit=crop&w=1000&q=80" alt="The Koru Ville brochure cover">' +

      '<p style="margin-top:16px;font-size:13px;color:#8a8a68;">Replace this preview with your real brochure PDF — e.g. swap this block for an &lt;iframe src="brochure.pdf"&gt;.</p>';

  }

  document.getElementById('pdfViewer').classList.add('show');

}

function viewUnlockedDoc(){

  const title = document.getElementById('pdfViewerTitle');

  const content = document.getElementById('pdfViewerContent');

  if(_lpTarget === 'price'){

    title.textContent = 'Price List';

    content.innerHTML = '<p style="font-size:14px;color:#4a4a37;line-height:1.7;">Thank you — your plot-wise price list request has been received. Our team will share the current rate card with you shortly by email and phone.</p>';

  } else {

    title.textContent = 'Layout Plan';

    content.innerHTML = '<p style="font-size:14px;color:#4a4a37;line-height:1.7;">Thank you — your layout plan request has been received. Our team will share the full site layout and plot numbering with you shortly by email and phone.</p>';

  }

  document.getElementById('pdfViewer').classList.add('show');

}

function closePdfViewer(){ document.getElementById('pdfViewer').classList.remove('show'); }



document.querySelectorAll('.modal-overlay').forEach(ov => {

  ov.addEventListener('click', (e) => {

    if(e.target === ov) closeModal(ov.id.slice('modal-'.length));

  });

});

document.getElementById('pdfViewer').addEventListener('click', (e) => {

  if(e.target.id === 'pdfViewer') closePdfViewer();

});



let _autoPopupShown = false;

window.addEventListener('load', () => {

  setTimeout(() => {

    if(!_autoPopupShown && !document.querySelector('.modal-overlay.show, #kvDrawer[open]')){

      _autoPopupShown = true;

      openModal('offer');

    }

  }, 8000);

});






(function(){

  const clips = Array.from(document.querySelectorAll('.section-vine-clip'));

  if(!clips.length) return;



  const items = clips.map(clip=>{

    const section = clip.closest('section');

    const paths = Array.from(clip.querySelectorAll('svg path')).map(p=>{

      const len = p.getTotalLength();

      p.style.strokeDasharray = len;

      p.style.strokeDashoffset = len;

      return { el:p, len };

    });

    return { section, paths };

  });



  function clamp(v, min, max){ return Math.max(min, Math.min(max, v)); }



  function updateSectionVines(){

    const vh = window.innerHeight;

    items.forEach(({ section, paths })=>{

      if(!section) return;

      const rect = section.getBoundingClientRect();

      const raw = (vh - rect.top) / (vh + rect.height);

      const progress = clamp(raw, 0, 1);

      const drawProgress = clamp(progress / 0.7, 0, 1);



      paths.forEach(({ el, len }, i)=>{

        const stagger = (i / paths.length) * 0.5;

        const localProgress = clamp((drawProgress - stagger) / (1 - stagger), 0, 1);

        el.style.strokeDashoffset = len * (1 - localProgress);



        const fillProgress = clamp((drawProgress - 0.85) / 0.15, 0, 1);

        el.style.fillOpacity = fillProgress * 0.32;

      });

    });

  }



  let ticking = false;

  window.addEventListener('scroll', () => {

    if(!ticking){ requestAnimationFrame(() => { updateSectionVines(); ticking = false; }); ticking = true; }

  }, { passive: true });

  window.addEventListener('resize', updateSectionVines);

  window.addEventListener('load', updateSectionVines);

  updateSectionVines();

})();





var BLOG_FORM_ENDPOINT = 'https://sumiramsairealtors.in/public/c/the-koruville-0b3hk/submit';



(function () {

  document.addEventListener('DOMContentLoaded', function () {

    initScrollReveal();

    initEnquiryForm();

  });



  function initScrollReveal() {

    var revealEls = document.querySelectorAll('.reveal');

    if (!revealEls.length) return;



    if (!('IntersectionObserver' in window)) {

      revealEls.forEach(function (el) { el.classList.add('in'); });

      return;

    }



    var io = new IntersectionObserver(

      function (entries) {

        entries.forEach(function (entry) {

          if (entry.isIntersecting) {

            entry.target.classList.add('in');

            io.unobserve(entry.target);

          }

        });

      },

      { threshold: 0.12 }

    );



    revealEls.forEach(function (el) { io.observe(el); });

  }



  function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((v || '').trim()); }

  function isValidPhone(v) { return /^\d{10}$/.test((v || '').replace(/\D/g, '')); }



  function setError(input, errEl, hasError) {

    if (!input) return;

    input.classList.toggle('error', !!hasError);

    if (errEl) errEl.classList.toggle('show', !!hasError);

  }



  function initEnquiryForm() {

    var form = document.getElementById('blogEnquiryForm');

    if (!form) return;



    var progress = document.getElementById('blogFormProgress');

    var success = document.getElementById('blogFormSuccess');

    var fill = document.getElementById('blogProgressFill');

    var status = document.getElementById('blogProgressStatus');



    var name = document.getElementById('bgName');

    var email = document.getElementById('bgEmail');

    var phone = document.getElementById('bgPhone');

    var message = document.getElementById('bgMessage');



    if (phone) {

      phone.setAttribute('maxlength', '10');

      phone.addEventListener('input', function () {

        this.value = this.value.replace(/\D/g, '').slice(0, 10);

        setError(phone, document.getElementById('bgPhoneErr'), false);

      });

    }



    if (name) name.addEventListener('input', function () { setError(name, document.getElementById('bgNameErr'), false); });

    if (email) email.addEventListener('input', function () { setError(email, document.getElementById('bgEmailErr'), false); });



    form.addEventListener('submit', function (e) {

      e.preventDefault();



      var valid = true;



      setError(name, document.getElementById('bgNameErr'), !name.value.trim());

      if (!name.value.trim()) valid = false;



      setError(email, document.getElementById('bgEmailErr'), !isValidEmail(email.value));

      if (!isValidEmail(email.value)) valid = false;



      setError(phone, document.getElementById('bgPhoneErr'), !isValidPhone(phone.value));

      if (!isValidPhone(phone.value)) valid = false;



      if (!valid) return;



      var formData = new FormData();

      formData.append('name', name.value.trim());

      formData.append('email', email.value.trim());

      formData.append('mobile', phone.value.trim());

      formData.append('message', message.value.trim() || 'General enquiry via blog sidebar form.');

      formData.append('source', 'Blog Page — Sidebar Form');



      var csrfMeta = document.querySelector('meta[name="csrf-token"]');

      if (csrfMeta) formData.append('_token', csrfMeta.getAttribute('content'));



      form.style.display = 'none';

      progress.style.display = 'block';



      var statuses = [

        { at: 0, msg: 'Verifying your details…' },

        { at: 30, msg: 'Submitting your enquiry…' },

        { at: 70, msg: 'Almost there…' },

      ];

      function updateStatus(v) {

        var matched = statuses.filter(function (s) { return v >= s.at; }).pop();

        if (matched && status) status.textContent = matched.msg;

      }



      var pct = 0;

      var interval = setInterval(function () {

        if (pct < 90) {

          pct += (90 - pct) * 0.06;

          if (fill) fill.style.width = pct + '%';

          updateStatus(Math.floor(pct));

        }

      }, 60);



      fetch(BLOG_FORM_ENDPOINT, {

        method: 'POST',

        body: formData,

        headers: { 'Accept': 'application/json' }

      })

        .catch(function () {})

        .finally(function () {

          clearInterval(interval);

          if (fill) { fill.style.width = '100%'; fill.style.background = 'var(--c-moss-green)'; }

          if (status) status.textContent = 'Done!';

          setTimeout(function () {

            progress.style.display = 'none';

            success.style.display = 'block';

          }, 500);

        });

    });

  }

})();





var PD_FORM_ENDPOINT = 'https://sumiramsairealtors.in/public/c/the-koruville-0b3hk/submit';



(function () {

  document.addEventListener('DOMContentLoaded', function () {

    initScrollReveal();

    initEnquiryForm();

  });



  function initScrollReveal() {

    var revealEls = document.querySelectorAll('.reveal');

    if (!revealEls.length) return;



    if (!('IntersectionObserver' in window)) {

      revealEls.forEach(function (el) { el.classList.add('in'); });

      return;

    }



    var io = new IntersectionObserver(

      function (entries) {

        entries.forEach(function (entry) {

          if (entry.isIntersecting) {

            entry.target.classList.add('in');

            io.unobserve(entry.target);

          }

        });

      },

      { threshold: 0.12 }

    );



    revealEls.forEach(function (el) { io.observe(el); });

  }



  function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((v || '').trim()); }

  function isValidPhone(v) { return /^\d{10}$/.test((v || '').replace(/\D/g, '')); }



  function setError(input, errEl, hasError) {

    if (!input) return;

    input.classList.toggle('error', !!hasError);

    if (errEl) errEl.classList.toggle('show', !!hasError);

  }



  function initEnquiryForm() {

    var form = document.getElementById('pdEnquiryForm');

    if (!form) return;



    var progress = document.getElementById('pdFormProgress');

    var success = document.getElementById('pdFormSuccess');

    var fill = document.getElementById('pdProgressFill');

    var status = document.getElementById('pdProgressStatus');



    var name = document.getElementById('pdName');

    var email = document.getElementById('pdEmail');

    var phone = document.getElementById('pdPhone');

    var message = document.getElementById('pdMessage');



    if (phone) {

      phone.setAttribute('maxlength', '10');

      phone.addEventListener('input', function () {

        this.value = this.value.replace(/\D/g, '').slice(0, 10);

        setError(phone, document.getElementById('pdPhoneErr'), false);

      });

    }



    if (name) name.addEventListener('input', function () { setError(name, document.getElementById('pdNameErr'), false); });

    if (email) email.addEventListener('input', function () { setError(email, document.getElementById('pdEmailErr'), false); });



    form.addEventListener('submit', function (e) {

      e.preventDefault();



      var valid = true;



      setError(name, document.getElementById('pdNameErr'), !name.value.trim());

      if (!name.value.trim()) valid = false;



      setError(email, document.getElementById('pdEmailErr'), !isValidEmail(email.value));

      if (!isValidEmail(email.value)) valid = false;



      setError(phone, document.getElementById('pdPhoneErr'), !isValidPhone(phone.value));

      if (!isValidPhone(phone.value)) valid = false;



      if (!valid) return;



      var formData = new FormData();

      formData.append('name', name.value.trim());

      formData.append('email', email.value.trim());

      formData.append('mobile', phone.value.trim());

      formData.append('message', message.value.trim() || 'General enquiry via post detail sidebar form.');

      formData.append('source', 'Post Detail Page — Sidebar Form');

      formData.append('page_url', window.location.href);



      var csrfMeta = document.querySelector('meta[name="csrf-token"]');

      if (csrfMeta) formData.append('_token', csrfMeta.getAttribute('content'));



      form.style.display = 'none';

      progress.style.display = 'block';



      var statuses = [

        { at: 0, msg: 'Verifying your details…' },

        { at: 30, msg: 'Submitting your enquiry…' },

        { at: 70, msg: 'Almost there…' },

      ];

      function updateStatus(v) {

        var matched = statuses.filter(function (s) { return v >= s.at; }).pop();

        if (matched && status) status.textContent = matched.msg;

      }



      var pct = 0;

      var interval = setInterval(function () {

        if (pct < 90) {

          pct += (90 - pct) * 0.06;

          if (fill) fill.style.width = pct + '%';

          updateStatus(Math.floor(pct));

        }

      }, 60);



      fetch(PD_FORM_ENDPOINT, {

        method: 'POST',

        body: formData,

        headers: { 'Accept': 'application/json' }

      })

        .catch(function () {})

        .finally(function () {

          clearInterval(interval);

          if (fill) { fill.style.width = '100%'; fill.style.background = 'var(--c-moss-green)'; }

          if (status) status.textContent = 'Done!';

          setTimeout(function () {

            progress.style.display = 'none';

            success.style.display = 'block';

          }, 500);

        });

    });

  }

})();



document.addEventListener('DOMContentLoaded', function () {

    const revealEls = document.querySelectorAll('.reveal');



    if (!revealEls.length) return;



    const observer = new IntersectionObserver((entries) => {

        entries.forEach((entry) => {

            if (entry.isIntersecting) {

                entry.target.classList.add('is-visible');

                observer.unobserve(entry.target);

            }

        });

    }, {

        threshold: 0.1,

        rootMargin: '0px 0px -50px 0px'

    });



    revealEls.forEach((el) => observer.observe(el));

});

</script>



@endsection
