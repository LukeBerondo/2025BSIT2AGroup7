<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel = "stylesheet" href="assets/STYLE.css"/>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
</head>
<body>
    <?php require "views/nav.php"; ?>
<div class = "location-container">
    <div id="map"></div>
</div>


<?php require "views/logfoot.php"; ?>

</body>

<script>
let admintab = document.getElementById("adminonlytab1");
let admincheck = localStorage.getItem("loggedInUser"); 

if (admincheck !== "admin") {
    admintab.style.display = "none";
}

var map = L.map('map').setView([10.659111, 122.965306], 13);
let loggedInUser = localStorage.getItem("loggedInUser") || "Guest";
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);
var marker = L.marker([10.658917961477268, 122.96622346910014]).addTo(map);
marker.bindPopup(`<b>${loggedInUser}</b>(YOU)<br>Lot 34<br>100sqm`).openPopup();
var marker2 = L.marker([10.658808690998793, 122.9639036344096]).addTo(map);
marker2.bindPopup("<b>Kurt Satumbaga</b><br>Lot 36<br>100sqm").openPopup();
var marker3 = L.marker([10.65839466968183, 122.96560917139617]).addTo(map);
marker3.bindPopup("<b>Avril Dela Cruz</b><br>Lot 35<br>100sqm").openPopup();
var marker4 = L.marker([10.679305556, 122.96425]).addTo(map);
marker4.bindPopup("<b>Luke Berondo</b><br>Lot 40<br>100sqm").openPopup();
</script>


</html>
