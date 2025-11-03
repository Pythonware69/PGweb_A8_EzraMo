<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Di Sleman Semua Teman</title>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background: linear-gradient(120deg, #4CAF50 0%, #2196F3 100%);
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 24px 16px 32px 16px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(44,62,80,0.15);
            max-width: 900px;
            width: 95vw;
            margin: 32px auto 0 auto;
        }
        h1 {
            text-align: center;
            color: #2196F3;
            margin-bottom: 24px;
            font-weight: 700;
            font-size: 2rem;
        }
        .btn-input {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(90deg, #4CAF50 0%, #2196F3 100%);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 2px 8px rgba(44,62,80,0.08);
            transition: background 0.2s;
        }
        .btn-input:hover {
            background: linear-gradient(90deg, #2196F3 0%, #4CAF50 100%);
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            font-size: 0.97rem;
        }
        th, td {
            padding: 10px 8px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        th {
            background-color: #f8f9fa;
            font-weight: 700;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #e9ecef;
        }
        .btn-edit, .btn-delete {
            padding: 7px 14px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            font-weight: 600;
            font-size: 0.97rem;
            display: inline-block;
            margin: 2px 0;
        }
        .btn-edit {
            background-color: #2196F3;
        }
        .btn-delete {
            background-color: #f44336;
        }
        .btn-edit:hover {
            background-color: #1976D2;
        }
        .btn-delete:hover {
            background-color: #D32F2F;
        }
        .map-container {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(44,62,80,0.13);
            margin: 36px auto 0 auto;
            max-width: 900px;
            width: 97vw;
            padding: 28px 18px 28px 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        #map {
            height: 350px;
            width: 100%;
            max-width: 850px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(44,62,80,0.08);
        }
        @media (max-width: 600px) {
            .container {
                padding: 12px 2vw 18px 2vw;
                max-width: 100vw;
            }
            h1 {
                font-size: 1.3rem;
            }
            th, td {
                padding: 7px 4px;
                font-size: 0.92rem;
            }
            .btn-input {
                padding: 8px 12px;
                font-size: 0.95rem;
            }
            .btn-edit, .btn-delete {
                padding: 6px 10px;
                font-size: 0.92rem;
            }
            .map-container {
                padding: 8px 2vw;
            }
            #map {
                height: 220px;
                max-width: 98vw;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Kecamatan Sleman</h1>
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

        echo "<a href='input/index.html' class='btn-input'>+ Tambah Data Baru</a>";

        // Prepare array for JS markers
        $locations = array();
        echo '<div class="table-responsive">';
        if ($result->num_rows > 0) {
            echo "<table>
                    <tr>
                        <th>ID</th>
                        <th>Names</th>
                        <th>Longitude</th>
                        <th>Latitude</th>
                        <th>Luas</th>
                        <th>Jumlah Penduduk</th>
                        <th colspan='2'>Act</th>
                    </tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['names'] . "</td>
                        <td>" . $row['longitude'] . "</td>
                        <td>" . $row['latitude'] . "</td>
                        <td>" . $row['luas'] . "</td>
                        <td align='right'>" . $row['jml_pddk'] . "</td>
                        <td><a href='edit/index.php?id=".$row["id"]."' class='btn-edit'>Edit</a></td>
                        <td><a href='delete.php?id=".$row["id"]."' class='btn-delete' onclick='return confirm(\"Are you sure you want to delete this record?\");'>Delete</a></td>
                    </tr>";
                // Collect marker data
                $locations[] = array(
                    'name' => $row['names'],
                    'longitude' => $row['longitude'],
                    'latitude' => $row['latitude']
                );
            }
            echo "</table>";
        } else {
            echo "<div style='text-align:center; color:#888; font-size:1.1rem; margin:30px 0;'>No data found.</div>";
        }
        echo '</div>';
        $conn->close();
        // Output JS array
        echo "<script>var locations = " . json_encode($locations) . ";</script>";
        ?>
</div>
<div class="map-container">
    <h2 style="text-align:center; color:#2196F3; font-size:1.25rem; font-weight:700; margin-bottom:18px; margin-top:0;">Peta Lokasi Kecamatan Sleman</h2>
    <div id="map"></div>
</div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var map = L.map('map').setView([-7.797068, 110.370529], 12); // Yogyakarta
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    // Add markers from PHP
    if (typeof locations !== 'undefined' && Array.isArray(locations)) {
        locations.forEach(function(loc) {
            if (loc.latitude && loc.longitude) {
                var marker = L.marker([parseFloat(loc.latitude), parseFloat(loc.longitude)]).addTo(map);
                marker.bindPopup(loc.name);
            }
        });
    }
});
</script>
</body>
</html>