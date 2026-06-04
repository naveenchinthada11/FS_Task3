<?php
require_once 'functions.php';
require_once 'layout.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$full_name = $email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === '') {
        $errors[] = 'Full name is required.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    $conn = db_connect();
    $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors[] = 'That email is already registered.';
    }
    $stmt->close();

    $pictureFilename = null;
    if (!empty($_FILES['profile_picture']['name'])) {
        $pictureResult = upload_profile_picture($_FILES['profile_picture']);
        if (!$pictureResult['success']) {
            $errors[] = $pictureResult['error'];
        } else {
            $pictureFilename = $pictureResult['filename'];
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role_id = 2;
        $stmt = $conn->prepare('INSERT INTO users (role_id, full_name, email, password, profile_picture) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('issss', $role_id, $full_name, $email, $hash, $pictureFilename);
        if ($stmt->execute()) {
            flash('success', 'Registration successful. You can now log in.');
            redirect('login.php');
        }
        $errors[] = 'Unable to register. Please try again.';
        $stmt->close();
    }
}

page_header('Register');
?>
<form method="post" enctype="multipart/form-data">
    <label>Full Name</label>
    <input type="text" name="full_name" value="<?php echo $full_name; ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo $email; ?>" required>

    <div class="form-row">
        <div>
            <label>Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <label>Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
    </div>

    <button type="button" id="togglePassword" onclick="togglePassword('password', 'togglePassword')">Show</button>
    <button type="button" id="toggleConfirmPassword" onclick="togglePassword('confirm_password', 'toggleConfirmPassword')">Show</button>

    <label>Profile Picture (optional)</label>
    <input type="file" name="profile_picture" accept="image/*">

    <?php if (!empty($errors)): ?>
        <div class="flash error">
            <?php echo implode('<br>', array_map('sanitize', $errors)); ?>
        </div>
    <?php endif; ?>

    <button type="submit">Register</button>
</form>
<?php page_footer();
