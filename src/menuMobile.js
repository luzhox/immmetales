$ = jQuery.noConflict()

var MENU_DESKTOP_BREAKPOINT = 1239

function isMobileMenu () {
  return window.innerWidth <= MENU_DESKTOP_BREAKPOINT
}

$(document).ready(function () {
  // Hamburger: abrir/cerrar menú y alternar logo
  $('.site-header-sandwich').on('click', function () {
    var $masthead = $('#masthead')
    var $brand = $('#brand')
    var isOpening = !$masthead.hasClass('active')

    $masthead.toggleClass('active')
    $('.site-header-sandwich').toggleClass('active')
    $('.site-header-nav').toggleClass('active')

    if (isOpening) {
      $('.site-header').addClass('actived')
      $brand.attr('src', $brand.data('brandtwo'))
      $('#site-navegation').find('.submenu-open').removeClass('submenu-open')
    } else {
      $('.site-header').removeClass('actived')
      $brand.attr('src', $brand.data('brand'))
    }
  })

  // Mobile: tap en ítem con hijos abre/cierra submenú (2 niveles)
  $(document).on('click', '#site-navegation .menu-item-has-children > a', function (e) {
    if (!isMobileMenu() || !$('.site-header-nav').hasClass('active')) return
    e.preventDefault()
    $(this).parent('li').toggleClass('submenu-open')
  })
})
