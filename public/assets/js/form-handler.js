// public/assets/js/form-handler.js
// Orchestrates form submit: validation → cost preview → POST → response rendering.
// TODO: Implement. See docs/ARCHITECTURE.md §5.2.

'use strict';

(function () {
  function readNumber(form, name) {
    const field = form.elements[name];
    return field ? field.value : '';
  }

  function formatCurrency(value) {
    return `RM ${Number(value).toFixed(2)}`;
  }

  function updatePreview(form) {
    if (!window.RentalCostCalculator) {
      return;
    }

    const costs = window.RentalCostCalculator.calculateCosts({
      actualHours: readNumber(form, 'jamSebenar'),
      actualKm: readNumber(form, 'jarakSebenar'),
      dieselPrice: readNumber(form, 'hargaDieselSemasa'),
      days: readNumber(form, 'jumlahHari'),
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

    ['jamSebenar', 'jarakSebenar', 'hargaDieselSemasa', 'jumlahHari'].forEach((name) => {
      const field = form.elements[name];
      if (field) {
        field.addEventListener('input', () => updatePreview(form));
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