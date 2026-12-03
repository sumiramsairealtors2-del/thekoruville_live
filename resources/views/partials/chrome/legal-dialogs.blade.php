<div class="modal-overlay" id="modal-offer">
  <div class="modal-box modal-box-split">
    <div class="modal-split-media">
      <img src="{{ asset('assets/img/koru_villa_1.webp') }}" alt="The Koru Ville — resort-themed residence at Kilawali">
      <span class="modal-split-tag">The Koru Ville &middot; Kilawali</span>
    </div>
    <div class="modal-split-content">
      <div class="modal-head">
        <button class="modal-close" onclick="closeModal('offer')">&times;</button>
        <span class="eyebrow">Limited Time</span>
        <h3>Get in Touch</h3>
      </div>
      <div class="modal-body">
        <form id="form-offer" class="lp-form" data-prefix="of" onsubmit="submitGenericForm(event,'offer')" novalidate>
          <div class="field"><label>Full Name</label><input type="text" id="ofFirst"><span class="err-msg" id="ofFirstErr">Please enter your full name</span></div>
          <div class="field"><label>Email</label><input type="email" id="ofEmail"><span class="err-msg" id="ofEmailErr">Please enter a valid email</span></div>
          <div class="field"><label>Phone</label><input type="tel" id="ofPhone"><span class="err-msg" id="ofPhoneErr">Please enter a valid phone number</span></div>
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

<!-- ============ MODAL: BROCHURE ============ -->
<div class="modal-overlay" id="modal-brochure">
  <div class="modal-box">
    <div class="modal-head">
      <button class="modal-close" onclick="closeModal('brochure')">&times;</button>
      <span class="eyebrow">Download</span>
      <h3>Get the Koru Ville Brochure</h3>
    </div>
    <div class="modal-body">
      <form id="form-brochure" class="lp-form" onsubmit="submitGenericForm(event,'brochure')" novalidate>
        <div class="field"><label>Full Name</label><input type="text" id="brFirst"><span class="err-msg" id="brFirstErr">Please enter your full name</span></div>
        <div class="field"><label>Email</label><input type="email" id="brEmail"><span class="err-msg" id="brEmailErr">Please enter a valid email</span></div>
        <div class="field"><label>Phone</label><input type="tel" id="brPhone"><span class="err-msg" id="brPhoneErr">Please enter a valid phone number</span></div>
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
   THE KORU VILLE — shared submission logic (same as homepage)
   ============================================================ */
const CRM_ENDPOINT = "https://sumiramsairealtors.in/public/c/the-koruville-0b3hk/submit"; // TODO: replace with real endpoint

function isValidEmail(v){ return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((v||'').trim()); }
function isValidPhone(v){ return /^[0-9+\-\s()]{7,15}$/.test((v||'').trim()); }
function setError(input, errEl, hasError){
  if(!input) return;
  input.classList.toggle('error', !!hasError);
  if(errEl) errEl.classList.toggle('show', !!hasError);
}


function openModal(key){
  resetModalForm(key);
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

const FIELD_PREFIX = { offer: 'of', brochure: 'br' };

function submitGenericForm(e, key){
  e.preventDefault();
  const p = FIELD_PREFIX[key];
  const first = document.getElementById(p + 'First');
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
  formData.append('name', first.value.trim());
  formData.append('email', email.value.trim());
  formData.append('mobile', phone.value.trim());
  formData.append('source', 'The Koru Ville Website — Privacy Policy Page');
  formData.append('message', key === 'brochure' ? 'Requested Brochure via website download form.' : 'Requested exclusive offer via popup form.');

  runProgressAndSubmit(key, formData);
}

function runProgressAndSubmit(key, formData){
  document.getElementById('form-' + key).style.display = 'none';
  document.getElementById('progress-' + key).style.display = 'block';
  animateProgress(key, formData, () => {
    document.getElementById('progress-' + key).style.display = 'none';
    document.getElementById('success-' + key).style.display = 'block';
  });
}

function animateProgress(key, formData, onDone){
  const bar = document.getElementById('bar-' + key);
  const pct = document.getElementById('pct-' + key);
  const status = document.getElementById('status-' + key);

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
function closePdfViewer(){ document.getElementById('pdfViewer').classList.remove('show'); }

document.querySelectorAll('.modal-overlay').forEach(ov => {
  ov.addEventListener('click', (e) => {
    if(e.target === ov) closeModal(ov.id.slice('modal-'.length));
  });
});
document.getElementById('pdfViewer').addEventListener('click', (e) => {
  if(e.target.id === 'pdfViewer') closePdfViewer();
});

@if($autoPopup)
let _autoPopupShown = false;
window.addEventListener('load', () => {
  setTimeout(() => {
    if(!_autoPopupShown && !document.querySelector('.modal-overlay.show, #kvDrawer[open]')){
      _autoPopupShown = true;
      openModal('offer');
    }
  }, 8000);
});

@endif
</script>
