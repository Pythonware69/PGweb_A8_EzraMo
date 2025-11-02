<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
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


    // SQL query to fetch all superheroes
        $sql = "SELECT * FROM sdn";
        $result = $conn->query($sql);

        echo "<a href='input/index.html'>Input</a>";

    // Check query result
        if ($result->num_rows > 0) {
            echo "<table border='1'>
                    <tr>
                        <th>ID</th>
                        <th>Names</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                        <th>Luas</th>
                        <th>Jumlah Penduduk</th>
                    </tr>";
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['names'] . "</td>
                        <td>" . $row['longitude'] . "</td>
                        <td>" . $row['latitude'] . "</td>
                        <td>" . $row['luas'] . "</td>
                        <td>" . $row['jml_pddk'] . "</td>
                    </tr>";
            }
            echo "</table>";
        } else {
            echo "No data found.";
        }   
    $conn->close();


                   
    ?>
    
</body>
</html>