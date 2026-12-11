// Light Refresh video: the static page in the design switch frame (.js-design-original) is sandboxed without
// scripts, so a video can't play inside it (a player in the frame inherits that). A button there with
// data-bd-video="<YouTube id>" opens the video in a pop-up on this page instead (views/components/design-switch.php).
const frame = document.querySelector('.js-design-original');
const dialog = document.querySelector('.js-original-video');

if (frame && dialog) {
  const player = dialog.querySelector('.js-original-video-player');

  const open = (id, title) => {
    const iframe = document.createElement('iframe');
    iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(id)}?autoplay=1&rel=0`;
    iframe.title = title || 'Video';
    iframe.allow = 'autoplay; fullscreen; picture-in-picture';
    iframe.allowFullscreen = true;
    iframe.className = 'absolute inset-0 w-full h-full border-0';
    player.replaceChildren(iframe);
    dialog.showModal();
  };

  // Stop the video when the pop-up closes (close button, Esc or a click on the backdrop)
  dialog.addEventListener('close', () => player.replaceChildren());
  dialog.addEventListener('click', (e) => {
    if (e.target === dialog || e.target.closest('.js-dialog-close')) dialog.close();
  });

  const watchFrame = () => {
    try {
      const doc = frame.contentDocument;
      if (!doc || doc.readyState !== 'complete' || doc.URL === 'about:blank') return;
      if (doc.documentElement.dataset.bdVideoReady) return;
      doc.documentElement.dataset.bdVideoReady = 'on'; // not data-bd-video: that marks the play buttons
      doc.addEventListener('click', (e) => {
        const button = e.target.closest('button[data-bd-video]');
        if (!button) return;
        e.preventDefault();
        open(button.dataset.bdVideo, button.getAttribute('aria-label'));
      });
    } catch (e) {
      // Not readable: the play button does nothing
    }
  };
  frame.addEventListener('load', watchFrame);
  watchFrame(); // the frame may have loaded before this script ran
}
