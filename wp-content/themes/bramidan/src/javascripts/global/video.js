// Swap a poster image for the video player on click (views/components/bramidan/video-player.php)
document.querySelectorAll('.js-video').forEach((wrapper) => {
  const button = wrapper.querySelector('.js-video-play');
  const embed = wrapper.dataset.embed;
  if (!button || !embed) return;

  button.addEventListener('click', () => {
    const iframe = document.createElement('iframe');
    iframe.src = embed;
    iframe.title = button.getAttribute('aria-label') || 'Video';
    iframe.allow = 'autoplay; fullscreen; picture-in-picture';
    iframe.allowFullscreen = true;
    iframe.className = 'absolute inset-0 w-full h-full border-0';
    wrapper.replaceChildren(iframe);
  });
});
