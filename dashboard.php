<?php
require_once 'functions.php';
require_once 'layout.php';
require_login();
page_header('Dashboard');

if (!is_admin()) {
    echo '<p>Only admins can manage users. Use your profile page instead.</p>';
    page_footer();
    exit;
}

$users = get_users();
?>
<div class="top-actions">
    <a href="add_user.php"><button type="button">Add New User</button></a>
</div>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Photo</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($user = $users->fetch_assoc()): ?>
            <tr>
                <td><?php echo sanitize($user['id']); ?></td>
                <td>
                    <?php if ($user['profile_picture']): ?>
                        <img class="profile-image" src="uploads/<?php echo sanitize($user['profile_picture']); ?>" alt="Profile">
                    <?php else: ?>
                        <span>No image</span>
                    <?php endif; ?>
                </td>
                <td><?php echo sanitize($user['full_name']); ?></td>
                <td><?php echo sanitize($user['email']); ?></td>
                <td><?php echo sanitize($user['role_name']); ?></td>
                <td><?php echo sanitize($user['created_at']); ?></td>
                <td class="actions">
                    <a href="edit_user.php?id=<?php echo sanitize($user['id']); ?>">Edit</a>
                    <a href="delete_user.php?id=<?php echo sanitize($user['id']); ?>" onclick="return confirm('Delete this user?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php page_footer();
