<?php
/**
 * Authentication Functions
 * Sanitation and Roads Reporting System
 */

require_once __DIR__ . '/config.php';

/**
 * Register a new user
 */
function registerUser($name, $email, $password, $phone = '', $city = '') {
    global $conn;
    
    // Validate input
    if (empty($name) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email format'];
    }
    
    // Check if email already exists
    $check_query = "SELECT user_id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return ['success' => false, 'message' => 'Email already registered'];
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    
    // Insert new user
    $insert_query = "INSERT INTO users (name, email, password, phone, city, role) VALUES (?, ?, ?, ?, ?, 'citizen')";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("sssss", $name, $email, $hashed_password, $phone, $city);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Registration successful. Please login.'];
    } else {
        return ['success' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Login user
 */
function loginUser($email, $password) {
    global $conn;
    
    // Validate input
    if (empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Email and password are required'];
    }
    
    // Query user
    $query = "SELECT user_id, name, email, password, role, is_active FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    $user = $result->fetch_assoc();
    
    // Check if user is active
    if (!$user['is_active']) {
        return ['success' => false, 'message' => 'Your account has been deactivated'];
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        return ['success' => false, 'message' => 'Invalid email or password'];
    }
    
    // Set session
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['login_time'] = time();
    
    return ['success' => true, 'message' => 'Login successful', 'role' => $user['role']];
}

/**
 * Logout user
 */
function logoutUser() {
    session_destroy();
    return ['success' => true, 'message' => 'Logged out successfully'];
}

/**
 * Check session timeout
 */
function checkSessionTimeout() {
    if (isLoggedIn()) {
        $current_time = time();
        $login_time = $_SESSION['login_time'] ?? $current_time;
        
        if (($current_time - $login_time) > SESSION_TIMEOUT) {
            logoutUser();
            return false;
        }
        
        // Update login time
        $_SESSION['login_time'] = $current_time;
        return true;
    }
    return false;
}

/**
 * Get user by ID
 */
function getUserById($user_id) {
    global $conn;
    
    $query = "SELECT user_id, name, email, phone, address, city, role, created_at FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

/**
 * Update user profile
 */
function updateUserProfile($user_id, $name, $phone, $address, $city) {
    global $conn;
    
    $query = "UPDATE users SET name = ?, phone = ?, address = ?, city = ? WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssi", $name, $phone, $address, $city, $user_id);
    
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $name;
        return ['success' => true, 'message' => 'Profile updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to update profile'];
    }
}

/**
 * Change password
 */
function changePassword($user_id, $old_password, $new_password, $confirm_password) {
    global $conn;
    
    // Validate input
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    // Check if new passwords match
    if ($new_password !== $confirm_password) {
        return ['success' => false, 'message' => 'New passwords do not match'];
    }
    
    // Check password length
    if (strlen($new_password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters'];
    }
    
    // Get current password
    $query = "SELECT password FROM users WHERE user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // Verify old password
    if (!password_verify($old_password, $user['password'])) {
        return ['success' => false, 'message' => 'Current password is incorrect'];
    }
    
    // Hash new password
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
    
    // Update password
    $update_query = "UPDATE users SET password = ? WHERE user_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $hashed_password, $user_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Password changed successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to change password'];
    }
}
?>
