// Light Refresh links to real pages: the static page in the design switch frame (.js-design-original) is
// sandboxed without scripts or top navigation, so a link marked data-bd-top-link (e.g. Products → Vertical
// balers → /product-page/) is opened from here in the whole window instead of inside the frame.
const frame = document.querySelector('.js-design-original');

if (frame) {
  const watchFrame = () => {
    try {
      const doc = frame.contentDocument;
      if (!doc || doc.readyState !== 'complete' || doc.URL === 'about:blank') return;
      if (doc.documentElement.dataset.bdLinks) return;
      doc.documentElement.dataset.bdLinks = 'on';
      doc.addEventListener('click', (e) => {
        const link = e.target.closest('a[data-bd-top-link]');
        if (!link || e.defaultPrevented || e.button !== 0) return;
        e.preventDefault();
        const url = new URL(link.getAttribute('href'), window.location.origin).href;
        if (e.metaKey || e.ctrlKey || e.shiftKey) {
          window.open(url, '_blank', 'noopener');
        } else {
          window.location.href = url;
        }
      });
    } catch (e) {
      // Not readable: the link then opens inside the frame
    }
  };
  frame.addEventListener('load', watchFrame);
  watchFrame(); // the frame may have loaded before this script ran
}
