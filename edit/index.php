<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 0 auto;
        }
        .error-message {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #2196F3;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Form Edit Data</h2>
    <?php
    // Sesuaikan dengan setting MySQL
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "superheroes";
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        echo '<div class="error-message">Connection failed: ' . $conn->connect_error . '</div>';
        echo '<a href="../index.php" class="back-link">← Back to Home</a>';
        exit();
    }

    // Check if id parameter exists and is numeric
        if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
            header('Location: ../index.php');
            exit();
        }
    
    $id = intval($_GET['id']); // Convert to integer for safety
    
    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM sdn WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo '<div class="error-message">Error preparing statement: ' . $conn->error . '</div>';
        echo '<a href="../index.php" class="back-link">← Back to Home</a>';
        exit();
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo '<div class="error-message">Error: No record found with ID ' . htmlspecialchars($id) . '</div>';
        echo '<a href="../index.php" class="back-link">← Back to Home</a>';
        exit();
    }
    
    if ($result->num_rows > 0) {
    echo "<form action='edit.php' onsubmit='return validateForm()' method='post'>";
    while($row = $result->fetch_assoc()) {
    echo "<input type='hidden' name='id' value='".$row['id']."'><br>";
    echo "<label for='kecamatan'>Kecamatan:</label><br>";
    echo "<input type='text' id='kec' name='names' value='".$row['names']."'><br>";
    echo "<label for='kecamatan'>Longitude:</label><br>";
    echo "<input type='text' id='long' name='longitude' value='".$row['longitude']."'><br>";
    echo "<label for='kecamatan'>Latitude:</label><br>";
    echo "<input type='text' id='lat' name='latitude' value='".$row['latitude']."'><br>";
    echo "<label for='luas'>Luas:</label><br>";
    echo "<input type='text' id='luas' name='luas' value='".$row['luas']."'><br>";
    echo "<label for='jumlah_penduduk'>Jumlah Penduduk:</label><br>";
    echo "<input type='text' id='jml_pddk' name='population'
    value='".$row['jml_pddk']."'><br><br>";
    }
    echo "<input type='submit' value='Submit'>";
    echo "</form>";
    }
    $stmt->close();
    $conn->close();
    ?>
    <p id="info"></p>
    <a href="../index.php" class="back-link">← Back to Home</a>
    <div id="map" style="height: 300px; margin-top: 30px; border-radius: 5px;"></div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>

function validateForm() {
    let luas = document.getElementById("luas").value;
    let jml_pddk = document.getElementById("jml_pddk").value;
    let long = document.getElementById("long").value;
    let lat = document.getElementById("lat").value;
    let text = "";
    let isValid = true;

    // Validate Luas
    if (isNaN(luas) || luas < 1) {
        text += "Data luas harus angka dan tidak boleh bernilai negatif<br>";
        isValid = false;
    }

    // Validate Jumlah Penduduk
    if (isNaN(jml_pddk) || jml_pddk < 1) {
        text += "Jumlah penduduk harus berupa angka dan tidak boleh bernilai negatif<br>";
        isValid = false;
    }

    // Validate Longitude
    if (isNaN(long) || long < -180 || long > 180) {
        text += "Longitude harus berupa angka antara -180 dan 180<br>";
        isValid = false;
    }

    // Validate Latitude
    if (isNaN(lat) || lat < -90 || lat > 90) {
        text += "Latitude harus berupa angka antara -90 dan 90<br>";
        isValid = false;
    }

    document.getElementById("info").innerHTML = text;
    
    if (!isValid) {
        event.preventDefault();
    }
    return isValid;
}
</script>
<style>
    #info {
        color: red;
        margin: 10px 0;
    }
    input[type="text"] {
        width: 200px;
        padding: 5px;
        margin: 5px 0;
    }
    label {
        display: inline-block;
        margin-top: 10px;
    }
    input[type="submit"] {
        margin-top: 15px;
        padding: 8px 15px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    input[type="submit"]:hover {
        background-color: #45a049;
    }
</style>
</body>
</html>