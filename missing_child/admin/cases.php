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

$pageTitle = 'Manage Cases';
include __DIR__ . '/../src/templates/header.php';

// Handle case status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $result = Admin::updateCaseStatus($_POST['case_id'], $_POST['status']);
        $message = $result['success'] ? $result['message'] : $result['error'];
    }
}

try {
    $cases = Database::selectAll("SELECT mc.*, u.full_name FROM missing_children mc JOIN users u ON mc.user_id = u.id ORDER BY mc.created_at DESC");
} catch (Exception $e) {
    $cases = [];
}
?>

<div class="container-fluid my-5">
    <h1 class="mb-4"><i class="fas fa-files"></i> Case Management</h1>

    <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo isset($result['success']) && $result['success'] ? 'success' : 'danger'; ?> alert-dismissible fade show">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($_GET['success'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
    <?php elseif (!empty($_GET['error'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">All Cases</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Case #</th>
                            <th>Child Name</th>
                            <th>Age</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Reporter</th>
                            <th>Date Reported</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cases as $case): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($case['case_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($case['child_name']); ?></td>
                                <td><?php echo $case['age']; ?></td>
                                <td><?php echo htmlspecialchars($case['last_seen_location']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $case['status'] === 'Active' ? 'warning' : ($case['status'] === 'Found' ? 'success' : 'secondary'); ?>">
                                        <?php echo htmlspecialchars($case['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($case['full_name']); ?></td>
                                <td><small><?php echo date('M d, Y', strtotime($case['created_at'])); ?></small></td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="case_id" value="<?php echo $case['id']; ?>">
                                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="<?php echo $case['status']; ?>" selected><?php echo $case['status']; ?></option>
                                                <option value="Active">Active</option>
                                                <option value="Found">Found</option>
                                                <option value="Closed">Closed</option>
                                            </select>
                                        </form>
                                        <a href="/missing_child/public/case-details.php?id=<?php echo $case['id']; ?>" class="btn btn-sm btn-info ms-1">View</a>
                                        <a href="/missing_child/api/admin/delete-case.php?id=<?php echo $case['id']; ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Delete this case? This action cannot be undone.');">Delete</a>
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

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
