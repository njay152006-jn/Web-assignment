// Small progressive enhancement; the PHP form still works without JavaScript.
document.querySelectorAll('[data-year]').forEach(el => { el.textContent = new Date().getFullYear(); });
if (window.jQuery) {
  jQuery(function ($) {
    $('#registration-form').on('submit', function (event) {
      const name = $('#name').val().trim();
      const email = $('#email').val().trim();
      const program = $('#program').val();
      if (!name || !email || !program) {
        event.preventDefault();
        $('.form-feedback').text('Please complete the required fields before submitting.');
        if (!name) $('#name').trigger('focus');
      }
    });
  });
}
