<?php
require_once '../includes/config.php';
require_once '../includes/reports.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$user_id = getCurrentUserId();
$error = '';
$success = '';

// Handle report submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issue_type = sanitizeInput($_POST['issue_type'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $location_lat = sanitizeInput($_POST['location_lat'] ?? '');
    $location_lng = sanitizeInput($_POST['location_lng'] ?? '');
    $location_address = sanitizeInput($_POST['location_address'] ?? '');
    $image_file = $_FILES['image'] ?? null;

    if (empty($issue_type) || empty($description) || empty($location_lat) || empty($location_lng)) {
        $error = 'Please fill in all required fields and select a location on the map';
    } else {
        $result = createReport($user_id, $issue_type, $description, $location_lat, $location_lng, $location_address, $image_file);
        if ($result['success']) {
            $success = $result['message'];
            // Redirect after 2 seconds
            header("refresh:2;url=" . SITE_URL . "/pages/view-report.php?id=" . $result['report_id']);
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Report - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        #map {
            width: 100%;
            height: 400px;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .image-preview {
            max-width: 200px;
            max-height: 200px;
            margin-top: 0.5rem;
            border-radius: 4px;
            display: none;
        }
    </style>
</head>
<body>
    <header>
        <div class="navbar">
            <a href="../index.php" class="logo">
                <span>🛣️</span> <?php echo SITE_NAME; ?>
            </a>
            <nav class="nav-links">
                <li><a href="../index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li class="user-menu">
                    <button class="user-menu-btn">👤 <?php echo $_SESSION['user_name']; ?></button>
                    <div class="dropdown-menu">
                        <a href="profile.php">My Profile</a>
                        <a href="my-reports.php">My Reports</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </li>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="sidebar-layout">
                <!-- Sidebar -->
                <aside class="sidebar">
                    <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Menu</h3>
                    <ul class="sidebar-menu">
                        <li><a href="dashboard.php">📊 Dashboard</a></li>
                        <li><a href="submit-report.php" class="active">📋 Submit Report</a></li>
                        <li><a href="my-reports.php">📝 My Reports</a></li>
                        <li><a href="profile.php">👤 My Profile</a></li>
                        <li><a href="logout.php">🚪 Logout</a></li>
                    </ul>
                </aside>

                <!-- Main Content -->
                <section>
                    <h1 style="margin-bottom: 2rem; color: var(--primary-color);">Submit New Report</h1>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data" data-validate="true">
                                <div class="form-group">
                                    <label for="issue_type">Issue Type *</label>
                                    <select id="issue_type" name="issue_type" required>
                                        <option value="">Select an issue type</option>
                                        <option value="Sanitation">🧹 Sanitation</option>
                                        <option value="Lighting">💡 Lighting</option>
                                        <option value="Roads">🛣️ Roads</option>
                                        <option value="Other">📋 Other</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description *</label>
                                    <textarea id="description" name="description" required placeholder="Describe the issue in detail..."></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Select Location on Map </label>
                                    <p style="color: #666; font-size: 0.9rem; margin-bottom: 0.5rem;">Click on the map to select the location of the issue</p>
                                    <div id="map" style="width: 100%; height: 400px; border-radius: 8px; margin-bottom: 1rem;"></div>
                                </div>


                                <div class="form-group">
                                    <label for="location_address">Location Address</label>
                                    <input type="text" id="location_address" name="location_address" readonly>
                                </div>

                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                    <div class="form-group">
                                        <label for="location_lat">Latitude *</label>
                                        <input type="number" id="location_lat" name="location_lat" step="0.0000001" required readonly>
                                    </div>

                                    <div class="form-group">
                                        <label for="location_lng">Longitude *</label>
                                        <input type="number" id="location_lng" name="location_lng" step="0.0000001" required readonly>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="image">Upload Image (Optional)</label>
                                    <input type="file" id="image" name="image" accept="image/*">
                                    <img id="imagePreview" class="image-preview" alt="Image Preview">
                                </div>

                                <button type="submit" class="btn btn-primary btn-block">Submit Report</button>
                                <a href="dashboard.php" class="btn btn-secondary btn-block" style="margin-top: 0.5rem; text-decoration: none;">Cancel</a>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 <?php echo SITE_NAME; ?>. All rights reserved.</p>
    </footer>

    <!-- Leaflet JS -->
     <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
     <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
     <script src="../assets/js/main.js"></script>
    <script>
     document.addEventListener('DOMContentLoaded', function() {

    // إعداد الخريطة على حائل
    const defaultLat = 27.5213;
    const defaultLng = 41.6906;

    const map = L.map('map').setView([defaultLat, defaultLng], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([defaultLat, defaultLng]).addTo(map);

    // تحديث حقول النموذج عند الضغط على الخريطة
    map.on('click', function(e) {
        const { lat, lng } = e.latlng;

        marker.setLatLng([lat, lng]);

        document.getElementById('location_lat').value = lat.toFixed(7);
        document.getElementById('location_lng').value = lng.toFixed(7);
        document.getElementById('location_address').value = 'Hail, Saudi Arabia';
    });

    handleImagePreview('image', 'imagePreview');
});
</script>
</body>
</html>
