// public/assets/js/form-validator.js
// Client-side validation — UX only. Server-side FormValidator is authoritative.
// TODO: Mirror the rules in src/Services/FormValidator.php.

'use strict';

(function () {
  /**
   * Validate FormData and return { valid: boolean, errors: object }.
   * @param {FormData} formData
   * @returns {{ valid: boolean, errors: Object<string, string> }}
   */
  function validateForm(formData) {
    // TODO
    return { valid: true, errors: {} };
  }

  window.RentalFormValidator = { validateForm };
})();