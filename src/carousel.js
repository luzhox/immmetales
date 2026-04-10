$ = jQuery.noConflict()

$(document).ready(function () {
  function addCarousel(element, index, number, mover, margin, itemstablet, loop, flechas, dots, autoplay, velocidad, animateIn, animateOut, autoWidth, slideBy, autoWidthMobile, margindesktop, URLhashListener) {
    $('.' + element + '.owl-carousel').owlCarousel({
      loop: loop,
      margin: margin,
      nav: flechas,
      dots: dots,
      autoplay: autoplay,
      mouseDrag: mover,
      startPosition: index,
      autoplayTimeout: velocidad || 3000,
      animateOut: animateOut,
      animateIn: animateIn,
      autoWidth: autoWidthMobile,
      items: number,
      slideBy: slideBy || 1,
      URLhashListener: URLhashListener,
      autoplayHoverPause: true,

      responsive: {
        0: {
          items: 1.5,
          mouseDrag: false,
          autoWidth: autoWidthMobile,
          URLhashListener: URLhashListener,
        },
        600: {
          items: itemstablet,
          mouseDrag: false,
          autoWidth: autoWidth,
          margin: margindesktop,
          URLhashListener: URLhashListener,
        },
        1000: {
          items: itemstablet,
          autoWidth: autoWidth,
          margin: margindesktop,
          URLhashListener: URLhashListener,
        },
      },
    })
  }

  addCarousel('hero-service__hero', 'URLHash', 1, true, 0, 1, false, false, false, false, 3000, '', '', false, false, false, 0, true)
  addCarousel('clients__items', 0, 1, true, 16, 4, true, true, false, true, 3000, '', '', false, false, false, 32)
  addCarousel('hero-container', 0, 1, true, 0, 1, true, true, false, true, 5000)
  addCarousel('team__carousel', 0, 2, true, 0, 5, true, true, false, false, 3000, '', '', true, false, false, 0, false)
  addCarousel('success-stories__content', 0, 1, true, 32, 3, false, false, false, false, 3000, '', '', false, 4, false, 40)
  addCarousel('header-principal__text__carousel', 0, 1, true, 0, 1, true, false, false, true, 4000)
  addCarousel('projects-home__content', 0, 3, true, 32, 3, true, true, false, true, 3000, '', '', false, 4, false, 40)
  addCarousel('gallery__content', 0, 3, true, 0, 3, false, true, false, false, 3000, '', '', false, false, false, 0, true)
  addCarousel('service-list__content', 0, 4, true, 24, 4, false, true, false, false, 3000, '', '', false, false, false, 32, true)
  if (window.matchMedia('(min-width: 900px)').matches) {
    $('.hero-service__buttons').addClass('owl-carousel owl-theme')
    addCarousel('hero-service__buttons', 0, 3, true, 0, 5, false, true, false, false, 4000, '', '', false, 5, false, 20, false)
  }
})
