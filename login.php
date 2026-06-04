<?php
require_once 'functions.php';
require_once 'layout.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } else {
        $conn = db_connect();
        $stmt = $conn->prepare('SELECT users.id, users.full_name, users.password, roles.name AS role_name FROM users JOIN roles ON users.role_id = roles.id WHERE users.email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role_name'];
            redirect($user['role_name'] === 'Admin' ? 'dashboard.php' : 'profile.php');
        }
        $error = 'Invalid email or password.';
    }
}

page_header('Login');
?>
<form method="post">
    <label>Email</label>
    <input type="email" name="email" value="<?php echo $email; ?>" required>

    <label>Password</label>
    <input type="password" id="password" name="password" required>

    <button type="button" id="togglePassword" onclick="togglePassword('password', 'togglePassword')">Show</button>

    <?php if ($error): ?>
        <div class="flash error"><?php echo sanitize($error); ?></div>
    <?php endif; ?>

    <button type="submit">Login</button>
</form>
<?php page_footer();
