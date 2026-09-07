// public/assets/js/cost-calculator.js
// Client-side cost preview. MUST mirror src/Services/RentalCostCalculator.php exactly.
// See docs/ARCHITECTURE.md §7 for canonical formulas and worked example.

'use strict';

(function () {
  /**
   * Compute rental / fuel / maintenance / grand total.
   * @param {Object} input
   * @param {string} input.timeFrom    "HH:MM"
   * @param {string} input.timeUntil   "HH:MM"
   * @param {number} input.actualHours
   * @param {number} input.actualKm
   * @param {number} input.dieselPrice
   * @returns {{ rentalCost: number, fuelCost: number, maintenanceCost: number, grandTotal: number }}
   */
  function calculateCosts(input) {
    // TODO: implement matching PHP formulas
    return { rentalCost: 0, fuelCost: 0, maintenanceCost: 0, grandTotal: 0 };
  }

  window.RentalCostCalculator = { calculateCosts };
})();