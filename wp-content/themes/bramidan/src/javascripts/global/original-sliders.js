// Light Refresh sliders: the static page in the design switch frame (.js-design-original) has native
// horizontal scroll sliders (.swipe-wrapper > .sp-repeater) with arrow and dot elements but no scripts of its
// own (the frame is same-origin, scripts off). This wires them from here: an arrow moves one card, there is
// one dot per arrow stop (a dot jumps there), and both follow the scroll position (also when swiped by hand).
const frame = document.querySelector('.js-design-original');

const setUp = (doc) => {
  const win = doc.defaultView;
  const smooth = win.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';

  doc.querySelectorAll('.swipe-wrapper').forEach((wrapper) => {
    const track = wrapper.querySelector('.sp-repeater');
    const prev = wrapper.querySelector('.sp-swipe-left-arrow');
    const next = wrapper.querySelector('.sp-swipe-right-arrow');
    if (!track) return;

    // One card plus the gap between cards
    const step = () => {
      const card = track.children[0];
      const gap = parseFloat(win.getComputedStyle(track).columnGap) || 0;
      return card ? card.getBoundingClientRect().width + gap : track.clientWidth;
    };
    const max = () => track.scrollWidth - track.clientWidth;

    [
      [prev, -1, 'Previous'],
      [next, 1, 'Next'],
    ].forEach(([arrow, dir, label]) => {
      if (!arrow) return;
      arrow.setAttribute('role', 'button');
      arrow.setAttribute('tabindex', '0');
      arrow.setAttribute('aria-label', label);
      const go = () => track.scrollBy({ left: dir * step(), behavior: smooth });
      arrow.addEventListener('click', go);
      arrow.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          go();
        }
      });
    });

    // One dot per position the arrows stop at: cards not in view + 1. Rebuilt when the width changes.
    const dotBox = wrapper.querySelector('.sp-swipe-dots');
    let dots = [];
    const positions = () => Math.max(1, Math.round(max() / step()) + 1);
    const buildDots = () => {
      if (!dotBox) return;
      const count = positions();
      if (count === dots.length) return;
      const template = dotBox.querySelector('.sp-swipe-dot');
      dotBox.replaceChildren();
      dots = Array.from({ length: count }, (_, i) => {
        const dot = template ? template.cloneNode(false) : doc.createElement('span');
        dot.className = 'sp-swipe-dot';
        dot.addEventListener('click', () => track.scrollTo({ left: Math.min(max(), i * step()), behavior: smooth }));
        dotBox.append(dot);
        return dot;
      });
      // A single dot says nothing: hide the row when everything fits
      dotBox.style.visibility = count > 1 ? '' : 'hidden';
    };

    const update = () => {
      const left = track.scrollLeft;
      const end = max();
      prev?.classList.toggle('is-disabled', left <= 2);
      next?.classList.toggle('is-disabled', left >= end - 2);
      const current = left >= end - 2 ? dots.length - 1 : Math.round(left / step());
      dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
    };
    track.addEventListener('scroll', update, { passive: true });
    win.addEventListener('resize', () => {
      buildDots();
      update();
    });
    buildDots();
    update();
  });
};

if (frame) {
  const watchFrame = () => {
    try {
      const doc = frame.contentDocument;
      if (!doc || doc.readyState !== 'complete' || doc.URL === 'about:blank') return;
      if (doc.documentElement.dataset.bdSliders) return;
      doc.documentElement.dataset.bdSliders = 'on';
      setUp(doc);
    } catch (e) {
      // Not readable: the sliders can still be swiped
    }
  };
  frame.addEventListener('load', watchFrame);
  watchFrame(); // the frame may have loaded before this script ran
}
