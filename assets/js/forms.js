/**
 * Client-side form validation (login, register, contact).
 * The PHP pages validate again on the server, which is the real safeguard;
 * this just gives faster, friendlier feedback.
 */
(function () {
  'use strict';

  var MESSAGES = {
    valueMissing: 'This field is required.',
    typeMismatch: 'Please enter a valid email address.',
    tooShort: function (input) { return 'Please use at least ' + input.minLength + ' characters.'; }
  };

  function errorFor(input) {
    var form = input.form;
    if (input.name === 'password_confirm') {
      var pw = form.querySelector('[name="password"]');
      if (input.value && pw && input.value !== pw.value) return 'The passwords do not match.';
    }
    var v = input.validity;
    if (v.valueMissing) return MESSAGES.valueMissing;
    if (v.typeMismatch) return MESSAGES.typeMismatch;
    if (v.tooShort || (input.minLength > 0 && input.value.length > 0 && input.value.length < input.minLength)) {
      return MESSAGES.tooShort(input);
    }
    return '';
  }

  function show(input, message) {
    var id = input.id + '-error';
    var existing = document.getElementById(id);
    if (!message) {
      input.removeAttribute('aria-invalid');
      if (existing) existing.remove();
      var described = (input.getAttribute('aria-describedby') || '').replace(id, '').trim();
      if (described) input.setAttribute('aria-describedby', described); else input.removeAttribute('aria-describedby');
      return;
    }
    if (!existing) {
      existing = document.createElement('p');
      existing.className = 'field-error';
      existing.id = id;
      input.insertAdjacentElement('afterend', existing);
    }
    existing.textContent = message;
    input.setAttribute('aria-invalid', 'true');
    var ids = (input.getAttribute('aria-describedby') || '').split(' ').filter(Boolean);
    if (ids.indexOf(id) === -1) ids.push(id);
    input.setAttribute('aria-describedby', ids.join(' '));
  }

  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    var inputs = form.querySelectorAll('input:not([type="hidden"]), textarea');

    inputs.forEach(function (input) {
      input.addEventListener('blur', function () { if (input.value) show(input, errorFor(input)); });
      input.addEventListener('input', function () {
        if (input.getAttribute('aria-invalid') === 'true') show(input, errorFor(input));
      });
    });

    form.addEventListener('submit', function (event) {
      var firstBad = null;
      inputs.forEach(function (input) {
        var msg = errorFor(input);
        show(input, msg);
        if (msg && !firstBad) firstBad = input;
      });
      if (firstBad) {
        event.preventDefault();
        firstBad.focus();
      }
    });
  });
})();
