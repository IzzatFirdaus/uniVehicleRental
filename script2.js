// script.js

// Get the form element
const form = document.getElementById("rentalForm");

// Add an event listener to the form's submit event
form.addEventListener("submit", (event) => {
  event.preventDefault(); // Prevent the default form submission

  // Get the form data
  const formData = new FormData(form);

  // Perform form validation
  if (validateForm(formData)) {
    // Calculate the total cost
    const totalCost = calculateTotalCost(formData);

    // Send the form data and total cost to the server
    fetch("process_form.php", {
      method: "POST",
      body: formData,
      headers: {
        "Content-Type": "application/json",
      },
    })
      .then((response) => response.json())
      .then((data) => {
        // Handle the response from process_form.php
        if (data.success) {
          // Display the total cost
          const resultContainer = document.getElementById("totalCostContainer");
          resultContainer.innerHTML = `<h2>Calculated Total: RM ${totalCost.toFixed(
            2
          )}</h2>`;
          alert("Form submitted successfully!");
        } else {
          // Handle validation or other errors
          alert("Form submission failed. Please check your inputs.");
        }
      })
      .catch((error) => {
        console.error("Error:", error);
        alert("An error occurred during form submission.");
      });
  } else {
    // Show error alert if validation fails
    alert("Please fill in all required fields.");
  }
});

// Function to validate the form
function validateForm(formData) {
  // List of required fields
  const requiredFields = [
    "namaPemohon",
    "tarikhSewaan",
    "jumlahKm",
    "hargaDiesel",
    "kosPenyewaan",
    // Add other fields if required
  ];

  // Check if all required fields are filled
  for (const field of requiredFields) {
    if (formData.get(field) === "") {
      return false; // Return false if any required field is empty
    }
  }

  // Check for specific format validations
  const date = formData.get("tarikhSewaan");
  if (!date.match(/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/)) {
    return false;
  }

  const jumlahKm = parseFloat(formData.get("jumlahKm"));
  if (jumlahKm < 0 || jumlahKm > 1000) {
    return false;
  }

  const hargaDiesel = parseFloat(formData.get("hargaDiesel"));
  if (hargaDiesel < 0 || hargaDiesel > 100) {
    return false;
  }

  return true; // All required fields are filled and formatted correctly
}

// Function to calculate the total cost based on form inputs
function calculateTotalCost(formData) {
  // Retrieving form input values
  const jumlahKm = parseFloat(formData.get("jumlahKm"));
  const hargaDiesel = parseFloat(formData.get("hargaDiesel"));
  const kosPenyewaan = parseFloat(formData.get("kosPenyewaan"));

  // Calculate fuel cost
  const fuelCost = hargaDiesel * (jumlahKm / 8);

  // Get other costs if provided
  const kosBahanApi = parseFloat(formData.get("kosBahanApi") || 0);
  const kosPenyelenggaraan = parseFloat(
    formData.get("kosPenyelenggaraan") || 0
  );

  // Calculate total cost
  const totalCost = kosPenyewaan + fuelCost + kosBahanApi + kosPenyelenggaraan;

  return totalCost;
}
