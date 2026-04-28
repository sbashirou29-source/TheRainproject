<?php

require_once 'confi.php';

// // Database connection
// $conn = new mysqli('localhost', 'root', '', 'hfinder');
// $admin_id = $_SESSION['admin_id'];
// $query = $conn->prepare("SELECT * FROM admins WHERE id = ?");
// $query->bind_param('i', $admin_id);
// $query->execute();
// $admin = $query->get_result()->fetch_assoc();

// Approximate lat lng for office locations
$locations = [
    'Northwest' => [5.9631, 10.1591], // Bamenda
    'Centre' => [3.8667, 11.5167], // Yaoundé
    'Littoral' => [4.05, 9.7], // Douala
    'West' => [5.4667, 10.4167], // Bafoussam
    'Southwest' => [4.1667, 9.2333], // Buea
    'North' => [9.3, 13.3833], // Garoua
    'South' => [2.9, 11.15], // Ebolowa
    'East' => [4.5833, 13.6833], // Bertoua
    'Far North' => [10.6167, 14.3167], // Maroua
    'Adamawa' => [7.3167, 13.5833], // Ngaoundéré
];

$office_lat = $locations[$admin['region']][0] ?? 5.9631;
$office_lng = $locations[$admin['region']][1] ?? 10.1591;

// Super Admin fixed marker (Bamenda)
$super_admin_lat = 5.9631;
$super_admin_lng = 10.1591;
?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4"><i class="fas fa-map"></i> Map Section</h2>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-danger rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                <span>Super Admin Office (Bamenda)</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-primary rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                <span>Your Office Location</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="bg-info rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                <span>Live GPS Location</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Map Legend:</strong> Red marker shows Super Admin office, Blue marker shows your office, and Blue dot shows your current GPS location.
                            </div>
                        </div>
                    </div>

                    <div id="map" style="height: 500px; border-radius: 10px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize map centered on Cameroon
    var map = L.map('map').setView([7.3697, 12.3547], 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Super Admin fixed marker (Bamenda) - RED
    var superAdminMarker = L.marker([<?php echo $super_admin_lat; ?>, <?php echo $super_admin_lng; ?>], {
        icon: L.divIcon({
            className: 'custom-marker',
            html: '<div style="background-color: #dc3545; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        })
    }).addTo(map)
    .bindPopup('<strong>Super Admin Office</strong><br>Bamenda, Northwest Region<br>Headquarters');

    // Admin office marker - BLUE
    var adminMarker = L.marker([<?php echo $office_lat; ?>, <?php echo $office_lng; ?>], {
        icon: L.divIcon({
            className: 'custom-marker',
            html: '<div style="background-color: #0d6efd; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);"></div>',
            iconSize: [20, 20],
            iconAnchor: [10, 10]
        })
    }).addTo(map)
    .bindPopup('<strong><?php echo htmlspecialchars($admin['name']); ?></strong><br><?php echo htmlspecialchars($admin['office_location']); ?><br><?php echo htmlspecialchars($admin['region']); ?> Region');

    // Live GPS location - BLUE DOT
    var liveLocationMarker = null;

    function updateLiveLocation(position) {
        var lat = position.coords.latitude;
        var lng = position.coords.longitude;

        // Remove previous live location marker
        if (liveLocationMarker) {
            map.removeLayer(liveLocationMarker);
        }

        // Add new live location marker
        liveLocationMarker = L.circleMarker([lat, lng], {
            color: '#0dcaf0',
            fillColor: '#0dcaf0',
            fillOpacity: 0.8,
            radius: 10,
            weight: 3
        }).addTo(map)
        .bindPopup('<strong>Your Live Location</strong><br>Lat: ' + lat.toFixed(4) + '<br>Lng: ' + lng.toFixed(4));

        // Optionally center map on live location
        // map.setView([lat, lng], 13);
    }

    function handleLocationError(error) {
        console.log('Error getting location:', error);
        alert('Unable to get your location. Please enable GPS and refresh the page.');
    }

    // Get live location
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(updateLiveLocation, handleLocationError, {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 300000
        });

        // Update location every 30 seconds
        setInterval(function() {
            navigator.geolocation.getCurrentPosition(updateLiveLocation, handleLocationError, {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 300000
            });
        }, 30000);
    } else {
        alert('Geolocation is not supported by this browser.');
    }

    // Fit map to show all markers
    var group = new L.featureGroup([superAdminMarker, adminMarker]);
    if (liveLocationMarker) {
        group.addLayer(liveLocationMarker);
    }
    map.fitBounds(group.getBounds().pad(0.1));
</script>

<style>
.custom-marker {
    background: transparent !important;
    border: none !important;
}
</style>
