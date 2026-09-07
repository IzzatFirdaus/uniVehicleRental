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
    const hours = Math.max(0, Number(input.actualHours) || 0);
    const km = Math.max(0, Number(input.actualKm) || 0);
    const fuelPrice = Math.max(0, Number(input.dieselPrice) || 0);
    const days = Math.max(1, Math.floor(Number(input.days) || 1));
    const roundedHours = Math.ceil(hours * 2) / 2;
    const rentalCost = roundedHours * 50;
    let maintenanceCost = 200;

    if (days >= 2) {
      maintenanceCost += (Math.min(days, 4) - 1) * 100;
    }
    if (days >= 5) {
      maintenanceCost += (days - 4) * 50;
    }

    const fuelCost = (fuelPrice * km) / 8;
    const grandTotal = rentalCost + maintenanceCost + fuelCost;

    return {
      rentalCost: Number(rentalCost.toFixed(2)),
      fuelCost: Number(fuelCost.toFixed(2)),
      maintenanceCost: Number(maintenanceCost.toFixed(2)),
      grandTotal: Number(grandTotal.toFixed(2)),
    };
  }

  window.RentalCostCalculator = { calculateCosts };
})();