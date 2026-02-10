$ = jQuery.noConflict()

$(document).ready(function () {
  $('.site-header-sandwich').click(function () {
    if ($('.site-header-sandwich').hasClass('active') && !$('.site-header').hasClass('actived')) {
      const brandtwo = $('#brand').data('brand')
      $('#brand').attr('src', brandtwo)
      console.log('aca1')
    } else if ($('.site-header').hasClass('actived')) {
      $('#masthead').toggleClass('active')
      const brand = ' /wp-content/uploads/2021/06/logo-color.png'
      $('#brand').attr('src', brand)
      console.log('aca2')
    } else {
      console.log('aca3')
      const brand = $('#brand').data('brand')
      $('#brand').attr('src', brand)
    }
    $('#masthead').toggleClass('active')
    $('.site-header-sandwich').toggleClass('active')
    $('.site-header-nav').toggleClass('active')
  })
})
