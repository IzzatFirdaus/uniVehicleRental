document.getElementById("rentalForm").addEventListener("submit", function (event) {
  event.preventDefault(); // Prevent the default form submission

  // Access form elements
  const form = event.target;
  const formData = new FormData(form);

  // Validate form inputs
  if (!validateForm(formData)) {
    const errorContainer = document.getElementById("errorContainer");
    errorContainer.innerHTML = "Please fill in all required fields.";
    return;
  }

  // Process the form data and perform the calculation
  const costs = calculateCosts(formData);

  // Calculate the grand total
  const grandTotal = costs.rentalCost + costs.maintenanceCost + costs.fuelCost;

  // Display the calculated values on the page
  displayResult(costs.rentalCost, costs.maintenanceCost, costs.fuelCost, grandTotal);

  // Display success message in HTML
  const successMessage = document.getElementById("successMessage");
  successMessage.textContent = "Form submitted successfully!";
  successMessage.style.display = "block";
});

// Function to validate form inputs
function validateForm(formData) {
  // Add validation logic for each form field
  const requiredFields = [
    "vehicleType", "registrationNumber", "namaPemohon", "jawatan", "bahagian", "program", "noPekerja",
    "noTelefon", "tarikhSewaan", "dari", "hingga", "tempatMenunggu", "masaBertolak", "masaBalik",
    "destinasi", "jumlahKm", "jumlahMasa", "hargaDiesel", "hargaPetrol", "kosPenyewaan",
    "kosBahanApi", "kosPenyelenggaraan", "jumlahKeseluruhan"
  ];

  for (const field of requiredFields) {
    if (!formData.get(field)) {
      const errorContainer = document.getElementById("errorContainer");
      errorContainer.innerHTML = `Please fill in the field: ${field}`;
      return false;
    }
  }

  // Validate vehicleType (radio button)
  const vehicleType = formData.get("vehicleType");
  const vehicleTypeInputs = form.querySelectorAll('input[name="vehicleType"]');
  let isValidVehicleType = false;

  for (const input of vehicleTypeInputs) {
    if (input.value === vehicleType && input.checked) {
      isValidVehicleType = true;
      break;
    }
  }

  if (!isValidVehicleType) {
    const errorContainer = document.getElementById("errorContainer");
    errorContainer.innerHTML = "Please select a vehicle type.";
    return false;
  }

  return true;
}  

// Function to calculate rental hours based on date and time inputs
function calculateRentalHours(rentalDate, startTime, endTime) {
  const startDateTime = new Date(`${rentalDate} ${startTime}`);
  const endDateTime = new Date(`${rentalDate} ${endTime}`);
  const timeDiff = endDateTime - startDateTime;
  const rentalHours = timeDiff / (1000 * 60 * 60); // Convert milliseconds to hours
  return rentalHours;
}

// Function to calculate rental cost
function calculateRentalCost(rentalHours, hourlyRate) {
  return rentalHours * hourlyRate;
}

// Function to calculate maintenance cost
function calculateMaintenanceCost(jumlahMasa, kosPenyelenggaraan) {
  return jumlahMasa * kosPenyelenggaraan;
}

// Function to calculate fuel cost
function calculateFuelCost(jumlahKm, hargaDiesel) {
  const FUEL_CONSUMPTION_RATE = 8; // km/litre

  if (isNaN(jumlahKm)) {
    const errorContainer = document.getElementById("errorContainer");
    errorContainer.innerHTML = "Invalid fuel cost input.";
    return;
  }

  return (jumlahKm / FUEL_CONSUMPTION_RATE) * hargaDiesel;
}

// Function to calculate all costs
function calculateCosts(formData) {
  const rentalHours = calculateRentalHours(formData.get("tarikhSewaan"), formData.get("dari"), formData.get("hingga"));

  const rentalCostInput = parseFloat(formData.get("kosPenyewaan"));
  if (isNaN(rentalCostInput)) {
    const errorContainer = document.getElementById("errorContainer");
    errorContainer.innerHTML = "Invalid rental cost input.";
    return;
  }
  const rentalCost = calculateRentalCost(rentalHours, rentalCostInput);

  const maintenanceCostInput = parseInt(formData.get("jumlahMasa"));
  if (isNaN(maintenanceCostInput)) {
    const errorContainer = document.getElementById("errorContainer");
    errorContainer.innerHTML = "Invalid maintenance cost input.";
    return;
  }
  const maintenanceCost = calculateMaintenanceCost(maintenanceCostInput, parseFloat(formData.get("kosPenyelenggaraan")));

  const fuelCostInput = parseInt(formData.get("jumlahKm"));
  if (isNaN(fuelCostInput)) {
    const errorContainer = document.getElementById("errorContainer");
    errorContainer.innerHTML = "Invalid fuel cost input.";
    return;
  }
  const fuelCost = calculateFuelCost(fuelCostInput, parseFloat(formData.get("hargaDiesel")));

  return {
    rentalCost,
    maintenanceCost,
    fuelCost
  };
}

// Function to display the calculated results on the page
function displayResult(rentalCost, maintenanceCost, fuelCost, grandTotal) {
  const resultContainer = document.getElementById("totalCostContainer");
  resultContainer.innerHTML = `
      <h2>Calculated Rental Cost: RM ${rentalCost.toFixed(2)}</h2>
      <h2>Calculated Maintenance Cost: RM ${maintenanceCost.toFixed(2)}</h2>
      <h2>Calculated Fuel Cost: RM ${fuelCost.toFixed(2)}</h2>
      <h2>Grand Total: RM ${grandTotal.toFixed(2)}</h2>
  `;

  const successMessage = document.getElementById("successMessage");
  successMessage.textContent = "Form submitted successfully!";
  successMessage.style.display = "block";
}
