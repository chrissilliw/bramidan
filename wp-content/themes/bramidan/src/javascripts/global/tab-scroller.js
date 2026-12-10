// Scrollable tab row with arrow buttons (product page tabs on mobile).
// Markup: .js-tab-scroller > .js-tab-scroll (overflow-x: auto), .js-tab-prev / .js-tab-next buttons and
// .js-tab-fade-prev / .js-tab-fade-next fades. An arrow shows only when there is more to scroll to that side.
// The arrows are mouse/touch helpers (tabindex -1): keyboard users move between tabs with the arrow keys.
document.querySelectorAll('.js-tab-scroller').forEach((root) => {
  const scroller = root.querySelector('.js-tab-scroll');
  const prev = root.querySelector('.js-tab-prev');
  const next = root.querySelector('.js-tab-next');
  if (!scroller || !prev || !next) {
    return;
  }
  const fadePrev = root.querySelector('.js-tab-fade-prev');
  const fadeNext = root.querySelector('.js-tab-fade-next');

  const update = () => {
    const max = scroller.scrollWidth - scroller.clientWidth;
    const atStart = scroller.scrollLeft <= 2;
    const atEnd = scroller.scrollLeft >= max - 2;
    prev.hidden = atStart;
    next.hidden = max <= 2 || atEnd;
    if (fadePrev) fadePrev.hidden = prev.hidden;
    if (fadeNext) fadeNext.hidden = next.hidden;
  };

  const step = (dir) => scroller.scrollBy({ left: dir * scroller.clientWidth * 0.7, behavior: 'smooth' });
  prev.addEventListener('click', () => step(-1));
  next.addEventListener('click', () => step(1));

  // Keep the selected tab in view (also when it is chosen with the keyboard)
  root.querySelectorAll('[role="tab"]').forEach((tab) => {
    tab.addEventListener('click', () => tab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' }));
    tab.addEventListener('focus', () => tab.scrollIntoView({ block: 'nearest', inline: 'nearest' }));
  });

  scroller.addEventListener('scroll', update, { passive: true });
  window.addEventListener('resize', update);
  update();
});
