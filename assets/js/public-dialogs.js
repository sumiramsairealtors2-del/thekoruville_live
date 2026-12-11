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
    form.querySelector('.document-submit-error')?.remove();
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
  formData.append('source', document.getElementById('modal-offer').dataset.leadSource);
  formData.append('message',
    key === 'unlock'
      ? (_lpTarget === 'price' ? 'Requested Price List via website unlock form.' : 'Requested Layout Plan via website unlock form.')
      : key === 'brochure'
        ? 'Requested Brochure via website download form.'
        : 'Requested exclusive offer via popup form.'
  );
  if (key === 'brochure') {
    submitDocument(key, 'brochure', formData, CRM_ENDPOINT);
    return;
  }
  if (key === 'unlock') {
    submitDocument(key, _lpTarget, formData, CRM_ENDPOINT);
    return;
  }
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

document.querySelectorAll('.modal-overlay').forEach(ov => {
  ov.addEventListener('click', (e) => {
    if(e.target === ov) closeModal(ov.id.slice('modal-'.length));
  });
});

let _autoPopupShown = false;
window.addEventListener('load', () => {
  if (document.getElementById('modal-offer').dataset.autoPopup !== 'true') return;
  setTimeout(() => {
    if(!_autoPopupShown && !document.querySelector('.modal-overlay.show, #kvDrawer[open]')){
      _autoPopupShown = true;
      openModal('offer');
    }
  }, 8000);
});
