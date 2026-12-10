// Design panel: applies the options each section registered (app/Utilities/design-panel.php).
// Choices are stored in localStorage, so they stay when the page reloads.
const panel = document.querySelector('.js-design-panel');
const toggle = document.querySelector('.js-design-panel-toggle');
const configEl = panel && panel.querySelector('.js-design-panel-config');

if (panel && toggle && configEl) {
  const STORAGE_KEY = 'bramidan-design-panel-v2';
  const config = JSON.parse(configEl.textContent || '{}');

  const defaults = {};
  Object.entries(config).forEach(([section, options]) => {
    Object.entries(options).forEach(([key, opt]) => (defaults[`${section}__${key}`] = opt.default));
  });

  const load = () => {
    try {
      return { ...defaults, ...JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}') };
    } catch (e) {
      return { ...defaults };
    }
  };
  const save = (state) => {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
    } catch (e) {
      // Storage may be unavailable (private mode); the panel still works for this page view.
    }
  };

  const targetsFor = (sectionEl, selector) =>
    selector ? [...sectionEl.querySelectorAll(selector)] : [sectionEl];

  const applyOption = (sectionEl, key, opt, value) => {
    const targets = targetsFor(sectionEl, opt.target);
    if (opt.mode === 'show') {
      targets.forEach((el) => (el.hidden = !opt.show.includes(value)));
    } else if (opt.mode === 'variant') {
      // Show the one target whose data-variant matches, hide the others
      // A saved value that no longer exists (renamed choice) falls back to the default
      const known = targets.some((el) => el.dataset.variant === value);
      const shown = known ? value : opt.default;
      targets.forEach((el) => (el.hidden = el.dataset.variant !== shown));
      sectionEl.setAttribute(`data-opt-${key}`, shown);
    } else if (opt.mode === 'class') {
      const all = Object.values(opt.classes).join(' ').split(/\s+/).filter(Boolean);
      const chosen = (opt.classes[value] || '').split(/\s+/).filter(Boolean);
      targets.forEach((el) => {
        el.classList.remove(...all);
        el.classList.add(...chosen);
      });
    } else {
      targets.forEach((el) => el.setAttribute(`data-opt-${key}`, value));
    }
  };

  // The Light Refresh page (design switch frame: same origin, no scripts of its own) has copies of some
  // sections with the same data-bd-section, so the same choices apply there too.
  const frame = document.querySelector('.js-design-original');
  const documents = () => {
    const docs = [document];
    try {
      if (frame && frame.contentDocument) docs.push(frame.contentDocument);
    } catch (e) {
      // Not readable: only this page
    }
    return docs;
  };

  const apply = (state) => {
    Object.entries(config).forEach(([section, options]) => {
      documents().flatMap((doc) => [...doc.querySelectorAll(`[data-bd-section="${section}"]`)]).forEach((sectionEl) => {
        Object.entries(options).forEach(([key, opt]) => applyOption(sectionEl, key, opt, state[`${section}__${key}`]));
      });
      Object.entries(options).forEach(([key, opt]) => {
        const fieldset = panel.querySelector(`[data-panel-option="${section}__${key}"]`);
        if (fieldset && opt.depends) {
          fieldset.hidden = !opt.depends.values.map(String).includes(state[`${section}__${opt.depends.key}`]);
        }
      });
    });
    Object.entries(state).forEach(([name, value]) => {
      const input = panel.querySelector(`input[name="${name}"][value="${value}"]`);
      if (input) input.checked = true;
    });
  };

  let state = load();
  apply(state);
  frame?.addEventListener('load', () => apply(state));

  // Sections are dropdowns: remember which ones are open
  const OPEN_KEY = 'bramidan-design-panel-open';
  let openSections = [];
  try {
    openSections = JSON.parse(localStorage.getItem(OPEN_KEY) || '[]');
  } catch (e) {
    openSections = [];
  }
  panel.querySelectorAll('[data-panel-section]').forEach((details) => {
    details.open = openSections.includes(details.dataset.panelSection);
    details.addEventListener('toggle', () => {
      const id = details.dataset.panelSection;
      openSections = details.open ? [...new Set([...openSections, id])] : openSections.filter((s) => s !== id);
      try {
        localStorage.setItem(OPEN_KEY, JSON.stringify(openSections));
      } catch (e) {
        // ignore
      }
    });
  });

  panel.addEventListener('change', (e) => {
    if (e.target.name && e.target.name in defaults) {
      state = { ...state, [e.target.name]: e.target.value };
      save(state);
      apply(state);
    }
  });

  panel.querySelector('.js-design-panel-reset').addEventListener('click', () => {
    state = { ...defaults };
    save(state);
    apply(state);
  });

  toggle.addEventListener('click', () => {
    const open = panel.hidden;
    panel.hidden = !open;
    toggle.setAttribute('aria-expanded', String(open));
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !panel.hidden) {
      panel.hidden = true;
      toggle.setAttribute('aria-expanded', 'false');
      toggle.focus();
    }
  });
}
