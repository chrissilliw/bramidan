// Simple accessible tabs (contact block team tabs)
document.querySelectorAll('.js-tabs').forEach((root) => {
  const tabs = [...root.querySelectorAll('.js-tab')];
  const panels = [...root.querySelectorAll('.js-tab-panel')];
  const select = (index) => {
    tabs.forEach((tab, i) => tab.setAttribute('aria-selected', i === index ? 'true' : 'false'));
    panels.forEach((panel, i) => (panel.hidden = i !== index));
  };
  tabs.forEach((tab, i) => {
    tab.addEventListener('click', () => select(i));
    tab.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
        const next = (i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length;
        select(next);
        tabs[next].focus();
      }
    });
  });
});
