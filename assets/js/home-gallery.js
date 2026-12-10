(() => {
  const video = document.getElementById('kvGalleryVideo');
  if (!video) return;

  const error = document.getElementById('kvGalleryError');
  let inView = false;

  function updatePlayback() {
    if (!inView || document.hidden) {
      video.pause();
      return;
    }

    if (!video.paused || video.error) return;

    error.hidden = true;
    video.play().catch(failure => {
      if (failure.name !== 'AbortError') error.hidden = false;
    });
  }

  function setInView(visible) {
    if (inView === visible) return;
    inView = visible;
    updatePlayback();
  }

  video.addEventListener('error', () => { error.hidden = false; });
  document.addEventListener('visibilitychange', updatePlayback);

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([entry]) => {
      setInView(entry.isIntersecting);
    }).observe(video);
  } else {
    function checkViewport() {
      const bounds = video.getBoundingClientRect();
      setInView(bounds.bottom > 0 && bounds.top < document.documentElement.clientHeight);
    }

    window.addEventListener('scroll', checkViewport, { passive: true });
    window.addEventListener('resize', checkViewport);
    checkViewport();
  }
})();
