// Count-up animation for key figures: <span class="js-count-up" data-count-to="150000">150,000</span>
// The final number is in the markup, so it shows without JS. Runs once when the figure scrolls into view.
// Turned off by data-opt-countup="off" on a parent (design panel) or by reduced-motion settings.
const figures = document.querySelectorAll('.js-count-up');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (figures.length && !reduceMotion && 'IntersectionObserver' in window) {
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
  figures.forEach((el) => observer.observe(el));
}
