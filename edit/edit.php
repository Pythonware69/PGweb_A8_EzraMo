<?php
// Start session for flash messages
session_start();

// Validate that all required fields are present
if (!isset($_POST['id'], $_POST['names'], $_POST['longitude'], $_POST['latitude'], $_POST['luas'], $_POST['population'])) {
    $_SESSION['error'] = "All fields are required";
    header("Location: index.php");
    exit();
}

// Sanitize and validate input
$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
if ($id === false) {
    $_SESSION['error'] = "Invalid ID";
    header("Location: index.php");
    exit();
}

$kecamatan = trim($_POST['names']);
$longitude = filter_var($_POST['longitude'], FILTER_VALIDATE_FLOAT);
$latitude = filter_var($_POST['latitude'], FILTER_VALIDATE_FLOAT);
$luas = filter_var($_POST['luas'], FILTER_VALIDATE_FLOAT);
$jumlah_penduduk = filter_var($_POST['population'], FILTER_VALIDATE_INT);

// Validate numeric inputs
if ($longitude === false || $longitude < -180 || $longitude > 180) {
    $_SESSION['error'] = "Invalid longitude value";
    header("Location: index.php");
    exit();
}

if ($latitude === false || $latitude < -90 || $latitude > 90) {
    $_SESSION['error'] = "Invalid latitude value";
    header("Location: index.php");
    exit();
}

if ($luas === false || $luas <= 0) {
    $_SESSION['error'] = "Invalid luas value";
    header("Location: index.php");
    exit();
}

if ($jumlah_penduduk === false || $jumlah_penduduk <= 0) {
    $_SESSION['error'] = "Invalid population value";
    header("Location: index.php");
    exit();
}

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "superheroes";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    $_SESSION['error'] = "Connection failed: " . $conn->connect_error;
    header("Location: index.php");
    exit();
}

// Prepare and execute update statement
$sql = "UPDATE sdn SET names=?, longitude=?, latitude=?, luas=?, jml_pddk=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sdddii", $kecamatan, $longitude, $latitude, $luas, $jumlah_penduduk, $id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Record updated successfully";
} else {
    $_SESSION['error'] = "Error updating record: " . $conn->error;
}

$stmt->close();
$conn->close();

// Redirect back to index page
header("Location: index.php");
exit();
?>