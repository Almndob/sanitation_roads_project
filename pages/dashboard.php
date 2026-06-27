<?php
require_once '../includes/config.php';
require_once '../includes/reports.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

// Prevent admin access
if (isAdmin()) {
    redirect(SITE_URL . '/admin/dashboard.php');
}

$user_id = getCurrentUserId();
$user_reports = getUserReports($user_id);
$stats = getDashboardStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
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
                        <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
                        <li><a href="submit-report.php">📋 Submit Report</a></li>
                        <li><a href="my-reports.php">📝 My Reports</a></li>
                        <li><a href="profile.php">👤 My Profile</a></li>
                        <li><a href="logout.php">🚪 Logout</a></li>
                    </ul>
                </aside>

                <!-- Main Content -->
                <section>
                    <h1 style="margin-bottom: 2rem; color: var(--primary-color);">Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>

                    <!-- Quick Stats -->
                    <div class="grid grid-3" style="margin-bottom: 2rem;">
                        <div class="stat-card">
                            <h3><?php echo count($user_reports); ?></h3>
                            <p>Your Reports</p>
                        </div>
                        <div class="stat-card">
                            <h3><?php echo $stats['total_reports']; ?></h3>
                            <p>Total Reports</p>
                        </div>
                        <div class="stat-card">
                            <h3><?php echo $stats['by_status']['Resolved'] ?? 0; ?></h3>
                            <p>Resolved Issues</p>
                        </div>
                    </div>

                    <!-- Your Recent Reports -->
                    <div class="card">
                        <div class="card-header">
                            <div class="flex-between">
                                <h2 class="card-title">Your Recent Reports</h2>
                                <a href="submit-report.php" class="btn btn-primary btn-sm">+ New Report</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (count($user_reports) > 0): ?>
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Type</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($user_reports, 0, 5) as $report): ?>
                                            <tr>
                                                <td>#<?php echo $report['report_id']; ?></td>
                                                <td><?php echo getIssueTypeIcon($report['issue_type']); ?> <?php echo $report['issue_type']; ?></td>
                                                <td><?php echo substr($report['description'], 0, 30); ?>...</td>
                                                <td>
                                                    <span class="badge badge-<?php echo getStatusColor($report['status']); ?>">
                                                        <?php echo $report['status']; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo formatDate($report['created_at']); ?></td>
                                                <td>
                                                    <a href="view-report.php?id=<?php echo $report['report_id']; ?>" class="btn btn-sm" style="background: var(--info-color); color: white; text-decoration: none;">View</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <p style="text-align: center; margin-top: 1rem;">
                                    <a href="my-reports.php">View all your reports →</a>
                                </p>
                            <?php else: ?>
                                <p style="text-align: center; padding: 2rem; color: #666;">
                                    You haven't submitted any reports yet. <a href="submit-report.php">Submit your first report</a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- System Statistics -->
                    <div class="card" style="margin-top: 2rem;">
                        <div class="card-header">
                            <h2 class="card-title">System Statistics</h2>
                        </div>
                        <div class="card-body">
                            <div class="grid grid-4">
                                <div>
                                    <h3 style="color: var(--primary-color);">Reports by Status</h3>
                                    <ul style="list-style: none;">
                                        <?php foreach ($stats['by_status'] as $status => $count): ?>
                                            <li style="padding: 0.5rem 0;">
                                                <strong><?php echo $status; ?>:</strong> <?php echo $count; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div>
                                    <h3 style="color: var(--primary-color);">Reports by Type</h3>
                                    <ul style="list-style: none;">
                                        <?php foreach ($stats['by_type'] as $type => $count): ?>
                                            <li style="padding: 0.5rem 0;">
                                                <strong><?php echo getIssueTypeIcon($type); ?> <?php echo $type; ?>:</strong> <?php echo $count; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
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
