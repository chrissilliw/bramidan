// Mobile menu (views/components/menu/mobile-menu.php): full-screen panel with a second level per main item.
// Opens from the burger (.js-mobile-menu-toggle), closes with the close button or Escape.
// A main item (.js-mm-open) shows its list (.js-mm-view[data-view]); the back button returns to the main list.
class MobileMenu {
  constructor() {
    this.pageBody = document.querySelector('.js-page-body');
    this.toggle = document.querySelector('.js-mobile-menu-toggle');
    this.menu = document.querySelector('.js-mobile-menu');
    if (!this.pageBody || !this.toggle || !this.menu) {
      return;
    }
    this.views = [...this.menu.querySelectorAll('.js-mm-view')];

    this.toggle.addEventListener('click', (e) => {
      e.preventDefault();
      this.isOpen() ? this.close() : this.open();
    });
    this.menu.querySelector('.js-mobile-menu-close')?.addEventListener('click', () => this.close());
    this.menu.querySelectorAll('.js-mm-open').forEach((btn) => btn.addEventListener('click', () => this.show(btn.dataset.target, btn)));
    this.menu.querySelectorAll('.js-mm-back').forEach((btn) => btn.addEventListener('click', () => this.back()));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && this.isOpen()) {
        this.close();
      }
    });
    // Leaving the mobile layout (rotating a tablet, resizing) closes the menu
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (mq) => mq.matches && this.close());
  }

  isOpen() {
    return !this.menu.hidden;
  }

  open() {
    this.show('root');
    this.menu.hidden = false;
    this.pageBody.classList.add('mobile-menu-active');
    this.toggle.setAttribute('aria-expanded', 'true');
    this.menu.querySelector('.js-mobile-menu-close')?.focus();
  }

  close() {
    if (!this.isOpen()) {
      return;
    }
    this.menu.hidden = true;
    this.pageBody.classList.remove('mobile-menu-active');
    this.toggle.setAttribute('aria-expanded', 'false');
    this.toggle.focus();
  }

  show(name, opener) {
    this.views.forEach((view) => (view.hidden = view.dataset.view !== name));
    // Accordions (design panel option) start closed in every list
    this.menu.querySelectorAll('.bdmm-acc[open]').forEach((acc) => acc.removeAttribute('open'));
    this.menu.querySelector('.bdmm-content')?.scrollTo(0, 0);
    this.menu.querySelectorAll('.js-mm-open').forEach((btn) => btn.setAttribute('aria-expanded', btn.dataset.target === name ? 'true' : 'false'));
    if (opener) {
      this.lastOpener = opener;
      this.menu.querySelector(`.js-mm-view[data-view="${name}"] .bdmm-back__title`)?.focus();
    }
  }

  back() {
    this.show('root');
    this.lastOpener?.focus();
  }
}

new MobileMenu();
