<?php include("../includes/header.php"); // Shared layout and navigation ?>


<!-- Leaflet styles for map rendering. -->
<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>


<!-- Leaflet core JS. -->
<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
</script>

<div class="container" style="text-align:center;">

    <h1>UEL College</h1>
    <p>Welcome to the official university portal.</p>

    <img
        src="../pictures/pexels-pixabay-159490.jpg"
        alt="University Campus"
        style="
            width:100%;
            max-width:700px;
            margin:20px auto;
            display:block;
            border-radius:10px;
        "
    >

    
    <div style="margin-top:25px;">
        <!-- Primary navigation to auth flows. -->
        <a href="../auth/login.php" class="button">Login</a>
        <a href="../auth/register.php" class="button">Register</a>
    </div>

    <div style="margin-top:40px;">
        <h2>Our Campus Location</h2>
        <p>
            The university campus is located in the center of Athens,
            providing easy access for students and staff.
        </p>
    </div>

    
    <!-- Leaflet map placeholder. -->
    <div id="map" style="height:400px; margin-top:20px; border-radius:10px;"></div>

</div>

<script>
    // Initialize the map centered on campus coordinates.
    var map = L.map('map').setView(
        [37.9892643007031, 23.730297117734118],
        15
    );

    // Load OpenStreetMap tiles and set a default marker.
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    L.marker([37.98929812339743, 23.7302649312272])
        .addTo(map)
        .bindPopup('University Campus')
        .openPopup();
</script>

<style>
    a.button {
        display: inline-block;
        margin: 10px;
        padding: 12px 30px;
        background: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: bold;
    }

    a.button:hover {
        background: #0056b3;
    }
</style>

<?php include("../includes/footer.php"); ?>
