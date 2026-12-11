<!-- ============ MODAL: OFFER / UNLOCK / BROCHURE ============ -->
<div class="modal-overlay kv-public-dialog" id="modal-offer"
     data-auto-popup="{{ request()->is('terms-and-conditions', 'disclaimer') ? 'false' : 'true' }}"
     data-lead-source="{{ request()->is('privacy-policy', 'terms-and-conditions') ? 'The Koru Ville Website — Privacy Policy Page' : 'The Koru Ville Website' }}"
     role="dialog" aria-modal="true" aria-labelledby="home-offer-title">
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
        @include('partials.chrome.dialog-progress', ['key' => 'offer'])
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
<div class="modal-overlay kv-public-dialog" id="modal-unlock" role="dialog" aria-modal="true" aria-labelledby="unlockTitle">
  <div class="modal-box">
    <button type="button" class="modal-close" onclick="closeModal('unlock')" aria-label="Close">&times;</button>
    <div class="modal-head">
      <span class="eyebrow">Unlock Content</span>
      <h3 id="unlockTitle">Unlock Layout Plan</h3>
    </div>
    <div class="modal-body">
      <form id="form-unlock" class="lp-form" onsubmit="submitGenericForm(event,'unlock')" novalidate>
        @csrf
        <div class="field"><label for="lpFirst">Full Name</label><input type="text" id="lpFirst" aria-describedby="lpFirstErr"><span class="err-msg" id="lpFirstErr">Please enter your full name</span></div>
        <div class="field"><label for="lpEmail">Email</label><input type="email" id="lpEmail" aria-describedby="lpEmailErr"><span class="err-msg" id="lpEmailErr">Please enter a valid email</span></div>
        <div class="field"><label for="lpPhone">Phone</label><input type="tel" id="lpPhone" aria-describedby="lpPhoneErr"><span class="err-msg" id="lpPhoneErr">Please enter a valid phone number</span></div>
        <button type="submit" class="modal-submit">Unlock Now</button>
        <p class="modal-disclaimer">By submitting, you agree to be contacted about The Koru Ville. No spam, ever.</p>
      </form>
      @include('partials.chrome.dialog-progress', ['key' => 'unlock'])
      @include('partials.chrome.document-success', ['key' => 'unlock', 'title' => 'Document Ready', 'linkLabel' => 'View PDF'])
    </div>
  </div>
</div>
<div class="modal-overlay kv-public-dialog" id="modal-brochure" role="dialog" aria-modal="true" aria-labelledby="home-brochure-title">
  <div class="modal-box">
    <button type="button" class="modal-close" onclick="closeModal('brochure')" aria-label="Close">&times;</button>
    <div class="modal-head">
      <span class="eyebrow">Download</span>
      <h3 id="home-brochure-title">Get the Koru Ville Brochure</h3>
    </div>
    <div class="modal-body">
      <form id="form-brochure" class="lp-form" onsubmit="submitGenericForm(event,'brochure')" novalidate>
        @csrf
        <div class="field"><label for="brFirst">Full Name</label><input type="text" id="brFirst" aria-describedby="brFirstErr"><span class="err-msg" id="brFirstErr">Please enter your full name</span></div>
        <div class="field"><label for="brEmail">Email</label><input type="email" id="brEmail" aria-describedby="brEmailErr"><span class="err-msg" id="brEmailErr">Please enter a valid email</span></div>
        <div class="field"><label for="brPhone">Phone</label><input type="tel" id="brPhone" aria-describedby="brPhoneErr"><span class="err-msg" id="brPhoneErr">Please enter a valid phone number</span></div>
        <button type="submit" class="modal-submit">Download Brochure</button>
        <p class="modal-disclaimer">By submitting, you agree to be contacted about The Koru Ville. No spam, ever.</p>
      </form>
      @include('partials.chrome.dialog-progress', ['key' => 'brochure'])
      @include('partials.chrome.document-success', ['key' => 'brochure', 'title' => 'Brochure Ready', 'linkLabel' => 'View Brochure'])
    </div>
  </div>
</div>
