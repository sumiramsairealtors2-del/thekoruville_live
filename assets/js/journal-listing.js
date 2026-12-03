(() => {
  const form = document.getElementById('journal-search-form');
  const input = document.getElementById('journal-search');
  const results = document.getElementById('journal-results');
  const status = document.getElementById('journal-results-status');
  let timer;
  let pending;

  function scheduleUpdate(page = '1', delay = 0, isPagination = false) {
    clearTimeout(timer);
    pending?.abort();
    status.classList.add('kv-visually-hidden');
    status.textContent = isPagination ? 'Loading articles…' : 'Searching…';
    results.setAttribute('aria-busy', 'true');
    timer = setTimeout(() => updateResults(page, isPagination), delay);
  }

  async function updateResults(page, isPagination) {
    const request = new AbortController();
    pending = request;
    const body = new FormData(form);
    body.set('page', page);

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        body,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: request.signal,
      });
      if (!response.ok) throw new Error('Could not load blog results');

      const fragment = document.createElement('template');
      fragment.innerHTML = await response.text();
      if (request.signal.aborted) return;

      const grid = fragment.content.querySelector('[data-journal-count]');
      if (!grid) throw new Error('Missing blog results');

      const previousFocus = isPagination && results.contains(document.activeElement);
      results.replaceChildren(fragment.content);

      const count = Number(grid.dataset.journalCount);
      const message = `${count} ${count === 1 ? 'article' : 'articles'} found.`;
      status.textContent = isPagination ? `Page ${grid.dataset.journalPage}. ${message}` : message;

      if (previousFocus) {
        const currentPage = results.querySelector('[aria-current="page"]') ?? grid;
        currentPage.tabIndex = -1;
        currentPage.focus({ preventScroll: true });
      }
    } catch {
      if (request.signal.aborted) return;
      status.classList.remove('kv-visually-hidden');
      status.textContent = 'Blog results could not be updated. Try again.';
    } finally {
      if (!request.signal.aborted) {
        pending = null;
        results.removeAttribute('aria-busy');
      }
    }
  }

  input.addEventListener('input', event => {
    if (!event.isComposing) scheduleUpdate('1', 250);
  });
  input.addEventListener('compositionend', () => scheduleUpdate('1', 250));

  form.addEventListener('submit', event => {
    event.preventDefault();
    const page = event.submitter?.name === 'page' ? event.submitter.value : null;
    scheduleUpdate(page ?? '1', 0, page !== null);
  });
})();
