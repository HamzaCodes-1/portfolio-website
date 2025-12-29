// ===============================
// CONTACT FORM (AJAX + jQuery)
// ===============================

console.log("script.js loaded");

$(document).ready(function () {
  const form = $('#contact-form');
  const feedback = $('#form-feedback');

  if (form.length && feedback.length) {
    form.on('submit', function (e) {
      e.preventDefault();
      e.stopImmediatePropagation();

      console.log("FORM SUBMITTED");

      feedback.text('').css('color', '');

      const formData = {
        name: $('#name').val().trim(),
        email: $('#email').val().trim(),
        message: $('#message').val().trim()
      };

      $.ajax({
        url: 'api/contact.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function (response) {
          if (response.status === 'success') {
           feedback
           .css('color', 'green')
           .text(`Thank you ${response.name} for submitting message #${response.id}`);
            form[0].reset();

            const counter = document.getElementById('char-count');
            if (counter) counter.textContent = '0';
          } else {
            feedback.css('color', 'crimson').text(response.message);
          }
        },
        error: function () {
          feedback
            .css('color', 'crimson')
            .text('Server error. Please try again.');
        }
      });

      // 🧯 Final safety net (jQuery-specific)
      return false;
    });
  }
});

// ===============================
// CHARACTER COUNTER FOR TEXTAREA
// ===============================

(function addCharCounter() {
  const textarea = document.getElementById('message');
  if (!textarea) return;

  let counter = document.getElementById('char-count');
  if (!counter) {
    counter = document.createElement('div');
    counter.id = 'char-count';
    counter.style.fontSize = '13px';
    counter.style.color = '#cfd6e3';
    counter.style.marginTop = '6px';
    textarea.parentNode.insertBefore(counter, textarea.nextSibling);
  }

  const max = textarea.getAttribute('maxlength')
    ? parseInt(textarea.getAttribute('maxlength'), 10)
    : null;

  const update = () => {
    const len = textarea.value.length;
    counter.textContent = max ? `${len} / ${max}` : `${len}`;

    if (max) {
      if (len > max) counter.style.color = 'crimson';
      else if (len > max * 0.8) counter.style.color = '#ffb86b';
      else counter.style.color = '#cfd6e3';
    }
  };

  update();
  textarea.addEventListener('input', update);
})();
