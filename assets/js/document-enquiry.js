const pendingDocumentForms = new WeakSet();

async function submitDocument(key, type, formData, endpoint) {
  const form = document.getElementById('form-' + key);
  if (pendingDocumentForms.has(form)) return;

  const modal = document.getElementById('modal-' + key);
  const progress = document.getElementById('progress-' + key);
  const status = document.getElementById('status-' + key);
  const success = document.getElementById('success-' + key);
  const link = success.querySelector('[data-document-link]');
  const url = kvDocumentUrls[type];

  pendingDocumentForms.add(form);
  form.querySelector('.document-submit-error')?.remove();
  form.style.display = 'none';
  status.textContent = 'Sending your request…';
  progress.style.display = 'block';

  try {
    const response = await fetch(endpoint, {
      method: 'POST',
      body: formData,
      headers: { Accept: 'application/json' },
    });

    if (!response.ok) throw new Error('Lead submission failed');

    if (key === 'unlock') {
      document.getElementById('unlockSuccessTitle').textContent =
        type === 'price' ? 'Price List Unlocked' : 'Layout Plan Unlocked';
    }

    link.href = url;
    success.style.display = 'block';
    if (modal.classList.contains('show')) window.location.assign(url);
  } catch {
    form.style.display = 'block';
    const error = document.createElement('p');
    error.className = 'document-submit-error';
    error.setAttribute('role', 'alert');
    error.textContent = 'We couldn’t send your request. Please try again.';
    form.prepend(error);
  } finally {
    progress.style.display = 'none';
    pendingDocumentForms.delete(form);
  }
}
