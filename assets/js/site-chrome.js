(() => {
  const header = document.getElementById('kvHeader');
  const marquee = document.getElementById('topMarquee');
  const drawer = document.getElementById('kvDrawer');
  const menuButton = document.getElementById('kvBurger');

  let compactThreshold;

  function syncHeader() {
    header.classList.toggle('kv-header--compact', window.scrollY >= compactThreshold);
  }

  function measureHeader() {
    const expandedHeight = parseFloat(getComputedStyle(header).getPropertyValue('--kv-header-height'));
    compactThreshold = marquee.offsetHeight + expandedHeight;
    syncHeader();
  }

  measureHeader();
  window.addEventListener('scroll', syncHeader, { passive: true });
  window.addEventListener('resize', measureHeader);

  const backToTop = document.querySelector('[data-kv-back-to-top]');
  const main = document.getElementById('main');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  function syncBackToTop() {
    const page = document.documentElement;
    const scrollableHeight = page.scrollHeight - page.clientHeight;
    const visible = scrollableHeight > 0 && window.scrollY >= scrollableHeight * .25;
    backToTop.inert = !visible;
    backToTop.classList.toggle('is-visible', visible);
  }

  syncBackToTop();
  window.addEventListener('scroll', syncBackToTop, { passive: true });
  window.addEventListener('resize', syncBackToTop);
  window.addEventListener('pageshow', syncBackToTop);
  if ('ResizeObserver' in window) new ResizeObserver(syncBackToTop).observe(document.body);

  backToTop.addEventListener('click', () => {
    main.focus({ preventScroll: true });
    window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
  });

  menuButton.addEventListener('click', () => {
    drawer.showModal();
    menuButton.setAttribute('aria-expanded', 'true');
  });

  drawer.addEventListener('close', () => {
    menuButton.setAttribute('aria-expanded', 'false');
  });

  drawer.addEventListener('click', (event) => {
    if (event.target.closest('a, [data-kv-close], [data-kv-open]')) drawer.close();
  });

  window.matchMedia('(max-width: 1024px)').addEventListener('change', (event) => {
    if (!event.matches && drawer.open) drawer.close();
  });

  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-kv-open]');
    if (trigger) window.openModal(trigger.dataset.kvOpen);
  });
})();
