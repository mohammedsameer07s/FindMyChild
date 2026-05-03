<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: /missing_child/public/login.php');
    exit;
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/Admin.php';

$pageTitle = 'Manage Users';
include __DIR__ . '/../src/templates/header.php';

// Handle user role update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_role') {
        $result = Admin::updateUserRole($_POST['user_id'], $_POST['role']);
        $message = $result['success'] ? $result['message'] : $result['error'];
    } elseif ($_POST['action'] === 'suspend') {
        $result = Admin::suspendUser($_POST['user_id']);
        $message = $result['success'] ? $result['message'] : $result['error'];
    } elseif ($_POST['action'] === 'delete') {
        $result = Admin::deleteUser($_POST['user_id']);
        $message = $result['success'] ? $result['message'] : $result['error'];
    }
}

$users = Admin::getAllUsers();
?>

<div class="container-fluid my-5">
    <h1 class="mb-4"><i class="fas fa-users"></i> User Management</h1>

    <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo isset($result['success']) && $result['success'] ? 'success' : 'danger'; ?> alert-dismissible fade show">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">All Users</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Full Name</th>
                            <th>Role</th>
                            <th>Verified</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'police' ? 'warning' : 'info'); ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $user['verified'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $user['verified'] ? 'Yes' : 'No'; ?>
                                    </span>
                                </td>
                                <td><small><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="update_role">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="<?php echo $user['role']; ?>" selected><?php echo ucfirst($user['role']); ?></option>
                                                <option value="volunteer">Volunteer</option>
                                                <option value="parent">Parent</option>
                                                <option value="police">Police</option>
                                                <option value="admin">Admin</option>
                                            </select>
                                        </form>
                                        <button type="button" class="btn btn-sm btn-warning ms-1" onclick="suspendUser(<?php echo $user['id']; ?>)">Suspend</button>
                                        <button type="button" class="btn btn-sm btn-danger ms-1" onclick="deleteUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function suspendUser(userId) {
    if (confirm('Are you sure you want to suspend this user?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="suspend">
            <input type="hidden" name="user_id" value="${userId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteUser(userId, username) {
    if (confirm(`Are you sure you want to delete user "${username}"? This action cannot be undone.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="user_id" value="${userId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
