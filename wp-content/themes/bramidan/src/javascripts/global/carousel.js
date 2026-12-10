import EmblaCarousel from 'embla-carousel';
import AutoHeight from 'embla-carousel-auto-height';
import ClassNames from 'embla-carousel-class-names';

const carouselElements = document.querySelectorAll('.js-carousel');

if (carouselElements && carouselElements.length) {
  carouselElements.forEach((carouselElement) => {
    const carouselViewport = carouselElement.querySelector('.js-carousel-viewport');
    const carouselPrevButton = carouselElement.querySelector('.js-carousel-button-prev');
    const carouselNextButton = carouselElement.querySelector('.js-carousel-button-next');

    const options = {
      loop: false,
      inViewThreshold: 0.5,
      align: 'start',
      // Scroll animation length (Embla default 25); lower is snappier
      duration: 20,
    };
    // AutoHeight resizes the track to the slides in view. Carousels whose slides should keep
    // a fixed layout (and a steady gap to what follows) opt out with data-auto-height="false".
    const plugins = [ClassNames({ snapped: 'is-active' })];
    if (carouselElement.dataset.autoHeight !== 'false') {
      plugins.unshift(AutoHeight());
    }
    const emblaCarousel = new EmblaCarousel(carouselViewport, options, plugins);

    var totalSlides = emblaCarousel.slideNodes().length;
    if (totalSlides <= 1) {
      emblaCarousel.destroy();
      carouselElement.classList.add('carousel-is-disabled', 'not-enough-slides');
    }

    // Embla carousel controls
    const updateCarouselControls = () => {
      // check if slider can be prev
      if (carouselPrevButton) {
        carouselPrevButton.disabled = emblaCarousel.canScrollPrev() ? false : true;
      }

      // check if slider can be next
      if (carouselNextButton) {
        carouselNextButton.disabled = emblaCarousel.canScrollNext() ? false : true;
      }

      // If both prev and next buttons are disabled, destroy the carousel
      if (carouselPrevButton.disabled && carouselNextButton.disabled) {
        // emblaCarousel.destroy();
        // carouselElement.classList.add('carousel-is-disabled');
      }

      // Handle opacity for active and inactive slide items
      if (carouselElement.classList.contains('js-carousel--with-opacity')) {
        emblaCarousel.slideNodes().forEach((slideNode, index) => {
          slideNode.classList.add('transition-opacity');
          slideNode.classList.add('duration-300');
          slideNode.classList.add('ease-in');

          if (emblaCarousel.slidesInView().includes(index)) {
            slideNode.style.removeProperty('opacity');
          } else {
            if (index == 0) return;
            slideNode.style.opacity = 0.4;
          }
        });
      }
    };

    // Optional progress bar (.js-carousel-progress inside the carousel)
    const progressBar = carouselElement.querySelector('.js-carousel-progress');
    const updateProgress = () => {
      if (!progressBar) return;
      // Empty at the start, full when the last slide is reached
      const progress = Math.max(0, Math.min(1, emblaCarousel.scrollProgress()));
      progressBar.style.width = `${progress * 100}%`;
    };

    // Embla events
    // Embla has already initialised here, so set the starting state right away
    if (totalSlides > 1) {
      updateCarouselControls();
      updateProgress();
    }

    // 'select' fires the moment a new slide is targeted (on click, before the animation), so the
    // arrows update instantly; 'scroll' fires every animation frame and drives the progress bar.
    emblaCarousel.on('select', updateCarouselControls);
    emblaCarousel.on('scroll', updateProgress);
    emblaCarousel.on('reInit', () => {
      updateCarouselControls();
      updateProgress();
    });

    //Embla carousel prev/next buttons
    if (carouselPrevButton) {
      carouselPrevButton.addEventListener('click', (e) => {
        e.preventDefault();
        emblaCarousel.scrollPrev();
      });
    }

    if (carouselNextButton) {
      carouselNextButton.addEventListener('click', (e) => {
        e.preventDefault();
        emblaCarousel.scrollNext();
      });
    }
  });
}
