(() => {
  const content = document.querySelector('[data-journal-content]');
  const headings = [...content.querySelectorAll('h2')]
    .filter(heading => heading.textContent.trim());

  headings.forEach((heading, index) => {
    if (heading.id) return;

    let id = `article-section-${index + 1}`;
    while (document.getElementById(id)) id += '-heading';
    heading.id = id;
  });

  const linksByHeading = new Map(headings.map(heading => [heading, []]));
  if (headings.length) {
    document.querySelectorAll('[data-journal-toc]').forEach(toc => {
      const list = toc.querySelector('ol');
      headings.forEach((heading, index) => {
        const item = document.createElement('li');
        const link = document.createElement('a');
        link.href = `#${encodeURIComponent(heading.id)}`;
        const number = document.createElement('span');
        number.textContent = String(index + 1).padStart(2, '0');
        number.setAttribute('aria-hidden', 'true');
        link.append(number, heading.textContent.trim());
        linksByHeading.get(heading).push(link);
        item.append(link);
        list.append(item);
      });
      toc.hidden = false;
    });
  }

  headings.forEach(heading => {
    if (!/^(?:FAQs?(?: section)?|Frequently Asked Questions):?$/i.test(heading.textContent.trim())) return;

    const questions = [];
    let current;
    for (let node = heading.nextSibling; node; node = node.nextSibling) {
      if (node.nodeName === 'H2') break;
      const question = node.nodeName === 'H3'
        || (node.nodeName === 'P' && node.childElementCount === 1 && node.firstElementChild.matches('strong, b')
          && node.textContent.trim() === node.firstElementChild.textContent.trim());
      if (question && node.textContent.trim().endsWith('?')) {
        current = { question: node, answer: [] };
        questions.push(current);
      } else if (current) {
        current.answer.push(node);
      }
    }

    if (!questions.length || questions.some(item => !item.answer.some(node => node.nodeType === 1 || node.textContent.trim()))) return;

    const list = document.createElement('div');
    list.className = 'kv-journal-faq';
    questions[0].question.before(list);
    questions.forEach(({ question, answer }) => {
      const details = document.createElement('details');
      details.name = `journal-faq-${heading.id}`;
      const summary = document.createElement('summary');
      summary.textContent = question.textContent.trim();
      const answerBody = document.createElement('div');
      answerBody.append(...answer);
      details.append(summary, answerBody);
      list.append(details);
      question.remove();
    });
  });

  content.querySelectorAll('table').forEach(table => {
    const container = document.createElement('div');
    container.className = 'kv-journal-table';
    container.setAttribute('role', 'region');
    container.setAttribute('aria-label', table.caption?.textContent.trim() || 'Article table');
    container.tabIndex = 0;
    table.before(container);
    container.append(table);
  });

  const progress = document.querySelector('[data-journal-progress]');
  let activeHeading;
  let framePending = false;

  function updateReadingPosition() {
    framePending = false;
    const scrollable = document.documentElement.scrollHeight - window.innerHeight;
    const fraction = scrollable > 0 ? Math.min(1, Math.max(0, window.scrollY / scrollable)) : 0;

    let current;
    for (const heading of headings) {
      if (heading.getBoundingClientRect().top > 96) break;
      current = heading;
    }

    progress.style.transform = `scaleX(${fraction})`;
    if (current === activeHeading) return;

    linksByHeading.get(activeHeading)?.forEach(link => link.removeAttribute('aria-current'));
    linksByHeading.get(current)?.forEach(link => link.setAttribute('aria-current', 'location'));
    activeHeading = current;
  }

  function scheduleReadingUpdate() {
    if (framePending) return;
    framePending = true;
    requestAnimationFrame(updateReadingPosition);
  }

  window.addEventListener('scroll', scheduleReadingUpdate, { passive: true });
  window.addEventListener('resize', scheduleReadingUpdate);
  updateReadingPosition();

  const copy = document.querySelector('[data-journal-copy]');
  const status = document.querySelector('[data-journal-copy-status]');
  copy.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(copy.dataset.journalCopy);
      status.textContent = 'Link copied.';
    } catch {
      status.textContent = 'Copy the link from your browser’s address bar.';
    }
  });
})();
