<?php

$kecamatan = $_POST['Kecamatan'];
$longitude = $_POST['Longitude'];
$latitude = $_POST['Latitude'];
$luas = $_POST['Luas'];
$jml_pddk = $_POST['Population'];  // Changed to match the form field name

// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "superheroes";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fixed SQL query syntax
$sql = "INSERT INTO sdn (names, longitude, latitude, luas, jml_pddk) 
        VALUES ('$kecamatan', '$longitude', '$latitude', '$luas', '$jml_pddk')";

if ($conn->query($sql) === TRUE) {
    $message = "Data inserted successfully";
} else {
    $message = "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

header("Location: ../index.php");
VALUES ('$kecamatan', '$longitude', '$latitude' ,'$luas', '$jml_pddk');
if ($conn->query($sql) === TRUE) {
    $message = "Data inserted successfully";
} else {
    $message = "Error: " . $sql . "<br>" . $conn->error;
}



$conn->close();

header("Location: ../index.php");

?>