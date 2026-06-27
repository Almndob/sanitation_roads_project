<?php
require_once '../includes/config.php';
require_once '../includes/users.php';

// Check if user is admin
if (!isAdmin()) {
    redirect(SITE_URL . '/index.php');
}

$error = '';
$success = '';
$user_id = sanitizeInput($_GET['id'] ?? '');
$user = null;

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $user_id = sanitizeInput($_POST['user_id'] ?? '');

    if ($action === 'update') {
        $name = sanitizeInput($_POST['name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $phone = sanitizeInput($_POST['phone'] ?? '');
        $city = sanitizeInput($_POST['city'] ?? '');
        $role = sanitizeInput($_POST['role'] ?? 'citizen');

        $result = updateUser($user_id, $name, $email, $phone, $city, $role);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'deactivate') {
        $result = deactivateUser($user_id);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'activate') {
        $result = activateUser($user_id);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    } elseif ($action === 'delete') {
        if (confirmDelete()) {
            $result = deleteUser($user_id);
            if ($result['success']) {
                $success = $result['message'];
                redirect(SITE_URL . '/admin/manage-users.php');
            } else {
                $error = $result['message'];
            }
        }
    }
}

// Get user details if editing
if ($user_id) {
    $user = getUserById($user_id);
}

// Get all users
$all_users = getAllUsers(100, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - <?php echo SITE_NAME; ?></title>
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
                        <li><a href="manage-users.php" class="active">👥 Manage Users</a></li>
                        <li><a href="settings.php">⚙️ Settings</a></li>
                        <li><a href="../pages/logout.php">🚪 Logout</a></li>
                    </ul>
                </aside>

                <!-- Main Content -->
                <section>
                    <div class="flex-between" style="margin-bottom: 2rem;">
                        <h1 style="color: var(--primary-color);">Manage Users</h1>
                        <a href="dashboard.php" class="btn btn-secondary">← Back</a>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>

                    <?php if ($user): ?>
                        <!-- Edit User Form -->
                        <div class="card" style="margin-bottom: 2rem;">
                            <div class="card-header">
                                <h2 class="card-title">Edit User: <?php echo $user['name']; ?></h2>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">

                                    <div class="form-group">
                                        <label for="name">Full Name</label>
                                        <input type="text" id="name" name="name" value="<?php echo $user['name']; ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="tel" id="phone" name="phone" value="<?php echo $user['phone'] ?? ''; ?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="city">City</label>
                                        <input type="text" id="city" name="city" value="<?php echo $user['city'] ?? ''; ?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="role">Role</label>
                                        <select id="role" name="role">
                                            <option value="citizen" <?php echo $user['role'] === 'citizen' ? 'selected' : ''; ?>>Citizen</option>
                                            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                        </select>
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-block">Update User</button>
                                </form>

                                <div style="margin-top: 1rem; display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                                    <?php if ($user['is_active']): ?>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="deactivate">
                                            <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                            <button type="submit" class="btn btn-warning btn-block">Deactivate User</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="activate">
                                            <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                            <button type="submit" class="btn btn-success btn-block">Activate User</button>
                                        </form>
                                    <?php endif; ?>

                                    <form method="POST">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-block" onclick="return confirm('Are you sure you want to delete this user and all their reports?');">Delete User</button>
                                    </form>
                                </div>

                                <a href="manage-users.php" class="btn btn-secondary btn-block" style="margin-top: 0.5rem; text-decoration: none;">Clear Selection</a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Users List -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">All Users (<?php echo count($all_users); ?>)</h2>
                        </div>
                        <div class="card-body">
                            <div style="overflow-x: auto;">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>City</th>
                                            <th>Role</th>
                                            <th>Reports</th>
                                            <th>Status</th>
                                            <th>Joined</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($all_users as $usr): ?>
                                            <tr>
                                                <td>#<?php echo $usr['user_id']; ?></td>
                                                <td><?php echo $usr['name']; ?></td>
                                                <td><?php echo $usr['email']; ?></td>
                                                <td><?php echo $usr['phone'] ?? '-'; ?></td>
                                                <td><?php echo $usr['city'] ?? '-'; ?></td>
                                                <td>
                                                    <span class="badge badge-<?php echo $usr['role'] === 'admin' ? 'danger' : 'info'; ?>">
                                                        <?php echo ucfirst($usr['role']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo getUserReportsCount($usr['user_id']); ?></td>
                                                <td>
                                                    <span class="badge badge-<?php echo $usr['is_active'] ? 'success' : 'warning'; ?>">
                                                        <?php echo $usr['is_active'] ? 'Active' : 'Inactive'; ?>
                                                    </span>
                                                </td>
                                                <td><?php echo formatDate($usr['created_at']); ?></td>
                                                <td>
                                                    <a href="manage-users.php?id=<?php echo $usr['user_id']; ?>" class="btn btn-sm" style="background: var(--info-color); color: white; text-decoration: none;">Edit</a>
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
