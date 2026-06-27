<?php
/**
 * Reports Functions
 * Sanitation and Roads Reporting System
 */

require_once __DIR__ . '/config.php';

/**
 * Create a new report
 */
function createReport($user_id, $issue_type, $description, $location_lat, $location_lng, $location_address, $image_file = null) {
    global $conn;
    
    // Validate input
    if (empty($issue_type) || empty($description) || empty($location_lat) || empty($location_lng)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    // Handle image upload
    $image_name = null;
    if ($image_file && $image_file['error'] === UPLOAD_ERR_OK) {
        $image_name = uploadImage($image_file);
        if (!$image_name) {
            return ['success' => false, 'message' => 'Failed to upload image'];
        }
    }
    
    // Insert report
    $query = "INSERT INTO reports (user_id, issue_type, description, image, location_lat, location_lng, location_address, status, priority) 
              VALUES (?, ?, ?, ?, ?, ?, ?, 'Under Review', 'Medium')";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("isssdds", $user_id, $issue_type, $description, $image_name, $location_lat, $location_lng, $location_address);
    
    if ($stmt->execute()) {
        $report_id = $conn->insert_id;
        return ['success' => true, 'message' => 'Report submitted successfully', 'report_id' => $report_id];
    } else {
        return ['success' => false, 'message' => 'Failed to submit report'];
    }
}

/**
 * Get report by ID
 */
function getReportById($report_id) {
    global $conn;
    
    $query = "SELECT r.*, u.name as user_name, u.email as user_email, u.phone as user_phone 
              FROM reports r 
              JOIN users u ON r.user_id = u.user_id 
              WHERE r.report_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $report_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

/**
 * Get all reports for a user
 */
function getUserReports($user_id, $limit = 100, $offset = 0) {
    global $conn;
    
    $query = "SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iii", $user_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reports = [];
    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }
    
    return $reports;
}

/**
 * Get all reports (for admin)
 */
function getAllReports($limit = 100, $offset = 0, $status = null, $issue_type = null) {
    global $conn;
    
    $query = "SELECT r.*, u.name as user_name, u.email as user_email FROM reports r 
              JOIN users u ON r.user_id = u.user_id WHERE 1=1";
    
    if ($status) {
        $query .= " AND r.status = '" . $conn->real_escape_string($status) . "'";
    }
    
    if ($issue_type) {
        $query .= " AND r.issue_type = '" . $conn->real_escape_string($issue_type) . "'";
    }
    
    $query .= " ORDER BY r.created_at DESC LIMIT " . intval($limit) . " OFFSET " . intval($offset);
    
    $result = $conn->query($query);
    
    $reports = [];
    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }
    
    return $reports;
}

/**
 * Get total reports count
 */
function getTotalReportsCount($status = null, $issue_type = null) {
    global $conn;
    
    $query = "SELECT COUNT(*) as total FROM reports WHERE 1=1";
    
    if ($status) {
        $query .= " AND status = '" . $conn->real_escape_string($status) . "'";
    }
    
    if ($issue_type) {
        $query .= " AND issue_type = '" . $conn->real_escape_string($issue_type) . "'";
    }
    
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    
    return $row['total'];
}

/**
 * Get reports count by status
 */
function getReportsByStatus() {
    global $conn;
    
    $query = "SELECT status, COUNT(*) as count FROM reports GROUP BY status";
    $result = $conn->query($query);
    
    $stats = [];
    while ($row = $result->fetch_assoc()) {
        $stats[$row['status']] = $row['count'];
    }
    
    return $stats;
}

/**
 * Get reports count by issue type
 */
function getReportsByIssueType() {
    global $conn;
    
    $query = "SELECT issue_type, COUNT(*) as count FROM reports GROUP BY issue_type";
    $result = $conn->query($query);
    
    $stats = [];
    while ($row = $result->fetch_assoc()) {
        $stats[$row['issue_type']] = $row['count'];
    }
    
    return $stats;
}

/**
 * Update report status (admin only)
 */
function updateReportStatus($report_id, $status, $admin_notes = '') {
    global $conn;
    
    $resolved_at = null;
    if ($status === 'Resolved') {
        $resolved_at = date('Y-m-d H:i:s');
    }
    
    if ($resolved_at) {
        $query = "UPDATE reports SET status = ?, admin_notes = ?, resolved_at = ? WHERE report_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssi", $status, $admin_notes, $resolved_at, $report_id);
    } else {
        $query = "UPDATE reports SET status = ?, admin_notes = ? WHERE report_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $status, $admin_notes, $report_id);
    }
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Report status updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to update report status'];
    }
}

/**
 * Update report priority (admin only)
 */
function updateReportPriority($report_id, $priority) {
    global $conn;
    
    $query = "UPDATE reports SET priority = ? WHERE report_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $priority, $report_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Report priority updated successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to update report priority'];
    }
}

/**
 * Delete report (admin only)
 */
function deleteReport($report_id) {
    global $conn;
    
    // Get report to delete image
    $report = getReportById($report_id);
    
    if ($report && $report['image']) {
        $image_path = UPLOAD_DIR . $report['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    // Delete report
    $query = "DELETE FROM reports WHERE report_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $report_id);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Report deleted successfully'];
    } else {
        return ['success' => false, 'message' => 'Failed to delete report'];
    }
}

/**
 * Upload image
 */
function uploadImage($file) {
    // Validate file
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return false;
    }
    
    if ($file['size'] > $max_size) {
        return false;
    }
    
    // Create upload directory if not exists
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    // Generate unique filename
    $filename = 'report_' . time() . '_' . uniqid() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $filepath = UPLOAD_DIR . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename;
    }
    
    return false;
}

/**
 * Get dashboard statistics
 */
function getDashboardStats() {
    global $conn;
    
    $stats = [];
    
    // Total reports
    $result = $conn->query("SELECT COUNT(*) as count FROM reports");
    $stats['total_reports'] = $result->fetch_assoc()['count'];
    
    // Reports by status
    $result = $conn->query("SELECT status, COUNT(*) as count FROM reports GROUP BY status");
    $stats['by_status'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['by_status'][$row['status']] = $row['count'];
    }
    
    // Reports by issue type
    $result = $conn->query("SELECT issue_type, COUNT(*) as count FROM reports GROUP BY issue_type");
    $stats['by_type'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['by_type'][$row['issue_type']] = $row['count'];
    }
    
    // Total users
    $result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'citizen'");
    $stats['total_users'] = $result->fetch_assoc()['count'];
    
    // Recent reports
    $result = $conn->query("SELECT r.*, u.name FROM reports r JOIN users u ON r.user_id = u.user_id ORDER BY r.created_at DESC LIMIT 5");
    $stats['recent_reports'] = [];
    while ($row = $result->fetch_assoc()) {
        $stats['recent_reports'][] = $row;
    }
    
    return $stats;
}
?>
