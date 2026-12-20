$(function () {
  $('.menu-toggle').on('click', function () {
    $('.main-nav').toggleClass('nav-open');
  });

  $('.filter-btn').on('click', function () {
    const filter = $(this).data('filter');
    $('.filter-btn').removeClass('active');
    $(this).addClass('active');
    $('.gallery-item').each(function () {
      const show = filter === 'all' || $(this).data('category') === filter;
      $(this).toggle(show);
    });
  });

  $('#contactForm').on('submit', function (event) {
    event.preventDefault();
    const $button = $('#sendButton');
    const $status = $('#formMessage');
    $button.prop('disabled', true).text('Sending...');
    $.ajax({
      url: 'submit_contact.php',
      method: 'POST',
      data: $(this).serialize(),
      dataType: 'json'
    }).done(function (response) {
      $status.removeClass('error').addClass('success').text(response.message);
      $('#contactForm')[0].reset();
    }).fail(function (xhr) {
      const response = xhr.responseJSON;
      $status.removeClass('success').addClass('error').text(response?.message || 'Something went wrong. Please try again or email directly.');
    }).always(function () {
      $button.prop('disabled', false).html('Send message <span>↗</span>');
    });
  });
});