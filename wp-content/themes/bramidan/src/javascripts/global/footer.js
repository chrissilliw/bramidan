// Site footer: sitemap groups fold out on mobile, and stay open from 768px (matches footer.css)
const groups = [...document.querySelectorAll('.js-footer-group')];

if (groups.length) {
  const desktop = window.matchMedia('(min-width: 48rem)');
  const sync = () => groups.forEach((group) => (group.open = desktop.matches));

  sync();
  desktop.addEventListener('change', sync);

  // On desktop the headings are plain labels: keep the groups open
  groups.forEach((group) => {
    group.querySelector('summary').addEventListener('click', (e) => {
      if (desktop.matches) e.preventDefault();
    });
  });
}
