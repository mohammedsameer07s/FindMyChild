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

$pageTitle = 'Activity Logs';
include __DIR__ . '/../../src/templates/header.php';

$logs = Admin::getAdminLogs();
?>

<div class="container-fluid my-5">
    <h1 class="mb-4"><i class="fas fa-history"></i> Admin Activity Logs</h1>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Recent Activities</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date/Time</th>
                            <th>Admin</th>
                            <th>Action</th>
                            <th>Table</th>
                            <th>Record ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td><small><?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?></small></td>
                                <td><?php echo htmlspecialchars($log['admin_name'] ?: 'System'); ?></td>
                                <td>
                                    <span class="badge bg-<?php
                                        echo $log['action'] === 'CREATE' ? 'success' :
                                             ($log['action'] === 'UPDATE' ? 'info' :
                                             ($log['action'] === 'DELETE' ? 'danger' :
                                             ($log['action'] === 'UPDATE_STATUS' ? 'warning' :
                                             ($log['action'] === 'CLOSE_CASE' ? 'secondary' : 'light'))));
                                    ?>">
                                        <?php echo htmlspecialchars($log['action']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($log['table_name']); ?></td>
                                <td><?php echo htmlspecialchars($log['record_id']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>