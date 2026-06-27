<?php
require_once '../includes/config.php';
require_once '../includes/reports.php';
require_once '../includes/users.php';

// Check if user is admin
if (!isAdmin()) {
    redirect(SITE_URL . '/index.php');
}

$stats = getDashboardStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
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
                        <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
                        <li><a href="manage-reports.php">📋 Manage Reports</a></li>
                        <li><a href="manage-users.php">👥 Manage Users</a></li>
                        <li><a href="settings.php">⚙️ Settings</a></li>
                        <li><a href="../pages/logout.php">🚪 Logout</a></li>
                    </ul>
                </aside>

                <!-- Main Content -->
                <section>
                    <h1 style="margin-bottom: 2rem; color: var(--primary-color);">Admin Dashboard</h1>

                    <!-- Statistics Cards -->
                    <div class="grid grid-4" style="margin-bottom: 2rem;">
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
                            <p>Total Users</p>
                        </div>
                    </div>

                    <!-- Reports by Status -->
                    <div class="grid grid-2" style="margin-bottom: 2rem;">
                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Reports by Status</h2>
                            </div>
                            <div class="card-body">
                                <ul style="list-style: none;">
                                    <?php foreach ($stats['by_status'] as $status => $count): ?>
                                        <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                                            <div class="flex-between">
                                                <strong><?php echo $status; ?></strong>
                                                <span class="badge badge-<?php echo getStatusColor($status); ?>"><?php echo $count; ?></span>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h2 class="card-title">Reports by Type</h2>
                            </div>
                            <div class="card-body">
                                <ul style="list-style: none;">
                                    <?php foreach ($stats['by_type'] as $type => $count): ?>
                                        <li style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                                            <div class="flex-between">
                                                <strong><?php echo getIssueTypeIcon($type); ?> <?php echo $type; ?></strong>
                                                <span class="badge badge-info"><?php echo $count; ?></span>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Reports -->
                    <div class="card">
                        <div class="card-header">
                            <div class="flex-between">
                                <h2 class="card-title">Recent Reports</h2>
                                <a href="manage-reports.php" class="btn btn-primary btn-sm">View All</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div style="overflow-x: auto;">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Type</th>
                                            <th>Submitted By</th>
                                            <th>Status</th>
                                            <th>Priority</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($stats['recent_reports'] as $report): ?>
                                            <tr>
                                                <td>#<?php echo $report['report_id']; ?></td>
                                                <td><?php echo getIssueTypeIcon($report['issue_type']); ?> <?php echo $report['issue_type']; ?></td>
                                                <td><?php echo $report['name']; ?></td>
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
                                                    <a href="manage-reports.php?id=<?php echo $report['report_id']; ?>" class="btn btn-sm" style="background: var(--info-color); color: white; text-decoration: none;">Edit</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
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
