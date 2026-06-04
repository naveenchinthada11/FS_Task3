<?php
require_once 'functions.php';

require_login();
if (!is_admin()) {
    redirect('dashboard.php');
}

$user_id = intval($_GET['id'] ?? 0);
if ($user_id <= 0) {
    flash('error', 'Invalid user.');
    redirect('dashboard.php');
}

if ($user_id === $_SESSION['user_id']) {
    flash('error', 'You cannot delete yourself from this interface.');
    redirect('dashboard.php');
}

$conn = db_connect();
$stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
$stmt->bind_param('i', $user_id);
if ($stmt->execute()) {
    flash('success', 'User deleted successfully.');
} else {
    flash('error', 'Unable to delete user.');
}
$stmt->close();
redirect('dashboard.php');
