<!-- ============ MODAL: OFFER / UNLOCK / BROCHURE ============ -->
<div class="modal-overlay kv-public-dialog" id="modal-offer"
     data-auto-popup="{{ request()->is('terms-and-conditions') ? 'false' : 'true' }}"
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
        @csrf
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
          <a class="gold-btn" data-document-link>View PDF</a>
          <button class="outline-btn" style="color:var(--maroon);border-color:var(--maroon);" onclick="closeModal('unlock')">Close</button>
        </div>
      </div>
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
      <div class="progress-step" id="progress-brochure">
        <svg class="koru-spin" viewBox="0 0 60 60" fill="none"><path class="koru" stroke-width="1.6" d="M30 52 C30 32 18 27 18 37 C18 45 27 46 27 39 C27 33 21 30 21 30"/></svg>
        <div class="progress-status" id="status-brochure">Verifying your details&hellip;</div>
        <div class="progress-bar-track"><div class="progress-bar-fill" id="bar-brochure"></div></div>
        <div class="progress-pct" id="pct-brochure">0%</div>
      </div>
      <div class="success-step" id="success-brochure">
        <div class="check-circle"><svg viewBox="0 0 24 24" fill="none" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg></div>
        <h3>Brochure Ready</h3>
        <p>Your brochure is ready to open.</p>
        <div class="success-actions">
          <a class="gold-btn" data-document-link>View Brochure</a>
          <button class="outline-btn" style="color:var(--maroon);border-color:var(--maroon);" onclick="closeModal('brochure')">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>
