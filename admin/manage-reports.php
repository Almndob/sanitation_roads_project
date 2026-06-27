<?php
require_once '../includes/config.php';
require_once '../includes/reports.php';

// Check if user is admin
if (!isAdmin()) {
    redirect(SITE_URL . '/index.php');
}

$error = '';
$success = '';
$report_id = sanitizeInput($_GET['id'] ?? '');
$report = null;

// Handle report update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $report_id = sanitizeInput($_POST['report_id'] ?? '');

    if ($action === 'update_status') {
        $status = sanitizeInput($_POST['status'] ?? '');
        $admin_notes = sanitizeInput($_POST['admin_notes'] ?? '');
        $result = updateReportStatus($report_id, $status, $admin_notes);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'update_priority') {
        $priority = sanitizeInput($_POST['priority'] ?? '');
        $result = updateReportPriority($report_id, $priority);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'delete') {
        if (confirmDelete()) {
            $result = deleteReport($report_id);
            if ($result['success']) {
                $success = $result['message'];
                redirect(SITE_URL . '/admin/manage-reports.php');
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Get report details if editing
if ($report_id) {
    $report = getReportById($report_id);
}

// Get all reports
$all_reports = getAllReports(100, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports - <?php echo SITE_NAME; ?></title>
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
                        <li><a href="manage-reports.php" class="active">📋 Manage Reports</a></li>
                        <li><a href="manage-users.php">👥 Manage Users</a></li>
                        <li><a href="settings.php">⚙️ Settings</a></li>
                        <li><a href="../pages/logout.php">🚪 Logout</a></li>
                    </ul>
                </aside>

                <!-- Main Content -->
                <section>
                    <div class="flex-between" style="margin-bottom: 2rem;">
                        <h1 style="color: var(--primary-color);">Manage Reports</h1>
                        <a href="dashboard.php" class="btn btn-secondary">← Back</a>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <?php if ($report): ?>
                        <!-- Edit Report Form -->
                        <div class="card" style="margin-bottom: 2rem;">
                            <div class="card-header">
                                <h2 class="card-title">Edit Report #<?php echo $report['report_id']; ?></h2>
                            </div>
                            <div class="card-body">
                                <div class="grid grid-2" style="gap: 2rem;">
                                    <div>
                                        <strong>Report Details:</strong>
                                        <p><strong>Type:</strong> <?php echo getIssueTypeIcon($report['issue_type']); ?> <?php echo $report['issue_type']; ?></p>
                                        <p><strong>Description:</strong> <?php echo substr($report['description'], 0, 100); ?>...</p>
                                        <p><strong>Submitted By:</strong> <?php echo $report['user_name']; ?></p>
                                        <p><strong>Date:</strong> <?php echo formatDate($report['created_at']); ?></p>
                                        <?php if ($report['image']): ?>
                                            <p><strong>Image:</strong><br>
                                                <img src="<?php echo UPLOAD_URL . $report['image']; ?>" alt="Report Image" style="max-width: 200px; border-radius: 4px;">
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <div>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="report_id" value="<?php echo $report['report_id']; ?>">

                                            <div class="form-group">
                                                <label for="status">Status</label>
                                                <select id="status" name="status">
                                                    <option value="Under Review" <?php echo $report['status'] === 'Under Review' ? 'selected' : ''; ?>>Under Review</option>
                                                    <option value="In Progress" <?php echo $report['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                                    <option value="Resolved" <?php echo $report['status'] === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                                                    <option value="Rejected" <?php echo $report['status'] === 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="priority">Priority</label>
                                                <select id="priority" name="priority">
                                                    <option value="Low" <?php echo $report['priority'] === 'Low' ? 'selected' : ''; ?>>🟢 Low</option>
                                                    <option value="Medium" <?php echo $report['priority'] === 'Medium' ? 'selected' : ''; ?>>🟡 Medium</option>
                                                    <option value="High" <?php echo $report['priority'] === 'High' ? 'selected' : ''; ?>>🔴 High</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="admin_notes">Admin Notes</label>
                                                <textarea id="admin_notes" name="admin_notes"><?php echo $report['admin_notes'] ?? ''; ?></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-primary btn-block">Update Report</button>
                                        </form>

                                        <form method="POST" style="margin-top: 0.5rem;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="report_id" value="<?php echo $report['report_id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Are you sure you want to delete this report?');">Delete Report</button>
                                        </form>

                                        <a href="manage-reports.php" class="btn btn-secondary btn-block" style="margin-top: 0.5rem; text-decoration: none;">Clear Selection</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Reports List -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">All Reports</h2>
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
                                        <?php foreach ($all_reports as $rep): ?>
                                            <tr>
                                                <td>#<?php echo $rep['report_id']; ?></td>
                                                <td><?php echo getIssueTypeIcon($rep['issue_type']); ?> <?php echo $rep['issue_type']; ?></td>
                                                <td><?php echo $rep['user_name']; ?></td>
                                                <td>
                                                    <span class="badge badge-<?php echo getStatusColor($rep['status']); ?>">
                                                        <?php echo $rep['status']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($rep['priority'] === 'High'): ?>
                                                        <span class="badge badge-danger">🔴 High</span>
                                                    <?php elseif ($rep['priority'] === 'Medium'): ?>
                                                        <span class="badge badge-warning">🟡 Medium</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-info">🟢 Low</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo formatDate($rep['created_at']); ?></td>
                                                <td>
                                                    <a href="manage-reports.php?id=<?php echo $rep['report_id']; ?>" class="btn btn-sm" style="background: var(--info-color); color: white; text-decoration: none;">Edit</a>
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
