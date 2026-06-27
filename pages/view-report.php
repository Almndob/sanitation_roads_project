<?php
require_once '../includes/config.php';
require_once '../includes/reports.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$report_id = sanitizeInput($_GET['id'] ?? '');
if (!$report_id) {
    redirect(SITE_URL . '/pages/my-reports.php');
}

$report = getReportById($report_id);
if (!$report) {
    redirect(SITE_URL . '/pages/my-reports.php');
}

// Check if user owns this report or is admin
if ($report['user_id'] != getCurrentUserId() && !isAdmin()) {
    redirect(SITE_URL . '/pages/my-reports.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report #<?php echo $report['report_id']; ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        #reportMap {
            width: 100%;
            height: 400px;
            border-radius: 8px;
            margin-bottom: 1rem;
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
                        <li><a href="submit-report.php">📋 Submit Report</a></li>
                        <li><a href="my-reports.php" class="active">📝 My Reports</a></li>
                        <li><a href="profile.php">👤 My Profile</a></li>
                        <li><a href="logout.php">🚪 Logout</a></li>
                    </ul>
                </aside>

                <!-- Main Content -->
                <section>
                    <div class="flex-between" style="margin-bottom: 2rem;">
                        <h1 style="color: var(--primary-color);">Report #<?php echo $report['report_id']; ?></h1>
                        <a href="my-reports.php" class="btn btn-secondary">← Back</a>
                    </div>

                    <div class="grid grid-2" style="gap: 2rem;">
                        <!-- Report Details -->
                        <div>
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Report Details</h2>
                                </div>
                                <div class="card-body">
                                    <div style="margin-bottom: 1.5rem;">
                                        <strong>Issue Type:</strong><br>
                                        <span style="font-size: 1.2rem;">
                                            <?php echo getIssueTypeIcon($report['issue_type']); ?> <?php echo $report['issue_type']; ?>
                                        </span>
                                    </div>

                                    <div style="margin-bottom: 1.5rem;">
                                        <strong>Status:</strong><br>
                                        <span class="badge badge-<?php echo getStatusColor($report['status']); ?>" style="font-size: 1rem; padding: 0.5rem 1rem;">
                                            <?php echo $report['status']; ?>
                                        </span>
                                    </div>

                                    <div style="margin-bottom: 1.5rem;">
                                        <strong>Priority:</strong><br>
                                        <?php if ($report['priority'] === 'High'): ?>
                                            <span class="badge badge-danger" style="font-size: 1rem; padding: 0.5rem 1rem;">🔴 High</span>
                                        <?php elseif ($report['priority'] === 'Medium'): ?>
                                            <span class="badge badge-warning" style="font-size: 1rem; padding: 0.5rem 1rem;">🟡 Medium</span>
                                        <?php else: ?>
                                            <span class="badge badge-info" style="font-size: 1rem; padding: 0.5rem 1rem;">🟢 Low</span>
                                        <?php endif; ?>
                                    </div>

                                    <div style="margin-bottom: 1.5rem;">
                                        <strong>Submitted By:</strong><br>
                                        <?php echo $report['user_name']; ?> (<?php echo $report['user_email']; ?>)
                                    </div>

                                    <div style="margin-bottom: 1.5rem;">
                                        <strong>Submitted Date:</strong><br>
                                        <?php echo formatDate($report['created_at']); ?>
                                    </div>

                                    <?php if ($report['resolved_at']): ?>
                                        <div style="margin-bottom: 1.5rem;">
                                            <strong>Resolved Date:</strong><br>
                                            <?php echo formatDate($report['resolved_at']); ?>
                                        </div>
                                    <?php endif; ?>

                                    <div style="margin-bottom: 1.5rem;">
                                        <strong>Phone:</strong><br>
                                        <?php echo $report['user_phone'] ?? 'N/A'; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Description and Image -->
                        <div>
                            <div class="card">
                                <div class="card-header">
                                    <h2 class="card-title">Description</h2>
                                </div>
                                <div class="card-body">
                                    <p style="line-height: 1.8; margin-bottom: 1.5rem;">
                                        <?php echo nl2br($report['description']); ?>
                                    </p>

                                    <?php if ($report['image']): ?>
                                        <div>
                                            <strong>Attached Image:</strong><br>
                                            <img src="<?php echo UPLOAD_URL . $report['image']; ?>" alt="Report Image" style="max-width: 100%; height: auto; border-radius: 8px; margin-top: 0.5rem;">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location Map -->
                   <!-- Location Map -->
                    <div class="card" style="margin-top: 2rem;">
                        <div class="card-header">
                            <h2 class="card-title">Location</h2>
                        </div>
                        <div class="card-body">
                            <!-- خريطة التقرير -->
                            <div id="reportMap" style="width: 100%; height: 400px;"></div>

                            <div style="margin-top: 1rem;">
                                <strong>Address:</strong><br>
                                <?php echo $report['location_address'] ?? 'N/A'; ?>
                            </div>
                            <div style="margin-top: 1rem;">
                                <strong>Coordinates:</strong><br>
                                Latitude: <?php echo $report['location_lat']; ?><br>
                                Longitude: <?php echo $report['location_lng']; ?>
                            </div>
                        </div>
                    </div>




                    <!-- Admin Notes (if available) -->
                    <?php if ($report['admin_notes']): ?>
                        <div class="card" style="margin-top: 2rem;">
                            <div class="card-header">
                                <h2 class="card-title">Admin Notes</h2>
                            </div>
                            <div class="card-body">
                                <p><?php echo nl2br($report['admin_notes']); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 <?php echo SITE_NAME; ?>. All rights reserved.</p>
    </footer>

    <!-- Google Maps API -->
     
    <script src="../assets/js/main.js"></script>
 <!-- إضافة Leaflet CSS و JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    // إنشاء الخريطة
    const lat = <?php echo $report['location_lat']; ?>;
    const lng = <?php echo $report['location_lng']; ?>;
    const map = L.map('reportMap').setView([lat, lng], 15);

    // إضافة طبقة الخرائط من OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // إضافة Marker على الموقع
    L.marker([lat, lng])
        .addTo(map)
        .bindPopup('<?php echo $report['issue_type']; ?>')
        .openPopup();
</script>


</body>
</html>
