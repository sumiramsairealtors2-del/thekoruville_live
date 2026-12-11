const pendingDocumentForms = new WeakSet();

async function submitDocument(key, type, formData) {
  const form = document.getElementById('form-' + key);
  if (pendingDocumentForms.has(form)) return;

  const modal = document.getElementById('modal-' + key);
  const progress = document.getElementById('progress-' + key);
  const status = document.getElementById('status-' + key);
  const success = document.getElementById('success-' + key);
  const link = success.querySelector('[data-document-link]');
  const url = kvDocumentUrls[type];

  formData.set('document', type);
  formData.set('_token', form.elements.namedItem('_token').value);
  pendingDocumentForms.add(form);
  form.querySelector('.document-submit-error')?.remove();
  form.style.display = 'none';
  status.textContent = 'Sending your request…';
  progress.style.display = 'block';

  try {
    const response = await fetch(kvDocumentEndpoint, {
      method: 'POST',
      body: formData,
      headers: { Accept: 'application/json' },
    });

    const result = await response.json();
    if (!response.ok || result.status !== 'success') {
      form.style.display = 'block';
      showDocumentError(form, result.message || 'We couldn’t send your request. Please try again.');
      return;
    }

    const heading = success.querySelector('h3');
    if (key === 'unlock') {
      const title = type === 'price' ? 'Price List' : 'Layout Plan';
      heading.textContent = title + ' Ready';
      link.textContent = 'View ' + title;
    }

    link.href = url;
    success.style.display = 'block';
    if (modal.classList.contains('show')) heading.focus({ preventScroll: true });
  } catch {
    form.style.display = 'block';
    showDocumentError(form, 'We couldn’t send your request. Please try again.');
  } finally {
    progress.style.display = 'none';
    pendingDocumentForms.delete(form);
  }
}

function showDocumentError(form, message) {
  const error = document.createElement('p');
  error.className = 'document-submit-error';
  error.setAttribute('role', 'alert');
  error.textContent = message;
  form.prepend(error);
}
