// Light Refresh location dropdown (Group · GLOBAL in the top bar): a <details> element in the static page
// in the design switch frame (.js-design-original), which has no scripts of its own. It opens on click
// without help; from here it also closes on a click outside it and on Escape (focus back on the trigger).
const frame = document.querySelector('.js-design-original');

const setUp = (doc) => {
  const loc = doc.querySelector('.bdx-loc');
  if (!loc) return;
  doc.addEventListener('click', (e) => {
    if (loc.open && !loc.contains(e.target)) loc.open = false;
  });
  doc.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && loc.open) {
      loc.open = false;
      loc.querySelector('summary').focus();
    }
  });
};

if (frame) {
  const watchFrame = () => {
    try {
      const doc = frame.contentDocument;
      if (!doc || doc.readyState !== 'complete' || doc.URL === 'about:blank') return;
      if (doc.documentElement.dataset.bdLocation) return;
      doc.documentElement.dataset.bdLocation = 'on';
      setUp(doc);
    } catch (e) {
      // Not readable: the dropdown still opens and closes from its own trigger
    }
  };
  frame.addEventListener('load', watchFrame);
  watchFrame(); // the frame may have loaded before this script ran
}
