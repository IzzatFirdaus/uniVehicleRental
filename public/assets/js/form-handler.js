// public/assets/js/form-handler.js
// Orchestrates validation, cost preview, JSON submission, and response rendering.

'use strict';

(function () {
  function readNumber(form, name) {
    const field = form.elements[name];
    return field ? field.value : '';
  }

  function formatCurrency(value) {
    return `RM ${Number(value).toFixed(2)}`;
  }

  function getFieldGroup(form, name) {
    const field = form.elements[name];
    const firstField = field instanceof RadioNodeList ? field[0] : field;
    return firstField ? firstField.closest('.field-group') : null;
  }

  function clearClientErrors(form) {
    form.querySelectorAll('[data-client-error]').forEach((element) => element.remove());
    form.querySelectorAll('.has-error').forEach((group) => group.classList.remove('has-error'));
    form.querySelectorAll('.is-invalid').forEach((field) => {
      field.classList.remove('is-invalid');
      field.removeAttribute('aria-invalid');
    });
  }

  function renderValidationErrors(form, errors) {
    clearClientErrors(form);
    Object.entries(errors).forEach(([name, message]) => {
      const group = getFieldGroup(form, name);
      if (!group) {
        return;
      }
      const field = form.elements[name];
      const firstField = field instanceof RadioNodeList ? field[0] : field;
      const error = document.createElement('p');
      error.className = 'field-error';
      error.dataset.clientError = 'true';
      error.id = `${name}-client-error`;
      error.setAttribute('role', 'alert');
      error.textContent = message;
      group.classList.add('has-error');
      if (firstField) {
        firstField.classList.add('is-invalid');
        firstField.setAttribute('aria-invalid', 'true');
        firstField.setAttribute('aria-describedby', error.id);
      }
      group.appendChild(error);
    });
  }

  function renderAlert(form, className, message) {
    form.parentNode.querySelectorAll('[data-form-alert]').forEach((element) => element.remove());
    const alert = document.createElement('div');
    alert.className = `alert ${className}`;
    alert.dataset.formAlert = 'true';
    alert.setAttribute('role', className === 'alert-success' ? 'status' : 'alert');
    alert.setAttribute('aria-live', 'polite');
    alert.textContent = message;
    form.parentNode.insertBefore(alert, form);
  }

  function calculateRentalDays(form) {
    const startVal = readNumber(form, 'tarikhSewaan');
    const returnVal = readNumber(form, 'tarikhKembali');
    if (!startVal) {
      return 1;
    }
    if (!returnVal || returnVal < startVal) {
      return 1;
    }
    const startDate = new Date(`${startVal}T00:00:00`);
    const returnDate = new Date(`${returnVal}T00:00:00`);
    if (isNaN(startDate.getTime()) || isNaN(returnDate.getTime())) {
      return 1;
    }
    const diffDays = Math.round((returnDate.getTime() - startDate.getTime()) / 86400000) + 1;
    return Math.max(1, diffDays);
  }

  function updatePreview(form) {
    if (!window.RentalCostCalculator) {
      return;
    }

    const derivedDays = calculateRentalDays(form);
    const jumlahHariField = form.elements['jumlahHari'];
    if (jumlahHariField) {
      jumlahHariField.value = String(derivedDays);
    }

    const costs = window.RentalCostCalculator.calculateCosts({
      actualHours: readNumber(form, 'jamSebenar'),
      actualKm: readNumber(form, 'jarakSebenar'),
      dieselPrice: readNumber(form, 'hargaDieselSemasa'),
      days: derivedDays,
    });

    document.getElementById('rentalCostPreview').textContent = formatCurrency(costs.rentalCost);
    document.getElementById('maintenanceCostPreview').textContent = formatCurrency(costs.maintenanceCost);
    document.getElementById('fuelCostPreview').textContent = formatCurrency(costs.fuelCost);
    document.getElementById('grandTotalPreview').textContent = formatCurrency(costs.grandTotal);
  }

  /**
   * Entry point — wired up in form.php after DOM ready.
   * @returns {void}
   */
  function init() {
    const form = document.getElementById('rentalForm');
    if (!form) {
      return;
    }

    ['jamSebenar', 'jarakSebenar', 'hargaDieselSemasa', 'tarikhSewaan', 'tarikhKembali'].forEach((name) => {
      const field = form.elements[name];
      if (field) {
        field.addEventListener('input', () => updatePreview(form));
        field.addEventListener('change', () => updatePreview(form));
      }
    });

    form.addEventListener('input', () => clearClientErrors(form));
    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      const submitButton = form.querySelector('button[type="submit"]');
      const validation = window.RentalFormValidator.validateForm(new FormData(form));

      if (!validation.valid) {
        renderValidationErrors(form, validation.errors);
        const firstError = form.querySelector('.is-invalid');
        if (firstError) {
          firstError.focus();
        }
        return;
      }

      clearClientErrors(form);
      renderAlert(form, 'alert-success', 'Permohonan sedang dihantar...');
      if (submitButton) {
        submitButton.disabled = true;
        submitButton.setAttribute('aria-busy', 'true');
      }

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        const payload = await response.json();

        if (!response.ok || payload.success !== true) {
          if (payload.errors) {
            renderValidationErrors(form, payload.errors);
            renderAlert(form, 'alert-danger', 'Sila semak medan yang ditandakan.');
          } else {
            renderAlert(form, 'alert-danger', payload.error || 'Permohonan tidak dapat dihantar.');
          }
          return;
        }

        if (payload.csrf_token && form.elements['csrf_token']) {
          form.elements['csrf_token'].value = payload.csrf_token;
        }
        if (payload.submission_nonce && form.elements['submission_nonce']) {
          form.elements['submission_nonce'].value = payload.submission_nonce;
        }

        renderAlert(form, 'alert-success', `Permohonan berjaya dihantar. No. Rujukan: ${payload.reference_no}`);
      } catch (error) {
        renderAlert(form, 'alert-danger', 'Sambungan gagal. Sila cuba lagi.');
      } finally {
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.removeAttribute('aria-busy');
        }
      }
    });

    updatePreview(form);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();