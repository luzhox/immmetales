$ = jQuery.noConflict()

$(document).ready(function () {
  $('#btnFormCut').click(function (e) {
    console.log('btnFormCut')
    e.preventDefault()
    $('#inquiryModal').addClass('active')
    $('body').css('overflow', 'hidden')
  })

  $('.close').click(function () {
    const modal = $(this).data('modal')
    $('#' + modal).removeClass('active')
    $('body').css('overflow', '')
  })

  $('.overlay').click(function () {
    const modal = $(this).closest('.modal').attr('id')
    if (modal) {
      $('#' + modal).removeClass('active')
      $('body').css('overflow', '')
    }
  })

  $(document).on('keydown', function (e) {
    if (e.key === 'Escape' && $('#inquiryModal').hasClass('active')) {
      $('#inquiryModal').removeClass('active')
      $('body').css('overflow', '')
    }
  })

  if (window.location.search.indexOf('contact=') !== -1 && $('#inquiryModal').length) {
    $('#inquiryModal').addClass('active')
    $('body').css('overflow', 'hidden')
  }
})
