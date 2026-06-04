<?php
function page_header($title = 'User Management') {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fb; color: #333; margin: 0; padding: 0; }
        .container { width: 95%; max-width: 900px; margin: 24px auto; background: #fff; padding: 24px; box-shadow: 0 3px 12px rgba(0,0,0,.08); border-radius: 10px; }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        nav a { margin-right: 12px; color: #147efb; text-decoration: none; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        table th, table td { padding: 10px 12px; border: 1px solid #dee2e6; text-align: left; }
        table th { background: #f2f6fb; }
        form input, form select { width: 100%; padding: 10px; margin: 6px 0 14px; border: 1px solid #c8d1db; border-radius: 6px; }
        form button { background: #147efb; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; }
        .actions a, .actions button { margin-right: 8px; }
        .flash { padding: 10px 12px; border-radius: 6px; margin-bottom: 16px; }
        .flash.success { background: #e6ffed; border: 1px solid #a1e4b2; color: #1d6f34; }
        .flash.error { background: #ffe8e8; border: 1px solid #e3a7a7; color: #7a221c; }
        .profile-image { width: 120px; height: 120px; object-fit: cover; border-radius: 10px; border: 1px solid #ddd; }
        .top-actions { margin-top: 12px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-row > div { width: 100%; }
        @media (max-width: 640px) { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="container">
    <header>
        <h1><?php echo htmlspecialchars($title); ?></h1>
        <nav>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <?php display_flash(); ?>
<?php }

function page_footer() {
    ?>
</div>
<script>
function togglePassword(id, toggleId) {
    const input = document.getElementById(id);
    const toggle = document.getElementById(toggleId);
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
    if (toggle) toggle.textContent = input.type === 'password' ? 'Show' : 'Hide';
}
</script>
</body>
</html>
<?php }
