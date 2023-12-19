<?php

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $namaPemohon = $_POST["namaPemohon"];
    $tarikhSewaan = $_POST["tarikhSewaan"];
    $jumlahKm = $_POST["jumlahKm"];
    $hargaDiesel = $_POST["hargaDiesel"];
    $kosPenyewaan = $_POST["kosPenyewaan"];
    // Retrieve other form fields as needed...

    // Perform server-side validation
    $validation = validateInputs($namaPemohon, $tarikhSewaan, $jumlahKm, $hargaDiesel, $kosPenyewaan);
    if (!$validation['success']) {
        echo "Invalid input. Please correct the following errors: " . implode(", ", $validation['errors']);
        // Handle the error scenario here (e.g., display an error message)
        exit;
    }

    // Calculate total cost (similar to client-side calculation)
    $totalCost = calculateTotalCost($kosPenyewaan, $jumlahKm, $hargaDiesel);

    // Assign necessary data to the response array
    $response['success'] = true;
    $response['namaPemohon'] = $namaPemohon;
    $response['tarikhSewaan'] = $tarikhSewaan;
    $response['jumlahKm'] = $jumlahKm;
    $response['hargaDiesel'] = $hargaDiesel;
    $response['kosPenyewaan'] = $kosPenyewaan;
    $response['totalCost'] = number_format($totalCost, 2);

    // Perform other actions (e.g., save data to a database)
    //...
}

// Function to validate form inputs
function validateInputs($namaPemohon, $tarikhSewaan, $jumlahKm, $hargaDiesel, $kosPenyewaan) {
    $errors = array();

    // Validate namaPemohon
    if (empty($namaPemohon)) {
        $errors[] = "Nama pemohon is required";
    }

    // Validate tarikhSewaan
    if (empty($tarikhSewaan)) {
        $errors[] = "Tarikh sewaan is required";
    } elseif (!is_numeric($tarikhSewaan)) {
        $errors[] = "Tarikh sewaan must be a numeric value";
    }

    // Validate jumlahKm
    if (empty($jumlahKm)) {
        $errors[] = "Jumlah km is required";
    } elseif (!is_numeric($jumlahKm)) {
        $errors[] = "Jumlah km must be a numeric value";
    }

    // Validate hargaDiesel
    if (empty($hargaDiesel)) {
        $errors[] = "Harga diesel is required";
    } elseif (!is_numeric($hargaDiesel)) {
        $errors[] = "Harga diesel must be a numeric value";
    }

    // Validate kosPenyewaan
    if (empty($kosPenyewaan)) {
        $errors[] = "Kos penyewaan is required";
    } elseif (!is_numeric($kosPenyewaan)) {
        $errors[] = "Kos penyewaan must be a numeric value";
    }

    return array('success' => empty($errors), 'errors' => $errors);
}

// Function to calculate total cost
function calculateTotalCost($kosPenyewaan, $jumlahKm, $hargaDiesel) {
    return $kosPenyewaan + ($jumlahKm * $hargaDiesel);
}
