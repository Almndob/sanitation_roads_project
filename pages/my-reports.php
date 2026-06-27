<?php
require_once '../includes/config.php';
require_once '../includes/reports.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . '/login.php');
}

$user_id = getCurrentUserId();
$user_reports = getUserReports($user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reports - <?php echo SITE_NAME; ?></title>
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
                        <h1 style="color: var(--primary-color);">My Reports</h1>
                        <a href="submit-report.php" class="btn btn-primary">+ New Report</a>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <?php if (count($user_reports) > 0): ?>
                                <div style="overflow-x: auto;">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Type</th>
                                                <th>Description</th>
                                                <th>Location</th>
                                                <th>Status</th>
                                                <th>Priority</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($user_reports as $report): ?>
                                                <tr>
                                                    <td>#<?php echo $report['report_id']; ?></td>
                                                    <td><?php echo getIssueTypeIcon($report['issue_type']); ?> <?php echo $report['issue_type']; ?></td>
                                                    <td><?php echo substr($report['description'], 0, 40); ?>...</td>
                                                    <td>
                                                        <?php if ($report['location_address']): ?>
                                                            <small><?php echo substr($report['location_address'], 0, 30); ?>...</small>
                                                        <?php else: ?>
                                                            <small>📍 <?php echo round($report['location_lat'], 4); ?>, <?php echo round($report['location_lng'], 4); ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-<?php echo getStatusColor($report['status']); ?>">
                                                            <?php echo $report['status']; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($report['priority'] === 'High'): ?>
                                                            <span class="badge badge-danger">🔴 High</span>
                                                        <?php elseif ($report['priority'] === 'Medium'): ?>
                                                            <span class="badge badge-warning">🟡 Medium</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-info">🟢 Low</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo formatDate($report['created_at']); ?></td>
                                                    <td>
                                                        <a href="view-report.php?id=<?php echo $report['report_id']; ?>" class="btn btn-sm" style="background: var(--info-color); color: white; text-decoration: none;">View</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div style="text-align: center; padding: 3rem;">
                                    <p style="font-size: 1.2rem; color: #666;">You haven't submitted any reports yet.</p>
                                    <a href="submit-report.php" class="btn btn-primary" style="margin-top: 1rem;">Submit Your First Report</a>
                                </div>
                            <?php endif; ?>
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
