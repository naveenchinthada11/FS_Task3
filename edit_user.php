<?php
require_once 'functions.php';
require_once 'layout.php';
require_login();

$user_id = intval($_GET['id'] ?? 0);
if ($user_id <= 0) {
    redirect('dashboard.php');
}

$targetUser = get_user($user_id);
if (!$targetUser) {
    flash('error', 'User not found.');
    redirect('dashboard.php');
}

if (!is_admin() && $_SESSION['user_id'] !== $targetUser['id']) {
    flash('error', 'You cannot edit that user.');
    redirect('dashboard.php');
}

$full_name = $targetUser['full_name'];
$email = $targetUser['email'];
$role_id = $targetUser['role_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role_id = is_admin() ? intval($_POST['role_id'] ?? $role_id) : $role_id;

    if ($full_name === '') {
        $errors[] = 'Full name is required.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }

    $conn = db_connect();
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
    $stmt->bind_param('si', $email, $user_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'That email is already in use.';
    }
    $stmt->close();

    $profilePicture = $targetUser['profile_picture'];
    if (!empty($_FILES['profile_picture']['name'])) {
        $pictureResult = upload_profile_picture($_FILES['profile_picture']);
        if (!$pictureResult['success']) {
            $errors[] = $pictureResult['error'];
        } else {
            $profilePicture = $pictureResult['filename'];
        }
    }

    if (empty($errors)) {
        $hashClause = '';
        $params = [];
        $types = '';

        if ($password !== '') {
            if (strlen($password) < 8) {
                $errors[] = 'Password must be at least 8 characters.';
            } else {
                $hashClause = ', password = ?';
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            }
        }

        if (empty($errors)) {
            $sql = 'UPDATE users SET full_name = ?, email = ?, role_id = ?, profile_picture = ?' . $hashClause . ' WHERE id = ?';
            $stmt = $conn->prepare($sql);
            if ($hashClause) {
                $stmt->bind_param('ssissi', $full_name, $email, $role_id, $profilePicture, $passwordHash, $user_id);
            } else {
                $stmt->bind_param('ssisi', $full_name, $email, $role_id, $profilePicture, $user_id);
            }
            if ($stmt->execute()) {
                flash('success', 'User updated successfully.');
                redirect(is_admin() ? 'dashboard.php' : 'profile.php');
            }
            $errors[] = 'Unable to update user.';
            $stmt->close();
        }
    }
}

page_header('Edit User');
?>
<form method="post" enctype="multipart/form-data">
    <label>Full Name</label>
    <input type="text" name="full_name" value="<?php echo sanitize($full_name); ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo sanitize($email); ?>" required>

    <?php if (is_admin()): ?>
        <label>Role</label>
        <select name="role_id">
            <?php echo get_role_options($role_id); ?>
        </select>
    <?php endif; ?>

    <label>New Password (leave blank to keep current)</label>
    <input type="password" id="password" name="password">
    <button type="button" id="togglePassword" onclick="togglePassword('password', 'togglePassword')">Show</button>

    <label>Profile Picture</label>
    <?php if ($targetUser['profile_picture']): ?>
        <img class="profile-image" src="uploads/<?php echo sanitize($targetUser['profile_picture']); ?>" alt="Profile">
    <?php endif; ?>
    <input type="file" name="profile_picture" accept="image/*">

    <?php if (!empty($errors)): ?>
        <div class="flash error">
            <?php echo implode('<br>', array_map('sanitize', $errors)); ?>
        </div>
    <?php endif; ?>

    <button type="submit">Save Changes</button>
</form>
<?php page_footer();
