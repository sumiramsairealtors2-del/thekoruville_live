@extends('layouts.public')

@section('title', 'Blog - Latest Articles')

@section('content')
<!-- ============ HERO ============ -->
<section class="hero" id="home">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 0.0 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 0.0 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container hero-inner">
    <span class="eyebrow">The Koru Ville &middot; Kilawali, Uttarakhand</span>
    <h1>The <em>Koru</em> Ville</h1>
    <div class="hero-sub">Resort-Themed Plots at the Gateway to Jim Corbett</div>
    <p class="lede">Welcome to The Koru Ville Kilawali &mdash; an upcoming resort-themed plotted township where you build your own home, just 15 minutes by drive from Phato Gate, one of Jim Corbett's most sought-after safari entry points.</p>
    <div class="hero-actions">
      <button class="gold-btn" onclick="openModal('offer')">Enquire About Plots</button>
      <button class="outline-btn" onclick="openModal('brochure')">Download Brochure</button>
      <button class="outline-btn" onclick="openModal('offer')">Book a Site Visit</button>
    </div>
    <div class="hero-stats">
      <div><b>3.5 Acres</b><span>Resort-Themed Township</span></div>
      <div><b>15 Min</b><span>Drive to Phato Gate</span></div>
      <div><b>111 sq.yd</b><span>Plots Onwards</span></div>
      <div><b>Gated</b><span>Resort-Style Layout</span></div>
    </div>
  </div>
  <!--<div class="scroll-cue"><span>Scroll</span><span class="line"></span></div>-->
</section>

<!-- ============ ABOUT ============ -->
<section class="about texture-leaf" id="about">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 96.1 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 96.1 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container about-grid">
    <div class="about-media reveal">
      <img class="img-main" src="assets/img/tigerzindahai.webp" alt="Forest landscape near Jim Corbett National Park">
      <div class="img-float"><img src="/assets/img/thekoruville.webp" alt="The Koru Ville site in Kilawali, Uttarakhand"></div>
    </div>
    <div class="about-copy reveal">
      <span class="eyebrow">About The Koru Ville</span>
      <h2 class="h2">A Resort-Themed Address at the Gateway to Jim Corbett</h2>
      <p class="lede">There's a particular kind of quiet that settles over Kilawali in the early hours &mdash; mist over the fields, the distant call of birds from the direction of Tumaria, and somewhere beyond it all, the forest that has drawn travelers to this part of Uttarakhand for nearly a hundred years. The Koru Ville is being built into that quiet, not over it.</p>
      <p class="lede">Coming soon to Kilawali, Uttarakhand, This project is a resort-themed residential plotted township spread across 3.5 acres, positioned at the gateway to Jim Corbett National Park &mdash; India's oldest national park and the birthplace of Project Tiger. This is planned, documented land laid out within a resort-style community, where owners design and build their own home at their own pace.</p>
      <p class="lede">The Project is sits along the Kashipur&ndash;Ramnagar highway belt, just outside the notified park boundary &mdash; close enough to feel the forest every single day, without ever crossing into the reserve itself.</p>
      <ul class="about-list">
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> Resort-themed plotted township spread across 3.5 acres</li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> Residential plots only &mdash; design and build entirely on your own terms</li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> Just outside the notified boundary of Jim Corbett National Park</li>
        <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8A8F69" stroke-width="1.6"><path d="M20 6L9 17l-5-5"/></svg> On the Kashipur&ndash;Ramnagar highway corridor</li>
      </ul>
    </div>
  </div>
</section>

<!-- ============ THE PLOTS: WHAT'S COMING ============ -->
<section class="why-corbett texture-mountain" id="plots">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 192.2 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 192.2 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container">
    <div class="section-intro reveal">
      <h2 class="h2">What's Coming</h2>
      <p class="lede">A resort-themed layout of documented residential plots, designed around how you actually intend to live and host.</p>
    </div>
    <div class="why-grid">
      <div class="why-card reveal"><h3>Resort-Themed Residential Plots</h3><p>Plots start from 111 sq. yd, with additional sizes at 125 sq. yd and 139 sq. yd &mdash; from a compact weekend retreat to a larger family home, every plot sits inside a resort-themed layout, not a plain residential grid.</p></div>
      <div class="why-card reveal"><h3>Restaurant-Themed Plot Cluster</h3><p>A dedicated cluster of restaurant-themed plots is planned around open dining areas and shared gathering spots, for owners who think of their home as somewhere to host as much as somewhere to live.</p></div>
      <div class="why-card reveal"><h3>Gated, Resort-Style Infrastructure</h3><p>Wide internal roads, a secured boundary wall, clearly marked plot divisions and shared resort-style common areas define the layout &mdash; built around green, open surroundings.</p></div>
      <div class="why-card reveal"><h3>Your Land, Your Design</h3><p>There are no built structures for sale here. That means complete freedom over what you build, when you build it, and how it reflects the way you want to live.</p></div>
      <div class="why-card reveal"><h3>A Destination That Isn't Going Anywhere</h3><p>Jim Corbett has drawn visitors since 1936. Land near a destination with that kind of history behaves differently than land near a passing trend.</p></div>
      <div class="why-card reveal"><h3>Still Early, Not Already Priced Out</h3><p>Compare this belt to Nainital or Mussoorie, where land has long since become scarce and expensive &mdash; this is still a forming market, exactly the window early buyers look for.</p></div>
    </div>
  </div>
</section>

<!-- ============ AMENITIES ============ -->
<section class="amenities" id="amenities">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 288.3 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 288.3 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container">
    <div class="section-intro center reveal" style="margin-left:auto;margin-right:auto;">
      <span class="eyebrow">Experience Resort Living Every Day</span>
      <h2 class="h2">A Resort-Style Community, Built to Last</h2>
      <p class="lede">Even though owners build their own individual homes, the surrounding community is designed to already feel like a retreat.</p>
    </div>
  </div>
  <div class="amen-grid">
    <div class="amen-card reveal"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.4"><rect x="3" y="11" width="18" height="10" rx="1"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg><h3>Gated Security</h3><p>Round-the-clock, CCTV-monitored security across the secured boundary wall.</p></div>
    <div class="amen-card reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
    <path d="M9 22L11 2"/>
    <path d="M15 22L13 2"/>
    <path d="M12 4v2"/>
    <path d="M12 8v2"/>
    <path d="M12 12v2"/>
    <path d="M12 16v2"/>
    <path d="M12 20v2"/>
     </svg>
     <h3>Wide Internal Roads</h3><p>Thoughtfully planned internal roads connecting every plot in the layout.</p></div>
    <div class="amen-card reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
    <path d="M2 11L12 3L22 11"/>
    <path d="M4 10V20H20V10"/>
    <path d="M9 20V14H15V20"/>
    <path d="M7 8H17"/>
    <path d="M6 12H18"/>
    </svg>
    <h3>Clubhouse</h3><p>A shared resort-style clubhouse at the heart of the community.</p></div>
    <div class="amen-card reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
    <path d="M7 8V4a2 2 0 1 1 4 0v12"/>
    <path d="M7 7h3"/>
    <path d="M7 10h3"/>
    <path d="M2 18c1.5 1 2.5 1 4 0s2.5-1 4 0 2.5 1 4 0 2.5-1 4 0"/>
    <path d="M2 21c1.5 1 2.5 1 4 0s2.5-1 4 0 2.5 1 4 0 2.5-1 4 0"/>
</svg><h3>Swimming Pool</h3><p>A resort-themed pool for owners and their guests.</p></div>
    <div class="amen-card reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 21V13"/>
    <path d="M12 4l3 4h-2l3 4H8l3-4H9l3-4z"/>
    <path d="M8 21h8"/>
</svg><h3>Children's Play Area &amp; Jogging Track</h3><p>Dedicated open spaces for families and everyday fitness.</p></div>
    <div class="amen-card reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
    <path d="M12 21V14"/>
    <path d="M12 14c3.5 0 6-2.5 6-6 0-2.8-2.5-5-6-5S6 5.2 6 8c0 3.5 2.5 6 6 6z"/>
    <path d="M8 21h8"/>
    <path d="M4 18c1.5-1 3-1 4.5 0"/>
    <path d="M15.5 18c1.5-1 3-1 4.5 0"/>
</svg><h3>Landscaped Gardens</h3><p>Green, open surroundings woven through the layout.</p></div>
    <div class="amen-card reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
    <path d="M7 16a4 4 0 1 1 .7-7.9A5 5 0 0 1 18 10a3 3 0 1 1 0 6H7z"/>
    <path d="M9 18v3"/>
    <path d="M12 18v3"/>
    <path d="M15 18v3"/>
    <path d="M8 21h8"/>
</svg><h3>Rainwater Harvesting</h3><p>Sustainable systems built into the township's planning.</p></div>
    <div class="amen-card reveal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
    <path d="M7 2v8"/>
    <path d="M5 2v4"/>
    <path d="M9 2v4"/>
    <path d="M7 10v12"/>
    <path d="M16 2v20"/>
    <path d="M16 2c2 0 3 2 3 4s-1 4-3 4"/>
</svg><h3>Restaurant-Themed Cluster</h3><p>A dedicated plot cluster built around shared dining and gathering spaces.</p></div>
  </div>
</section>

<!-- ============ LOCATION INTELLIGENCE ============ -->
<section class="location-intel" id="why-this-location">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 384.4 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 384.4 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container">
    <div class="section-intro reveal">
      <span class="eyebrow">Why This Location</span>
      <h2 class="h2">Kilawali, at the Gateway to Jim Corbett</h2>
      <p class="lede">That's really the case for residential plots in Jim Corbett's Kilawali belt in one line — proximity without isolation. Kilawali sits along a working highway corridor, not a dead-end village road, which means the same drive that brings you within minutes of the park boundary also connects you back to Kashipur's markets, hospitals, and rail link in the other direction.

It's a balance that's harder to find than it sounds. Villages tucked deeper into the buffer zone often trade connectivity for proximity — beautiful, but a longer haul for anything beyond daily essentials. Towns closer to Ramnagar, on the other hand, have largely built out their available land already, pushing prices up accordingly. Kilawali sits in the middle of that trade-off: near enough to the park that the forest is part of daily life, developed enough that it isn't cut off.

For anyone comparing residential plots near Jim Corbett across different villages, that's usually the first thing worth checking — not just how close a plot is to the park on a map, but how the surrounding road network actually connects it to the rest of the region on any given day.</p>
    </div>
    <div class="loc-grid">
      <div class="loc-card reveal">
        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 2C8 6 5 9 5 13a7 7 0 0014 0c0-4-3-7-7-11z"/></svg><h3>Nature &amp; Wildlife</h3></div>
        <table class="loc-table">
          <tr><td>Phato Gate (Jim Corbett)</td><td>15 min drive</td></tr>
          <tr><td>Tumaria Dam</td><td>Walking distance</td></tr>
          <tr><td>Garjia Devi Temple</td><td>Short drive</td></tr>
        </table>
      </div>
      <div class="loc-card reveal">
        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 8h6M9 12h6M9 16h3"/></svg><h3>Everyday Essentials</h3></div>
        <table class="loc-table">
          <tr><td>Nearest School</td><td>~15 min</td></tr>
          <tr><td>AIIMS Hospital</td><td>~34 min</td></tr>
        </table>
      </div>
      <div class="loc-card reveal">
        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 19h16M6 19V9l6-5 6 5v10"/></svg><h3>Rail &amp; Air</h3></div>
        <table class="loc-table">
          <tr><td>Gaushala Railway Station</td><td>~11 km</td></tr>
          <tr><td>Kashipur Junction</td><td>~20 km</td></tr>
          <tr><td>Ramnagar Railway Station</td><td>~23 km</td></tr>
          <tr><td>Pantnagar Airport</td><td>~66 km</td></tr>
        </table>
      </div>
      <div class="loc-card reveal">
        <div class="loc-card-head"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M3 20l6-10 4 6 3-5 5 9z"/></svg><h3>Reach of Delhi&#8209;NCR</h3></div>
        <table class="loc-table">
          <tr><td>Delhi NCR</td><td>~5&ndash;6 hrs by road</td></tr>
          <tr><td>Kashipur&ndash;Ramnagar Highway</td><td>Direct corridor</td></tr>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- ============ WHO IT'S FOR ============ -->
<section class="who-invests" id="who-invests">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 480.5 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 480.5 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container">
    <div class="section-intro reveal">
      <span class="eyebrow">Who It's For</span>
      <h2 class="h2">Who The Koru Ville Plots Are For</h2>
      <p class="lede">Thoughtfully designed to meet the needs of discerning homebuyers and smart investors.</p>
    </div>
    <div class="who-grid">
      <div class="who-card reveal"><h3>Second-Home Seekers</h3><p>Delhi-NCR families who want a forest-adjacent retreat without hill-station prices.</p></div>
      <div class="who-card reveal"><h3>Wildlife &amp; Nature Enthusiasts</h3><p>Regular Corbett visitors who'd rather build a base here than keep booking a stay every trip.</p></div>
      <div class="who-card reveal"><h3>Long-Term Land Investors</h3><p>Buyers comfortable holding a documented asset through an early-growth market cycle.</p></div>
      <div class="who-card reveal"><h3>Retirement Planners</h3><p>Those looking for a quieter, greener setting with real infrastructure nearby.</p></div>
      <div class="who-card reveal"><h3>NRIs &amp; Outstation Buyers</h3><p>Buyers wanting a gated, low-maintenance land asset they can build on over time.</p></div>
    </div>
  </div>
</section>

<!-- ============ LAYOUT PLAN + PRICE LIST (merged, unlock-only) ============ -->
<section class="locked-section" id="layout-price">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 576.6 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 576.6 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container">
    <div class="section-intro reveal">
      <span class="eyebrow">Site Layout &amp; Investment</span>
      <h2 class="h2">Layout Plan &amp; Pricing</h2>
      <p class="lede">The Koru Ville's layout sets out defined residential plots, including a restaurant-themed cluster, within one gated boundary connected by wide internal roads. Rates vary by plot size and position within the resort-themed layout.</p>
    </div>
    <div class="locked-grid">
      <div class="unlock-card reveal">
        <div class="lock-icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.4"><rect x="5" y="11" width="14" height="9" rx="1"/><path d="M8 11V7a4 4 0 018 0v4"/></svg></div>
        <h3>Layout Plan</h3>
        <p>Share a few details to unlock the full site layout and plot numbering for The Koru Ville.</p>
        <div class="amenity-mini">
          <span>Kilawali, Kashipur</span><span>111 / 125 / 139 sq.yd</span><span>Gated Boundary</span>
        </div>
        <div style="margin-top:26px;"><button class="gold-btn" onclick="_lpTarget='layout';openModal('unlock')">Unlock Layout Plan</button></div>
      </div>
      <div class="unlock-card reveal">
        <div class="lock-icon-wrap"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.4"><rect x="5" y="11" width="14" height="9" rx="1"/><path d="M8 11V7a4 4 0 018 0v4"/></svg></div>
        <h3>Price List</h3>
        <p>Get the current, plot-wise price breakup for residential and restaurant-themed plots.</p>
        <div class="amenity-mini">
          <span>Residential Plots</span><span>Restaurant-Themed Cluster</span>
        </div>
        <p class="price-note">*Pricing shared only after unlock &mdash; illustrative rates are not published.</p>
        <div style="margin-top:14px;"><button class="gold-btn" onclick="_lpTarget='price';openModal('unlock')">Unlock Price List</button></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ VIRTUAL TOUR ============ -->
<section class="tour" id="map">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 672.7 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 672.7 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container">
    <div class="section-intro reveal">
      <span class="eyebrow">Virtual Tour</span>
      <h2 class="h2">Walk the Site Before You Visit</h2>
      <p class="lede" style="color:#d5d2ba;">Explore the project's prime location in Kilawali on the map below, or book a private site visit for a guided tour.</p>
    </div>
    <div class="tour-frame reveal">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3179.9305532452545!2d78.9545938!3d29.314656299999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6bbfe6b542d9f67f%3A0x79cc09e76313c64a!2sThe%20KoruVille!5e1!3m2!1sen!2sin!4v1783059642503!5m2!1sen!2sin" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="The Koru Ville location map"></iframe>
    </div>
    <div class="tour-badges reveal">
      <span>15 Min Drive to Phato Gate</span>
      <span>Walking Distance to Tumaria Dam</span>
      <span>Guided Site Visits Daily</span>
    </div>
  </div>
</section>

<!-- ============ GALLERY ============ -->
<section class="gallery">
  <div class="gallery-strip">
    <a href="#" onclick="return false;"><img src="assets/img/villa_koruvilla.png" alt="Wildlife in Jim Corbett National Park"></a>
    <a href="#" onclick="return false;"><img src="assets/img/tigerzindahai.webp" alt="Sal forest landscape near Kilawali"></a>
    <a href="#" onclick="return false;"><img src="assets/img/koru_villa_1.webp" alt="River near Jim Corbett"></a>
    <a href="#" onclick="return false;"><img src="assets/img/thekoruville.webp" alt="The Koru Ville site, Kilawali"></a>
    <a href="#" onclick="return false;"><img src="assets/img/karu_v_i_l_l_A.webp" alt="Elephant in the wild near Corbett"></a>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="faq" id="faq">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 768.9 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 768.9 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container">
    <div class="section-intro reveal">
      <span class="eyebrow">Common Questions</span>
      <h2 class="h2">Frequently Asked Questions</h2>
    </div>
    <div class="faq-list">
      <div class="faq-item reveal">
        <button class="faq-q" onclick="toggleFaq(this)">What is The Koru Ville? <span class="plus">+</span></button>
        <div class="faq-a"><p>The Koru Ville is an upcoming resort-themed residential plotted township coming up in Kilawali, Uttarakhand, at the gateway to Jim Corbett National Park.</p></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q" onclick="toggleFaq(this)">Where exactly is the project located? <span class="plus">+</span></button>
        <div class="faq-a"><p>The Koru Ville is located in Kilawali, Uttarakhand &mdash; 244712, along the Kashipur&ndash;Ramnagar highway corridor.</p></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q" onclick="toggleFaq(this)">How far is the project from Jim Corbett National Park? <span class="plus">+</span></button>
        <div class="faq-a"><p>The Koru Ville is just 15 minutes by drive from Phato Gate, one of the few Jim Corbett safari gates open all year round, including through the monsoon season.</p></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q" onclick="toggleFaq(this)">What plot sizes are available? <span class="plus">+</span></button>
        <div class="faq-a"><p>The Koru Ville plots are available starting from 111 sq. yd, with additional sizes at 125 sq. yd and 139 sq. yd.</p></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q" onclick="toggleFaq(this)">Is Kilawali located inside Jim Corbett National Park? <span class="plus">+</span></button>
        <div class="faq-a"><p>No. The Koru Ville sits just outside the notified park boundary, along the highway corridor that serves as the gateway to the park.</p></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q" onclick="toggleFaq(this)">Is the project suitable for full-time living or only weekend stays? <span class="plus">+</span></button>
        <div class="faq-a"><p>Both. With a school roughly 15 minutes away and a hospital around 34 minutes out, along with nearby rail and highway access, The Koru Ville Kilawali is designed to support full-time residents as well as weekend and holiday owners.</p></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q" onclick="toggleFaq(this)">How large is the township? <span class="plus">+</span></button>
        <div class="faq-a"><p>The township spans 3.5 acres of thoughtfully planned, resort-themed residential plots.</p></div>
      </div>
      <div class="faq-item reveal">
        <button class="faq-q" onclick="toggleFaq(this)">When will the project officially launch? <span class="plus">+</span></button>
        <div class="faq-a"><p>Launch details, including final pricing, allotment process, and site visit scheduling, will be announced as they're confirmed.</p></div>
      </div>
      <div class="faq-item reveal">
  <button class="faq-q" onclick="toggleFaq(this)">What makes residential plots in Jim Corbett different from plots elsewhere in Uttarakhand? <span class="plus">+</span></button>
  <div class="faq-a"><p>Plots in the Jim Corbett belt sit in the Terai region, where sal forests, seasonal rivers, and proximity to India's oldest national park create a cooler climate and a different pace of life compared to plains-based townships elsewhere in the state. The draw here isn't just land — it's direct access to a wildlife corridor that has attracted visitors for close to a century, along with the highway and market infrastructure that has grown up around it.</p></div>
</div>

<div class="faq-item reveal">
  <button class="faq-q" onclick="toggleFaq(this)">What should buyers verify before purchasing residential plots in Jim Corbett? <span class="plus">+</span></button>
  <div class="faq-a"><p>As with any land purchase near an eco-sensitive zone, buyers should confirm clear land title, check zoning status with a local advocate, and verify that the project has the necessary regulatory approvals before booking. It's also worth visiting the site in person to confirm access roads and terrain match what's shown in marketing material, rather than relying on photos alone.</p></div>
</div>

<div class="faq-item reveal">
  <button class="faq-q" onclick="toggleFaq(this)">What can owners of residential plots in Jim Corbett actually do in the area? <span class="plus">+</span></button>
  <div class="faq-a"><p>Beyond the safari itself, the region around Jim Corbett is suited to birdwatching, riverside walks near the dam, and short treks through the surrounding forest belt. For owners who visit periodically rather than living full-time, this gives the plot a purpose even outside of construction — a base for repeat visits tied to the park's activities and seasons.</p></div>
</div>
    </div>
  </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="contact" id="contact">
  <div class="section-vine-clip" aria-hidden="true">
    <div class="section-vine section-vine-left"><svg viewBox="0 865.0 734.23 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-left" xlink:href="#vine-left"/></svg></div>
    <div class="section-vine section-vine-right"><svg viewBox="0 865.0 734.24 460" preserveAspectRatio="xMidYMid slice"><use href="#vine-right" xlink:href="#vine-right"/></svg></div>
  </div>
  <div class="container contact-grid">
    <div class="contact-info reveal">
      <span class="eyebrow">Get In Touch</span>
      <h3 class="h2" style="font-size:34px;">Plan a Private Visit</h3>
      <p class="lede">Our team will help you shortlist a plot, walk the site and understand pricing &mdash; no pressure, just information.</p>
      <div class="contact-rows">
        <div><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3 19.5 19.5 0 01-6-6 19.8 19.8 0 01-3-8.7A2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.3 1.8.6 2.7a2 2 0 01-.5 2.1L8 9.8a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.5c.9.3 1.8.5 2.7.6a2 2 0 011.9 2.3z"/></svg><div><b>Office</b><span>+91 8377 000300</span></div></div>
        <div><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M4 4h16v16H4z"/><path d="M4 6l8 7 8-7"/></svg><div><b>Email</b><span>info@thekoruville.com</span></div></div>
       <div><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 22s7-6.4 7-12a7 7 0 10-14 0c0 5.6 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><div><b>Corporate Office</b><span>G-192, Sector 63, Noida, Uttar Pradesh &ndash; 201301</span></div></div>
        <div><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke-width="1.6"><path d="M12 22s7-6.4 7-12a7 7 0 10-14 0c0 5.6 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><div><b>Site Address</b><span>The Koru Ville, Kilawali, Kashipur, Uttarakhand &ndash; 244712</span></div></div>
      </div>
    </div>
    <div class="contact-form-card reveal">
      <form id="contactForm" onsubmit="submitContactForm(event)" novalidate>
          <div class="field">
            <label for="cFirst">Full Name</label>
            <input type="text" id="cFirst">
            <span class="err-msg" id="cFirstErr">Please enter your full name</span>
          </div>
        <div class="field">
          <label for="cEmail">Email</label>
          <input type="email" id="cEmail">
          <span class="err-msg" id="cEmailErr">Please enter a valid email</span>
        </div>
        <div class="field">
          <label for="cPhone">Phone</label>
          <input type="tel" id="cPhone">
          <span class="err-msg" id="cPhoneErr">Please enter a valid phone number</span>
        </div>
        <div class="field">
          <label for="cMessage">Message</label>
          <textarea id="cMessage" rows="4" placeholder="Tell us what you're looking for..."></textarea>
        </div>
        <button type="submit" class="modal-submit">Send Enquiry</button>
      </form>
      <div class="progress-step" id="contactProgress">
        <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>
        <div class="progress-status" id="contactProgressStatus">Sending your enquiry&hellip;</div>
        <div class="progress-bar-track"><div class="progress-bar-fill" id="contactProgressBar"></div></div>
        <div class="progress-pct" id="contactProgressText">0%</div>
      </div>
      <div class="success-step" id="contactSuccess">
        <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>
        <h3>Thank You</h3>
        <p>We've received your enquiry. Our team will call you within 24 hours.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ MARQUEE ============ -->
<div class="marquee-wrap">
  <div class="marquee-track" id="marqueeTrack">
    <span>Coming Soon to Kilawali</span>
    <span>Resort-Themed Plots From 111 sq.yd</span>
    <span>15 Min From Phato Gate, Jim Corbett</span>
    <span>Book Your Private Site Visit</span>
    <span>Coming Soon to Kilawali</span>
    <span>Resort-Themed Plots From 111 sq.yd</span>
    <span>15 Min From Phato Gate, Jim Corbett</span>
    <span>Book Your Private Site Visit</span>
  </div>
</div>


@endsection