// Count-up animation for key figures: <span class="js-count-up" data-count-to="150000">150,000</span>
// The final number is in the markup, so it shows without JS. Runs once when the figure scrolls into view.
// Turned off by data-opt-countup="off" on a parent (design panel) or by reduced-motion settings.
// Also runs for the Light Refresh page in the design switch frame (same origin, no scripts of its own).
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!reduceMotion && 'IntersectionObserver' in window) {
  const format = new Intl.NumberFormat('en-US');
  const duration = 1400;

  const run = (el) => {
    const host = el.closest('[data-opt-countup]');
    if (host && host.dataset.optCountup === 'off') return;
    const target = Number(el.dataset.countTo) || 0;
    const start = performance.now();
    const tick = (now) => {
      const t = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - t, 3); // ease-out
      el.textContent = format.format(Math.round(target * eased));
      if (t < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  // The observer has no root, so it measures against the top window: works for figures in the frame too
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        observer.unobserve(entry.target);
        run(entry.target);
      });
    },
    { threshold: 0.6 },
  );
  const watch = (doc) => doc.querySelectorAll('.js-count-up').forEach((el) => observer.observe(el));

  watch(document);

  const frame = document.querySelector('.js-design-original');
  const watchFrame = () => {
    try {
      const doc = frame.contentDocument;
      if (doc && doc.readyState === 'complete' && doc.URL !== 'about:blank' && !doc.documentElement.dataset.bdWatched?.includes('count-up.js')) {
        doc.documentElement.dataset.bdWatched = (doc.documentElement.dataset.bdWatched || '') + ' count-up.js';
        watch(doc);
      }
    } catch (e) {
      // Not readable: the figures just show their final numbers
    }
  };
  if (frame) {
    frame.addEventListener('load', watchFrame);
    watchFrame(); // the frame may have loaded before this script ran
  }
}
