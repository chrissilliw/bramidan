// Design switch: Experimental (this theme) / New Original / Original (static pages in an iframe).
// The choice is remembered in the browser and can be set with ?design=original or ?design=new-original in the URL.
const switcher = document.querySelector('.js-design-switch');

// Never show the switch inside a frame (e.g. if the site itself ends up in the Original frame)
if (switcher && window.self !== window.top) {
  switcher.remove();
  document.querySelector('.bd-design-switch-spacer')?.remove();
  document.querySelector('.js-design-original')?.remove();
} else if (switcher) {
  const STORAGE_KEY = 'bramidan-design-switch';
  const tabs = [...switcher.querySelectorAll('.js-design-switch-tab')];
  const frame = document.querySelector('.js-design-original');
  const body = document.body;

  const select = (design, focus = false) => {
    const chosen = tabs.find((tab) => tab.dataset.design === design) || tabs[0];
    const src = chosen.dataset.src; // tabs with a data-src show that page in the frame
    const original = Boolean(src);
    tabs.forEach((tab) => {
      const active = tab === chosen;
      tab.setAttribute('aria-selected', active ? 'true' : 'false');
      tab.tabIndex = active ? 0 : -1;
      if (active && focus) tab.focus();
    });
    if (frame) {
      if (src && frame.getAttribute('src') !== src) frame.setAttribute('src', src); // load on use
      frame.hidden = !original;
      if (original) frame.setAttribute('aria-labelledby', chosen.id);
    }
    design = chosen.dataset.design;
    body.classList.toggle('bd-showing-original', original);
    body.dataset.bdDesign = design; // the design panel's CSS shows the Light Refresh hero options
    try {
      localStorage.setItem(STORAGE_KEY, design);
    } catch (e) {
      // Storage may be unavailable; the switch still works for this page view.
    }
  };

  tabs.forEach((tab) => tab.addEventListener('click', () => select(tab.dataset.design)));

  // Arrow keys move between the two tabs (WAI-ARIA tabs pattern)
  switcher.addEventListener('keydown', (e) => {
    if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(e.key)) return;
    e.preventDefault();
    const i = tabs.findIndex((t) => t.getAttribute('aria-selected') === 'true');
    const next = e.key === 'Home' ? 0 : e.key === 'End' ? tabs.length - 1 : (i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
    select(tabs[next].dataset.design, true);
  });

  let start = new URLSearchParams(location.search).get('design');
  if (!start) {
    try {
      start = localStorage.getItem(STORAGE_KEY);
    } catch (e) {
      start = null;
    }
  }
  // Unknown or hidden designs (e.g. Experimental while its tab is left out) fall back to the first tab
  select(start || tabs[0].dataset.design);
}
