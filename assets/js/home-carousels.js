(() => {
  const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');

  function initCarousel(track, cards, previous, next, onSelect) {
    var count = cards.length;
    var copies = count;
    var before = document.createDocumentFragment();
    var after = document.createDocumentFragment();

    function clone(card) {
      var copy = card.cloneNode(true);
      copy.setAttribute('aria-hidden', 'true');
      [copy].concat([...copy.querySelectorAll('a, button, [tabindex]')]).forEach(function (element) {
        element.tabIndex = -1;
      });
      return copy;
    }

    cards.forEach(function (card, index) {
      card.dataset.carouselIndex = index;
      after.appendChild(clone(card));
      before.appendChild(clone(card));
    });
    track.prepend(before);
    track.append(after);

    var items = Array.from(track.children);
    var centres = [];
    var active = 0;
    var requested = null;
    var frame = 0;
    var settleTimer;
    var trackWidth;

    function scrollToItem(index, animate) {
      track.scrollTo({
        left: centres[index] - track.clientWidth / 2,
        behavior: animate && !motionPreference.matches ? 'smooth' : 'instant',
      });
    }

    function nearestItem() {
      var position = track.scrollLeft + track.clientWidth / 2;
      return centres.reduce(function (nearest, centre, index) {
        return Math.abs(centre - position) < Math.abs(centres[nearest] - position) ? index : nearest;
      }, 0);
    }

    function updateScale(scrollLeft = track.scrollLeft) {
      cancelAnimationFrame(frame);
      frame = 0;
      var position = scrollLeft + track.clientWidth / 2;
      var range = (centres[1] - centres[0]) * 1.6;
      var cycle = centres[copies + count] - centres[copies];
      items.forEach(function (item, index) {
        var distance = centres[index] - position;
        if (cycle) distance -= Math.round(distance / cycle) * cycle;
        var weight = range ? Math.max(0, 1 - Math.abs(distance) / range) : 1;
        var scale = motionPreference.matches ? 1 : 0.82 + 0.18 * weight * weight * (3 - 2 * weight);
        item.style.setProperty('--kv-carousel-scale', scale.toFixed(3));
      });
    }

    function rebase(from, to) {
      var left = track.scrollLeft + centres[to] - centres[from];
      track.scrollTo({ left: left, behavior: 'instant' });
      // The compositor can commit the scroll after this task. Paint scales for the destination now.
      updateScale(left);
    }

    function select(index) {
      var realIndex = (index - copies + count) % count;
      if (realIndex === active) return;
      active = realIndex;
      onSelect?.(active);
    }

    function settle() {
      var index = nearestItem();
      var realIndex = (index - copies + count) % count;
      var target = centres[index] - track.clientWidth / 2;
      requested = null;
      // Finish centering the visible copy before exchanging it for the identical real card.
      if (target < 0 || target > track.scrollWidth - track.clientWidth) {
        scrollToItem(copies + realIndex, false);
        return;
      }
      if (Math.abs(track.scrollLeft - target) > 1) {
        scrollToItem(index, true);
        return;
      }
      if (index !== copies + realIndex) {
        rebase(index, copies + realIndex);
      }
      select(index);
    }

    function onScroll() {
      if (!frame) frame = requestAnimationFrame(function () {
        updateScale();
        if (onSelect) {
          var index = nearestItem();
          var position = track.scrollLeft + track.clientWidth / 2;
          if (Math.abs(centres[index] - position) <= 1) select(index);
        }
      });
      clearTimeout(settleTimer);
      settleTimer = setTimeout(settle, 140);
    }

    function move(direction) {
      var from = requested === null ? nearestItem() : requested;
      var target = from + direction;
      if (target < 0 || target >= items.length) {
        var real = copies + (from - copies + count) % count;
        rebase(from, real);
        from = real;
        target = from + direction;
      }
      requested = target;
      scrollToItem(target, true);
    }

    function measure() {
      clearTimeout(settleTimer);
      requested = null;
      centres = items.map(function (item) { return item.offsetLeft + item.offsetWidth / 2; });
      trackWidth = track.clientWidth;
      scrollToItem(copies + active, false);
      updateScale(centres[copies + active] - trackWidth / 2);
    }

    previous.addEventListener('click', function () { move(-1); });
    next.addEventListener('click', function () { move(1); });
    track.addEventListener('scroll', onScroll, { passive: true });
    track.addEventListener('pointerdown', function () { requested = null; }, { passive: true });
    window.addEventListener('resize', measure, { passive: true });
    if ('ResizeObserver' in window) {
      new ResizeObserver(function () {
        if (track.clientWidth !== trackWidth) measure();
      }).observe(track);
    }
    motionPreference.addEventListener('change', measure);
    measure();
    onSelect?.(0);
  }

  function initBlog() {
    const section = document.querySelector('[data-blog-slider]');
    const track = section?.querySelector('[data-track]');
    if (!track) return;

    const cards = [...track.querySelectorAll('[data-slide]')];
    if (cards.length < 2) return;

    const layers = [...section.querySelectorAll('[data-blog-bg-img]')];
    const title = section.querySelector('[data-blog-title]');
    const copy = section.querySelector('[data-blog-copy]');
    const link = section.querySelector('[data-blog-cta]');
    const previous = section.querySelector('[data-prev]');
    const next = section.querySelector('[data-next]');
    const indicators = section.querySelector('[data-dots]');

    const dots = cards.map(() => {
      const dot = document.createElement('span');
      indicators.append(dot);
      return dot;
    });

    previous.hidden = false;
    next.hidden = false;
    initCarousel(track, cards, previous, next, index => {
      const card = cards[index];
      title.textContent = card.dataset.title;
      copy.textContent = card.dataset.copy;
      link.href = card.href;
      layers.forEach((image, i) => image.classList.toggle('is-active', i === index));
      dots.forEach((dot, i) => dot.classList.toggle('is-active', i === index));
      track.querySelectorAll('[data-slide]').forEach(item => {
        item.classList.toggle('is-active', Number(item.dataset.carouselIndex) === index);
      });
    });
  }

  function initReviews() {
    const reviews = document.getElementById('reviews');
    if (!reviews) return;

    const track = reviews.querySelector('.kv-reviews__track');
    const cards = [...track.children];
    if (cards.length < 2) return;

    const controls = reviews.querySelector('.kv-reviews__arrows');
    controls.hidden = false;
    initCarousel(track, cards, controls.querySelector('[data-prev]'), controls.querySelector('[data-next]'));
  }

  function initPlotCards() {
    const track = document.querySelector('#stand-out .kv-cards');
    const featured = track?.querySelector('.kv-plot--featured');
    if (!featured) return;

    const mobile = window.matchMedia('(max-width: 720px)');

    function showFeatured() {
      if (!mobile.matches) return;

      const trackBounds = track.getBoundingClientRect();
      const cardBounds = featured.getBoundingClientRect();
      const centerOffset = cardBounds.left + cardBounds.width / 2 - trackBounds.left - trackBounds.width / 2;
      track.scrollTo({ left: track.scrollLeft + centerOffset, behavior: 'instant' });
    }

    showFeatured();
    mobile.addEventListener('change', showFeatured);
  }

  initPlotCards();
  initBlog();
  initReviews();
})();
