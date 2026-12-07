(() => {
  const santa = document.querySelector('.christmas-enquiry-santa');
  if (!santa) return;

  const greeting = santa.querySelector('.christmas-enquiry-santa__greeting');
  let timer;

  function schedule() {
    window.clearTimeout(timer);
    if (!document.hidden) timer = window.setTimeout(visit, 1100);
  }

  function visit() {
    if (document.hidden) return;

    if (document.querySelector('.modal-overlay.show, #kvDrawer[open]')) {
      schedule();
      return;
    }

    document.removeEventListener('visibilitychange', schedule);
    santa.hidden = false;
    requestAnimationFrame(() => {
      greeting.textContent = 'Merry Christmas and Happy New Year!';
    });
    window.setTimeout(() => {
      santa.hidden = true;
      greeting.textContent = '';
    }, 5800);
  }

  Promise.all([...santa.querySelectorAll('img')].map(image => image.decode())).then(() => {
    document.addEventListener('visibilitychange', schedule);
    schedule();
  }, () => {});
})();
