<?php
require_once 'functions.php';
require_once 'layout.php';
require_login();

$user_id = $_SESSION['user_id'];
$targetUser = get_user($user_id);

$full_name = $targetUser['full_name'];
$email = $targetUser['email'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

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
        if ($password !== '') {
            if (strlen($password) < 8) {
                $errors[] = 'Password must be at least 8 characters.';
            } else {
                $hashClause = ', password = ?';
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            }
        }

        if (empty($errors)) {
            $sql = 'UPDATE users SET full_name = ?, email = ?, profile_picture = ?' . $hashClause . ' WHERE id = ?';
            $stmt = $conn->prepare($sql);
            if ($hashClause) {
                $stmt->bind_param('ssssi', $full_name, $email, $profilePicture, $passwordHash, $user_id);
            } else {
                $stmt->bind_param('sssi', $full_name, $email, $profilePicture, $user_id);
            }
            if ($stmt->execute()) {
                $_SESSION['full_name'] = $full_name;
                flash('success', 'Profile updated successfully.');
                redirect('profile.php');
            }
            $errors[] = 'Unable to update profile.';
            $stmt->close();
        }
    }
}

page_header('My Profile');
?>
<div style="display: flex; gap: 24px; flex-wrap: wrap; align-items: flex-start;">
    <div>
        <?php if ($targetUser['profile_picture']): ?>
            <img class="profile-image" src="uploads/<?php echo sanitize($targetUser['profile_picture']); ?>" alt="Profile Picture">
        <?php else: ?>
            <div class="profile-image" style="display:flex; align-items:center; justify-content:center; background:#f5f7fb;">No image</div>
        <?php endif; ?>
    </div>
    <div>
        <p><strong>Name:</strong> <?php echo sanitize($targetUser['full_name']); ?></p>
        <p><strong>Email:</strong> <?php echo sanitize($targetUser['email']); ?></p>
        <p><strong>Role:</strong> <?php echo sanitize($targetUser['role_name']); ?></p>
    </div>
</div>

<form method="post" enctype="multipart/form-data">
    <label>Full Name</label>
    <input type="text" name="full_name" value="<?php echo sanitize($full_name); ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo sanitize($email); ?>" required>

    <label>New Password (optional)</label>
    <input type="password" id="password" name="password">
    <button type="button" id="togglePassword" onclick="togglePassword('password', 'togglePassword')">Show</button>

    <label>Profile Picture</label>
    <input type="file" name="profile_picture" accept="image/*">

    <?php if (!empty($errors)): ?>
        <div class="flash error">
            <?php echo implode('<br>', array_map('sanitize', $errors)); ?>
        </div>
    <?php endif; ?>

    <button type="submit">Save Profile</button>
</form>
<?php page_footer();
