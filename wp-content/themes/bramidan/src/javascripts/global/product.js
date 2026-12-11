// Product page: image gallery and colour picker (views/sections/product-hero.php)

// Gallery: swipeable track, arrows, thumbnails that follow the main image, counter and dots
document.querySelectorAll('.js-product-gallery').forEach((root) => {
  const track = root.querySelector('.js-gallery-track');
  if (!track) return;
  const slides = [...track.children];
  const thumbs = [...root.querySelectorAll('.js-gallery-thumb')];
  const thumbList = root.querySelector('.js-gallery-thumbs');
  const dots = [...root.querySelectorAll('.js-gallery-dot')];
  const counter = root.querySelector('.js-gallery-index');
  let current = 0;

  const mark = (index) => {
    current = index;
    thumbs.forEach((thumb, i) => thumb.toggleAttribute('aria-current', i === index));
    thumbs[index]?.setAttribute('aria-current', 'true');
    dots.forEach((dot, i) => dot.toggleAttribute('data-active', i === index));
    if (counter) counter.textContent = index + 1;
    // Keep the active thumbnail in view when there are more thumbnails than fit
    const thumb = thumbs[index];
    if (thumbList && thumb) {
      const item = thumb.parentElement;
      const top = item.offsetTop;
      const bottom = top + item.offsetHeight;
      if (top < thumbList.scrollTop) thumbList.scrollTo({ top, behavior: 'smooth' });
      else if (bottom > thumbList.scrollTop + thumbList.clientHeight) {
        thumbList.scrollTo({ top: bottom - thumbList.clientHeight, behavior: 'smooth' });
      }
    }
  };

  const go = (index) => {
    const next = (index + slides.length) % slides.length;
    track.scrollTo({ left: slides[next].offsetLeft, behavior: 'smooth' });
    mark(next);
  };

  root.querySelector('.js-gallery-prev')?.addEventListener('click', () => go(current - 1));
  root.querySelector('.js-gallery-next')?.addEventListener('click', () => go(current + 1));
  thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => go(i)));

  // Swipe on touch: update state once the track settles on a slide
  let timer;
  track.addEventListener('scroll', () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
      const index = Math.round(track.scrollLeft / track.clientWidth);
      if (index !== current) mark(index);
    }, 80);
  });
});

// Colour: desktop swatches and the mobile sheet share one selection
const colourButtons = [...document.querySelectorAll('.js-colour')];
if (colourButtons.length) {
  // Gallery images that follow the colour: .../colours/b3-ral-1007-1.webp → swap the RAL number
  const colourImages = [...document.querySelectorAll('.js-colour-image')];
  const imageFor = (img, ral) => img.getAttribute('src').replace(/ral-\d+-(\d)\./, `ral-${ral}-$1.`);

  colourButtons.forEach((button) => {
    // Load a colour's images on hover/focus, so the switch is instant
    const preload = () => colourImages.forEach((img) => (new Image().src = imageFor(img, button.dataset.ral)));
    button.addEventListener('pointerenter', preload, { once: true });
    button.addEventListener('focus', preload, { once: true });

    button.addEventListener('click', () => {
      const { colour, hex, ral } = button.dataset;
      colourButtons.forEach((b) => b.setAttribute('aria-checked', b.dataset.colour === colour ? 'true' : 'false'));
      document.querySelectorAll('.js-colour-name').forEach((el) => (el.textContent = colour));
      document.querySelectorAll('.js-colour-dot').forEach((el) => (el.style.background = hex));
      if (ral) colourImages.forEach((img) => (img.src = imageFor(img, ral)));
    });
  });

  const sheet = document.querySelector('.js-colour-sheet');
  document.querySelector('.js-colour-open')?.addEventListener('click', () => sheet?.showModal());
  sheet?.querySelectorAll('.js-colour-close').forEach((b) => b.addEventListener('click', () => sheet.close()));
  // Close on a tap on the backdrop
  sheet?.addEventListener('click', (e) => {
    if (e.target === sheet) sheet.close();
  });
}

// Tab pager (mobile): open the linked tab and bring the tab row into view
document.querySelectorAll('.js-tab-goto').forEach((link) => {
  link.addEventListener('click', (e) => {
    const tab = document.getElementById(link.dataset.tab);
    if (!tab) return;
    e.preventDefault();
    tab.click();
    const list = tab.closest('[role="tablist"]');
    list?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    // The tab row scrolls sideways on mobile: show the active tab in it
    if (list?.parentElement) list.parentElement.scrollLeft = tab.offsetLeft - 20;
    tab.focus({ preventScroll: true });
  });
});

// Waste type pop-ups: the "Suitable for" chips open a dialog (modal on desktop, sheet on mobile)
document.querySelectorAll('.js-waste-type').forEach((chip) => {
  const dialog = document.getElementById(`waste-${chip.dataset.waste}`);
  if (!dialog) return;
  chip.setAttribute('aria-haspopup', 'dialog');
  chip.addEventListener('click', () => {
    dialog.showModal();
    // "See more" only when the text is cut off
    const text = dialog.querySelector('.js-waste-text');
    const more = dialog.querySelector('.js-waste-more');
    if (text && more && more.getAttribute('aria-expanded') === 'false') {
      more.classList.toggle('hidden', text.scrollHeight <= text.clientHeight);
      more.classList.toggle('inline-flex', text.scrollHeight > text.clientHeight);
    }
  });
});

document.querySelectorAll('.js-waste-dialog').forEach((dialog) => {
  dialog.querySelectorAll('.js-dialog-close').forEach((el) => el.addEventListener('click', () => dialog.close()));
  dialog.addEventListener('click', (e) => {
    if (e.target === dialog) dialog.close();
  });
  const more = dialog.querySelector('.js-waste-more');
  const text = dialog.querySelector('.js-waste-text');
  const label = dialog.querySelector('.js-waste-more-label');
  more?.addEventListener('click', () => {
    const open = more.getAttribute('aria-expanded') !== 'true';
    more.setAttribute('aria-expanded', String(open));
    text.classList.toggle('line-clamp-4', !open);
    label.textContent = open ? label.dataset.less : label.dataset.more;
  });
});
