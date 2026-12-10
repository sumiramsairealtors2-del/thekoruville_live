(() => {
  const hero = document.querySelector('#home.kv-hero');
  if (!hero) return;

  const slides = [...hero.querySelectorAll('.kv-hero__slide')];
  const controls = hero.querySelector('.kv-hero__dots');
  const dots = [...controls.querySelectorAll('[aria-current]')];
  const rotation = controls.querySelector('[data-hero-rotation]');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let requestedIndex = 0;
  let timer;
  let paused = false;
  let visible = hero.getBoundingClientRect().bottom > 0;

  async function selectSlide(next) {
    const index = (next + slides.length) % slides.length;
    requestedIndex = index;

    try {
      await slides[index].querySelector('img').decode();
    } catch {
      return;
    }

    if (requestedIndex !== index) return;

    slides.forEach((slide, i) => {
      slide.classList.toggle('is-active', i === index);
      slide.setAttribute('aria-hidden', String(i !== index));
      dots[i].setAttribute('aria-current', String(i === index));
    });
  }

  function updateRotation() {
    clearInterval(timer);
    if (motion.matches || paused || !visible || document.hidden ||
        hero.querySelector(':focus-visible')) return;

    timer = setInterval(() => selectSlide(requestedIndex + 1), 14000);
  }

  function navigate(next) {
    selectSlide(next);
    updateRotation();
  }

  controls.querySelector('.kv-hero__arrow--prev').addEventListener('click', () => navigate(requestedIndex - 1));
  controls.querySelector('.kv-hero__arrow--next').addEventListener('click', () => navigate(requestedIndex + 1));
  dots.forEach((dot, i) => dot.addEventListener('click', () => navigate(i)));

  rotation.addEventListener('click', () => {
    paused = !paused;
    hero.classList.toggle('is-paused', paused);
    rotation.setAttribute('aria-label', paused ? 'Resume slideshow' : 'Pause slideshow');
    rotation.querySelector('span').textContent = paused ? '▶' : 'Ⅱ';
    updateRotation();
  });

  hero.addEventListener('focusin', updateRotation);
  hero.addEventListener('focusout', () => requestAnimationFrame(updateRotation));
  document.addEventListener('visibilitychange', updateRotation);

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      visible = entry.isIntersecting;
      hero.classList.toggle('is-offscreen', !visible);
      updateRotation();
    }).observe(hero);
  }

  function updateMotionPreference() {
    rotation.hidden = motion.matches;
    updateRotation();
  }

  controls.hidden = false;
  motion.addEventListener('change', updateMotionPreference);
  updateMotionPreference();
})();
