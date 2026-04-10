$ = jQuery.noConflict()

$(document).ready(function () {
  localStorage.removeItem('valuesBrand')
  localStorage.removeItem('viewNumbers')

  let prevScrollpos = $(window).scrollTop() + 70

  $(window).scroll(function () {
    const currentScrollPos = $(window).scrollTop()
    if ($(window).scrollTop() > 70) {
      if (prevScrollpos > currentScrollPos) {
        $('#masthead').addClass('actived')
        $('#brand').data('brandtwo')
        $('#masthead').css('top', '0')
        $('#brand').attr('src', $('#brand').data('brandtwo'))
      } else {
        $('#masthead').css('top', '-125px')
        prevScrollpos = currentScrollPos
      }
    } else {
      const brand = $('#brand').data('brand')
      if ($('#masthead').hasClass('proyect')) return $('#masthead').removeClass('actived')
      $('#brand').attr('src', $('#brand').data('brandtwo'))
      ;($('#masthead').removeClass('actived'), $('#brand').attr('src', brand))
    }
  })
})
