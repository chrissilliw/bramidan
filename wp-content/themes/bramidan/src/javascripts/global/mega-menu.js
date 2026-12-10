// Mega menu (views/components/menu/mega-menu.php). Without JS the menu opens on hover and keyboard
// focus (CSS). This adds: click/tap to open and close, one panel open at a time, Escape to close,
// click outside to close, and aria-expanded on the buttons.
const menu = document.querySelector('.js-mega-menu');

if (menu) {
  menu.classList.add('bdm--js');
  const items = [...menu.querySelectorAll('.bdm-item')];

  const close = (item, { suppress = false } = {}) => {
    item.classList.remove('is-open');
    item.querySelector('.js-mega-trigger')?.setAttribute('aria-expanded', 'false');
    // Keep a hovered panel closed after Escape until the pointer leaves the item
    if (suppress) item.classList.add('is-suppressed');
  };
  const open = (item) => {
    items.forEach((other) => other !== item && close(other));
    item.classList.remove('is-suppressed');
    item.classList.add('is-open');
    item.querySelector('.js-mega-trigger')?.setAttribute('aria-expanded', 'true');
  };

  items.forEach((item) => {
    const trigger = item.querySelector('.js-mega-trigger');
    trigger?.addEventListener('click', () => (item.classList.contains('is-open') ? close(item) : open(item)));
    item.addEventListener('mouseenter', () => {
      // Hovering another item hands over from a clicked-open panel
      items.forEach((other) => other !== item && other.classList.contains('is-open') && close(other));
      trigger?.setAttribute('aria-expanded', 'true');
    });
    item.addEventListener('mouseleave', () => {
      item.classList.remove('is-suppressed');
      if (!item.classList.contains('is-open')) trigger?.setAttribute('aria-expanded', 'false');
    });
    // Close when keyboard focus leaves the item
    item.addEventListener('focusout', (e) => {
      if (!item.contains(e.relatedTarget)) close(item);
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const current = items.find((item) => item.classList.contains('is-open') || item.matches(':hover'));
    if (!current) return;
    close(current, { suppress: true });
    current.querySelector('.js-mega-trigger')?.focus();
  });

  document.addEventListener('click', (e) => {
    if (!menu.contains(e.target)) items.forEach((item) => close(item));
  });
}
