<?php
/**
 * Users Management Functions
 * Sanitation and Roads Reporting System
 */

require_once __DIR__ . '/config.php';

/**
 * Get all users
 */
function getAllUsers($limit = 100, $offset = 0) {
    global $conn;
    
    $query = "SELECT user_id, name, email, phone, city, role, is_active, created_at FROM users 
              ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    
    return $users;
}

/**
 * Get total users count
 */
function getTotalUsersCount() {
    global $conn;
    
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    $row = $result->fetch_assoc();
    
    return $row['count'];
}

/**
 * Get user by ID
 */
function getUserById($user_id) {
    global $conn;
    
    $query = "SELECT user_id, name, email, phone, address, city, role, is_active, created_at FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

/**
 * Update user (admin)
 */
function updateUser($user_id, $name, $email, $phone, $city, $role) {
    global $conn;
    
    // Validate input
    if (empty($name) || empty($email)) {
        return ['success' => false, 'message' => 'Name and email are required'];
    }
    
    // Check if email is unique
    $check_query = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("si", $email, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return ['success' => false, 'message' => 'Email already in use'];
    }
    
    // Update user
    $query = "UPDATE users SET name = ?, email = ?, phone = ?, city = ?, role = ? WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssi", $name, $email, $phone, $city, $role, $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'User updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to update user'];
    }
}

/**
 * Deactivate user (admin)
 */
function deactivateUser($user_id) {
    global $conn;
    
    $query = "UPDATE users SET is_active = FALSE WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'User deactivated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to deactivate user'];
    }
}

/**
 * Activate user (admin)
 */
function activateUser($user_id) {
    global $conn;
    
    $query = "UPDATE users SET is_active = TRUE WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'User activated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to activate user'];
    }
}

/**
 * Delete user (admin)
 */
function deleteUser($user_id) {
    global $conn;
    
    // Delete user's reports first
    $query = "DELETE FROM reports WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    
    // Delete user
    $query = "DELETE FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'User deleted successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete user'];
    }
}

/**
 * Promote user to admin
 */
function promoteToAdmin($user_id) {
    global $conn;
    
    $query = "UPDATE users SET role = 'admin' WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'User promoted to admin'];
    } else {
        return ['success' => false, 'message' => 'Failed to promote user'];
    }
}

/**
 * Demote admin to citizen
 */
function demoteToUser($user_id) {
    global $conn;
    
    $query = "UPDATE users SET role = 'citizen' WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Admin demoted to citizen'];
    } else {
        return ['success' => false, 'message' => 'Failed to demote admin'];
    }
}

/**
 * Get user reports count
 */
function getUserReportsCount($user_id) {
    global $conn;
    
    $query = "SELECT COUNT(*) as count FROM reports WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    return $row['count'];
}
?>
