<?php
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sanitize($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function display_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        echo '<div class="flash ' . sanitize($flash['type']) . '">' . sanitize($flash['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function get_user($user_id) {
    $conn = db_connect();
    $stmt = $conn->prepare('SELECT users.*, roles.name AS role_name FROM users JOIN roles ON users.role_id = roles.id WHERE users.id = ?');
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function get_role_options($selected = null) {
    $conn = db_connect();
    $result = $conn->query('SELECT id, name FROM roles ORDER BY id');
    $options = [];
    while ($row = $result->fetch_assoc()) {
        $selectedAttr = $selected == $row['id'] ? ' selected' : '';
        $options[] = '<option value="' . sanitize($row['id']) . '"' . $selectedAttr . '>' . sanitize($row['name']) . '</option>';
    }
    return implode("\n", $options);
}

function upload_profile_picture($file) {
    if (empty($file['name'])) {
        return ['success' => true, 'filename' => null];
    }

    $allowed = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed, true)) {
        return ['success' => false, 'error' => 'Profile picture must be JPG, PNG, or GIF.'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return ['success' => false, 'error' => 'Profile picture must be smaller than 2MB.'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('profile_', true) . '.' . strtolower($extension);
    $destination = __DIR__ . '/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'error' => 'Unable to save the profile picture.'];
    }

    return ['success' => true, 'filename' => $filename];
}

function get_users() {
    $conn = db_connect();
    $sql = 'SELECT users.id, users.full_name, users.email, users.profile_picture, users.created_at, roles.name AS role_name FROM users JOIN roles ON users.role_id = roles.id ORDER BY users.id DESC';
    return $conn->query($sql);
}
