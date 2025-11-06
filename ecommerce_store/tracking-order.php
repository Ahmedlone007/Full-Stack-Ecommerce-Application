<?php
// Assuming the user's address is stored in the session
session_start();
$_SESSION['user_address'] = "Address: 85 Street 1, H-8/1 H 8/1 H-8, Islamabad, Islamabad Capital Territory 44000"; // Example address

$address = $_SESSION['user_address'];
$apiKey = "644fedce3f91480a9776d131251dbdb3"; // Replace with your OpenCage API key
$apiUrl = "https://api.opencagedata.com/geocode/v1/json?q=" . urlencode($address) . "&key=" . $apiKey;

$response = file_get_contents($apiUrl);
$json = json_decode($response, true);

$lat = $json['results'][0]['geometry']['lat'];
$lng = $json['results'][0]['geometry']['lng'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaflet Map with Bootstrap</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
    <style>
        #map {
            height: 500px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-center">User Location Map</h1>
        <div id="map"></div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fetch latitude and longitude from PHP variables
            var userLat = <?php echo json_encode($lat); ?>;
            var userLng = <?php echo json_encode($lng); ?>;

            // Initialize the map
            var map = L.map('map').setView([userLat, userLng], 13);

            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Add a marker for the user's address
            var userMarker = L.marker([userLat, userLng]).addTo(map)
                .bindPopup('User Address')
                .openPopup();

            // Geolocation: Get the current location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    var currentLat = position.coords.latitude;
                    var currentLng = position.coords.longitude;

                    // Add a marker for the current location
                    var currentMarker = L.marker([currentLat, currentLng]).addTo(map)
                        .bindPopup('Your Current Location')
                        .openPopup();

                    // Zoom the map to show both points
                    var bounds = L.latLngBounds([
                        [userLat, userLng],
                        [currentLat, currentLng]
                    ]);
                    map.fitBounds(bounds);
                });
            } else {
                alert("Geolocation is not supported by this browser.");
            }
        });
    </script>
</body>
</html>
