<div class="success-step kv-document-success" id="success-{{ $key }}">
  <div class="check-circle">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.4" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
  </div>
  <h3 id="{{ $key === 'brochure' ? 'brochureSuccessTitle' : 'unlockSuccessTitle' }}" tabindex="-1">{{ $title }}</h3>
  <p>Your PDF is ready to open in a new tab.</p>
  <div class="success-actions">
    <a class="gold-btn" data-document-link target="_blank" rel="noopener noreferrer">{{ $linkLabel }}</a>
    <button type="button" class="outline-btn" onclick="closeModal('{{ $key }}')">Close</button>
  </div>
</div>
