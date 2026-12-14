document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('applicationForm');
  const printButton = document.getElementById('printForm');
  const submitButton = document.getElementById('submitBtn');

  if (printButton) {
    printButton.addEventListener('click', () => window.print());
  }

  if (form && submitButton) {
    form.addEventListener('submit', () => {
      if (!form.reportValidity()) return;
      submitButton.disabled = true;
      submitButton.innerHTML = 'Submitting application…';
      submitButton.classList.add('is-loading');
    });
  }

  if (window.jQuery) {
    jQuery('.primary-btn, .secondary-btn').on('click', function () {
      jQuery(this).addClass('button-tap');
      window.setTimeout(() => jQuery(this).removeClass('button-tap'), 220);
    });
  }
});
