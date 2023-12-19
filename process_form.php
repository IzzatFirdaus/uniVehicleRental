<?php
// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "form"; // Replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $vehicleType = $_POST["vehicleType"];
    $registrationNumber = $_POST["registrationNumber"];
    $namaPemohon = $_POST["namaPemohon"];
    $jawatan = $_POST["jawatan"];
    $bahagian = $_POST["bahagian"];
    $program = $_POST["program"];
    $noPekerja = $_POST["noPekerja"];
    $noTelefon = $_POST["noTelefon"];
    $tarikhSewaan = $_POST["tarikhSewaan"];
    $dari = $_POST["dari"];
    $hingga = $_POST["hingga"];
    $tempatMenunggu = $_POST["tempatMenunggu"];
    $masaBertolak = $_POST["masaBertolak"];
    $masaBalik = $_POST["masaBalik"];
    $destinasi = $_POST["destinasi"];
    $jumlahKm = $_POST["jumlahKm"];
    $jumlahMasa = $_POST["jumlahMasa"];
    $hargaDiesel = $_POST["hargaDiesel"];
    $hargaPetrol = $_POST["hargaPetrol"];
    $kosPenyewaan = $_POST["kosPenyewaan"];
    $kosBahanApi = $_POST["kosBahanApi"];
    $kosPenyelenggaraan = $_POST["kosPenyelenggaraan"];
    $jumlahKeseluruhan = $_POST["jumlahKeseluruhan"];
    $tandatangan = $_POST["tandatangan"];
    $nota = $_POST["nota"];
    $tarikhPegawai = $_POST["tarikhPegawai"];
    $ulasanCatatan = $_POST["ulasanCatatan"];
    $namaPemandu1 = $_POST["namaPemandu1"];
    $namaPemandu2 = $_POST["namaPemandu2"];

    // Prepare SQL statement for inserting data
    $sql = "INSERT INTO RentalForm (vehicleType, registrationNumber, namaPemohon, jawatan, bahagian, program, noPekerja, noTelefon, tarikhSewaan, dari, hingga, tempatMenunggu, masaBertolak, masaBalik, destinasi, jumlahKm, jumlahMasa, hargaDiesel, hargaPetrol, kosPenyewaan, kosBahanApi, kosPenyelenggaraan, jumlahKeseluruhan, tandatangan, nota, tarikhPegawai, ulasanCatatan, namaPemandu1, namaPemandu2) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepare and bind parameters to prevent SQL injection
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssssssssiiiiddddddssssss", $vehicleType, $registrationNumber, $namaPemohon, $jawatan, $bahagian, $program, $noPekerja, $noTelefon, $tarikhSewaan, $dari, $hingga, $tempatMenunggu, $masaBertolak, $masaBalik, $destinasi, $jumlahKm, $jumlahMasa, $hargaDiesel, $hargaPetrol, $kosPenyewaan, $kosBahanApi, $kosPenyelenggaraan, $jumlahKeseluruhan, $tandatangan, $nota, $tarikhPegawai, $ulasanCatatan, $namaPemandu1, $namaPemandu2);

    // Execute the query
    if ($stmt->execute()) {
        $response['success'] = true;
        // You can add more data to the response if needed
    } else {
        $response['success'] = false;
        $response['message'] = "Error: " . $conn->error;
    }

    // Send JSON response back to the client-side JavaScript
    header('Content-Type: application/json');
    echo json_encode($response);

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
