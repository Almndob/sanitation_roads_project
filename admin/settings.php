<?php
require_once '../includes/config.php';

// Check if user is admin
if (!isAdmin()) {
    redirect(SITE_URL . '/index.php');
}

$error = '';
$success = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = sanitizeInput($_POST['site_name'] ?? '');
    $site_email = sanitizeInput($_POST['site_email'] ?? '');
    $map_center_lat = sanitizeInput($_POST['map_center_lat'] ?? '');
    $map_center_lng = sanitizeInput($_POST['map_center_lng'] ?? '');
    $map_zoom = sanitizeInput($_POST['map_zoom'] ?? '');

    // Update settings
    $query = "UPDATE system_settings SET setting_value = ? WHERE setting_key = ?";
    $stmt = $conn->prepare($query);

    $settings = [
        'site_name' => $site_name,
        'site_email' => $site_email,
        'map_center_lat' => $map_center_lat,
        'map_center_lng' => $map_center_lng,
        'map_zoom' => $map_zoom
    ];

    foreach ($settings as $key => $value) {
        $stmt->bind_param("ss", $value, $key);
        if (!$stmt->execute()) {
            $error = 'Failed to update settings';
            break;
        }
    }

    if (!$error) {
        $success = 'Settings updated successfully';
    }
}

// Get current settings
$query = "SELECT setting_key, setting_value FROM system_settings";
$result = $conn->query($query);
$settings = [];
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="navbar">
            <a href="../index.php" class="logo">
                <span>🛣️</span> <?php echo SITE_NAME; ?>
            </a>
            <nav class="nav-links">
                <li><a href="../index.php">Home</a></li>
                <li><a href="dashboard.php">Admin Dashboard</a></li>
                <li class="user-menu">
                    <button class="user-menu-btn">👤 <?php echo $_SESSION['user_name']; ?> (Admin)</button>
                    <div class="dropdown-menu">
                        <a href="profile.php">My Profile</a>
                        <a href="../pages/logout.php">Logout</a>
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
                    <h3 style="margin-bottom: 1rem; color: var(--primary-color);">Admin Menu</h3>
                    <ul class="sidebar-menu">
                        <li><a href="dashboard.php">📊 Dashboard</a></li>
                        <li><a href="manage-reports.php">📋 Manage Reports</a></li>
                        <li><a href="manage-users.php">👥 Manage Users</a></li>
                        <li><a href="settings.php" class="active">⚙️ Settings</a></li>
                        <li><a href="../pages/logout.php">🚪 Logout</a></li>
                    </ul>
                </aside>

                <!-- Main Content -->
                <section>
                    <div class="flex-between" style="margin-bottom: 2rem;">
                        <h1 style="color: var(--primary-color);">System Settings</h1>
                        <a href="dashboard.php" class="btn btn-secondary">← Back</a>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <!-- General Settings -->
                    <div class="card" style="margin-bottom: 2rem;">
                        <div class="card-header">
                            <h2 class="card-title">General Settings</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label for="site_name">Site Name</label>
                                    <input type="text" id="site_name" name="site_name" value="<?php echo $settings['site_name'] ?? SITE_NAME; ?>" required>
                                </div>

                                <div class="form-group">
                                    <label for="site_email">Site Email</label>
                                    <input type="email" id="site_email" name="site_email" value="<?php echo $settings['site_email'] ?? ''; ?>" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Save Settings</button>
                            </form>
                        </div>
                    </div>

                    <!-- Map Settings -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Map Settings</h2>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="grid grid-2" style="gap: 1rem;">
                                    <div class="form-group">
                                        <label for="map_center_lat">Default Map Center Latitude</label>
                                        <input type="number" id="map_center_lat" name="map_center_lat" step="0.0000001" value="<?php echo $settings['map_center_lat'] ?? '40.7128'; ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="map_center_lng">Default Map Center Longitude</label>
                                        <input type="number" id="map_center_lng" name="map_center_lng" step="0.0000001" value="<?php echo $settings['map_center_lng'] ?? '-74.0060'; ?>" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="map_zoom">Default Map Zoom Level</label>
                                    <input type="number" id="map_zoom" name="map_zoom" min="1" max="20" value="<?php echo $settings['map_zoom'] ?? '12'; ?>" required>
                                </div>

                                <button type="submit" class="btn btn-primary">Save Settings</button>
                            </form>
                        </div>
                    </div>

                    <!-- System Information -->
                    <div class="card" style="margin-top: 2rem;">
                        <div class="card-header">
                            <h2 class="card-title">System Information</h2>
                        </div>
                        <div class="card-body">
                            <table>
                                <tr>
                                    <td><strong>System Name:</strong></td>
                                    <td><?php echo SITE_NAME; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Site URL:</strong></td>
                                    <td><?php echo SITE_URL; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>PHP Version:</strong></td>
                                    <td><?php echo phpversion(); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Database:</strong></td>
                                    <td><?php echo DB_NAME; ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Server:</strong></td>
                                    <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 <?php echo SITE_NAME; ?>. All rights reserved.</p>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>
