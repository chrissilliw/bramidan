// Focus carousel: centred active slide, faded neighbours, endless loop, autoplay with pause/play.
// Markup: .js-focus-carousel > .js-focus-viewport > ul > li.js-focus-slide, plus .js-focus-prev/.js-focus-next/.js-focus-toggle.
// Cards in focus get .is-focus (the centre one also .is-selected); styles in custom-components.css (.bd-focus-*).
// Autoplay is off for reduced-motion users and when a parent has data-opt-autoplay="off" (design panel).
import EmblaCarousel from 'embla-carousel';

const DELAY = 5000;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.querySelectorAll('.js-focus-carousel').forEach((root) => {
  const viewport = root.querySelector('.js-focus-viewport');
  if (!viewport) return;

  const embla = EmblaCarousel(viewport, { loop: true, align: 'center', duration: 30 });
  const slides = embla.slideNodes();
  const prev = root.querySelector('.js-focus-prev');
  const next = root.querySelector('.js-focus-next');
  const toggle = root.querySelector('.js-focus-toggle');
  const host = root.closest('[data-opt-autoplay]');

  // How many cards are in focus: 1 or 3 (data-opt-focus on the section, set by the design panel)
  const focusHost = root.closest('[data-opt-focus]');
  const half = () => (focusHost && focusHost.dataset.optFocus === '3' ? 1 : 0);
  const SCALE = 0.88; // must match --bd-scale in custom-components.css

  // Mark the cards in focus, give every card its distance from the centre, and pull the faded
  // (scaled-down) cards towards the centre so the gap between all cards stays the same.
  const markSelected = () => {
    const current = embla.selectedScrollSnap();
    const n = slides.length;
    const h = half();
    slides.forEach((slide, i) => {
      let d = i - current;
      if (d > n / 2) d -= n; // shortest way round the loop
      if (d < -n / 2) d += n;
      const dist = Math.abs(d);
      const inFocus = dist <= h;
      if (inFocus && !slide.classList.contains('is-focus')) {
        // Restart the enter animation for cards that just came into focus
        slide.classList.remove('is-entering');
        void slide.offsetWidth;
        slide.classList.add('is-entering');
      }
      slide.classList.toggle('is-focus', inFocus);
      slide.classList.toggle('is-selected', d === 0);
      slide.dataset.dist = String(dist);
      const card = slide.querySelector('.bd-focus-card');
      if (card) {
        const w = card.offsetWidth;
        const shift = inFocus ? 0 : (dist - h - 0.5) * (1 - SCALE) * w * (d < 0 ? 1 : -1);
        card.style.setProperty('--bd-shift', `${shift}px`);
      }
      slide.setAttribute('aria-hidden', inFocus ? 'false' : 'true');
      slide.querySelectorAll('a, button').forEach((el) => (el.tabIndex = inFocus ? 0 : -1));
    });
  };
  markSelected();
  embla.on('select', markSelected);
  embla.on('reInit', markSelected);
  embla.on('resize', markSelected);
  slides.forEach((slide) => slide.addEventListener('animationend', () => slide.classList.remove('is-entering')));
  if (focusHost) {
    new MutationObserver(markSelected).observe(focusHost, { attributes: true, attributeFilter: ['data-opt-focus'] });
  }

  // Clicking a faded card brings it to the centre
  slides.forEach((slide, i) => {
    slide.addEventListener('click', (e) => {
      if (!slide.classList.contains('is-focus')) {
        e.preventDefault();
        embla.scrollTo(i);
      }
    });
  });

  // Autoplay
  let timer = null;
  let paused = reduceMotion; // the user's own choice (pause button) or reduced motion
  let hovering = false;
  const allowed = () => !host || host.dataset.optAutoplay !== 'off';

  const stop = () => {
    clearInterval(timer);
    timer = null;
  };
  const start = () => {
    stop();
    if (paused || hovering || !allowed()) return;
    timer = setInterval(() => embla.scrollNext(), DELAY);
  };
  const renderToggle = () => {
    if (!toggle) return;
    toggle.setAttribute('aria-label', paused ? toggle.dataset.labelPlay : toggle.dataset.labelPause);
    toggle.querySelector('.js-focus-icon-pause')?.classList.toggle('hidden', paused);
    toggle.querySelector('.js-focus-icon-play')?.classList.toggle('hidden', !paused);
  };

  toggle?.addEventListener('click', () => {
    paused = !paused;
    renderToggle();
    start();
  });
  prev?.addEventListener('click', () => {
    embla.scrollPrev();
    start(); // restart the timer so the next slide doesn't jump in right after a click
  });
  next?.addEventListener('click', () => {
    embla.scrollNext();
    start();
  });
  embla.on('pointerDown', stop);
  embla.on('pointerUp', start);

  // Pause while the pointer or keyboard focus is inside the carousel
  root.addEventListener('mouseenter', () => { hovering = true; stop(); });
  root.addEventListener('mouseleave', () => { hovering = false; start(); });
  root.addEventListener('focusin', () => { hovering = true; stop(); });
  root.addEventListener('focusout', (e) => {
    if (!root.contains(e.relatedTarget)) { hovering = false; start(); }
  });

  // React when the design panel switches autoplay on/off
  if (host) {
    new MutationObserver(start).observe(host, { attributes: true, attributeFilter: ['data-opt-autoplay'] });
  }

  renderToggle();
  start();
});
