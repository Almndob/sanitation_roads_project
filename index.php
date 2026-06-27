<?php
require_once 'includes/config.php';
require_once 'includes/reports.php';

// Get recent reports
$recent_reports = getAllReports(6, 0);
$stats = getDashboardStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="navbar">
            <a href="index.php" class="logo">
                <span>🛣️</span> <?php echo SITE_NAME; ?>
            </a>
            <nav class="nav-links">
                <li><a href="index.php">Home</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="<?php echo isAdmin() ? 'admin/dashboard.php' : 'pages/dashboard.php'; ?>">Dashboard</a></li>
                    <li class="user-menu">
                        <button class="user-menu-btn">👤 <?php echo $_SESSION['user_name']; ?></button>
                        <div class="dropdown-menu">
                            <a href="pages/profile.php">My Profile</a>
                            <a href="pages/my-reports.php">My Reports</a>
                            <a href="pages/logout.php">Logout</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <!-- Hero Section -->
            <section style="text-align: center; padding: 3rem 0; background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%); color: white; border-radius: 8px; margin-bottom: 3rem;">
                <h1 style="font-size: 2.5rem; margin-bottom: 1rem;">Report Issues in Your City</h1>
                <p style="font-size: 1.1rem; margin-bottom: 2rem;">Help us improve sanitation and road conditions by reporting issues in your area</p>
                <?php if (isLoggedIn()): ?>
                    <a href="pages/submit-report.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">📋 Submit New Report</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">🔐 Login to Report</a>
                <?php endif; ?>
            </section>

            <!-- Statistics Section -->
            <section style="margin-bottom: 3rem;">
                <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">System Statistics</h2>
                <div class="grid grid-4">
                    <div class="stat-card">
                        <h3><?php echo $stats['total_reports']; ?></h3>
                        <p>Total Reports</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $stats['by_status']['Resolved'] ?? 0; ?></h3>
                        <p>Resolved</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $stats['by_status']['In Progress'] ?? 0; ?></h3>
                        <p>In Progress</p>
                    </div>
                    <div class="stat-card">
                        <h3><?php echo $stats['total_users']; ?></h3>
                        <p>Active Users</p>
                    </div>
                </div>
            </section>

            <!-- Recent Reports Section -->
            <section>
                <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">Recent Reports</h2>
                <div class="grid grid-3">
                    <?php foreach ($recent_reports as $report): ?>
                        <div class="report-card">
                            <?php if ($report['image']): ?>
                                <img src="<?php echo UPLOAD_URL . $report['image']; ?>" alt="Report Image" class="report-image">
                            <?php else: ?>
                                <div class="report-image" style="display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                                    <?php echo getIssueTypeIcon($report['issue_type']); ?>
                                </div>
                            <?php endif; ?>
                            <div class="report-content">
                                <div class="report-type"><?php echo getIssueTypeIcon($report['issue_type']); ?> <?php echo $report['issue_type']; ?></div>
                                <h3 style="margin: 0.5rem 0; color: var(--primary-color);"><?php echo substr($report['description'], 0, 50); ?>...</h3>
                                <p style="color: #666; font-size: 0.9rem; margin: 0.5rem 0;"><?php echo formatDate($report['created_at']); ?></p>
                                <div class="report-status">
                                    <span class="badge badge-<?php echo getStatusColor($report['status']); ?>">
                                        <?php echo $report['status']; ?>
                                    </span>
                                </div>
                                <p style="color: #666; font-size: 0.9rem; margin: 0;">
                                    Reported by: <strong><?php echo $report['user_name']; ?></strong>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Issue Types Section -->
            <section style="margin-top: 3rem; padding: 2rem; background: white; border-radius: 8px; box-shadow: var(--shadow);">
                <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">Report Categories</h2>
                <div class="grid grid-4">
                    <div style="text-align: center; padding: 1.5rem;">
                        <div style="font-size: 3rem; margin-bottom: 0.5rem;">🧹</div>
                        <h3 style="color: var(--primary-color);">Sanitation</h3>
                        <p>Report garbage, waste, or cleanliness issues</p>
                    </div>
                    <div style="text-align: center; padding: 1.5rem;">
                        <div style="font-size: 3rem; margin-bottom: 0.5rem;">💡</div>
                        <h3 style="color: var(--primary-color);">Lighting</h3>
                        <p>Report broken or missing street lights</p>
                    </div>
                    <div style="text-align: center; padding: 1.5rem;">
                        <div style="font-size: 3rem; margin-bottom: 0.5rem;">🛣️</div>
                        <h3 style="color: var(--primary-color);">Roads</h3>
                        <p>Report potholes, cracks, or road damage</p>
                    </div>
                    <div style="text-align: center; padding: 1.5rem;">
                        <div style="font-size: 3rem; margin-bottom: 0.5rem;">📋</div>
                        <h3 style="color: var(--primary-color);">Other</h3>
                        <p>Report any other issues or concerns</p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 <?php echo SITE_NAME; ?>. All rights reserved.</p>
        <p>Helping communities maintain clean and safe cities</p>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
