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

$pageTitle = 'Review Sightings';
include __DIR__ . '/../../src/templates/header.php';

try {
    $sightings = Database::selectAll(
        "SELECT s.*, mc.child_name, mc.case_number, u.full_name as reporter_name, u.email as reporter_email
         FROM sightings s
         JOIN missing_children mc ON s.missing_child_id = mc.id
         LEFT JOIN users u ON s.user_id = u.id
         ORDER BY s.created_at DESC"
    );
} catch (Exception $e) {
    $sightings = [];
}
?>

<div class="container-fluid my-5">
    <h1 class="mb-4"><i class="fas fa-eye"></i> Sighting Management</h1>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">All Sightings</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Case #</th>
                            <th>Child Name</th>
                            <th>Location</th>
                            <th>Date</th>
                            <th>Confidence</th>
                            <th>Status</th>
                            <th>Reporter</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sightings as $sighting): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($sighting['case_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($sighting['child_name']); ?></td>
                                <td><?php echo htmlspecialchars($sighting['location']); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($sighting['sighting_date'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $sighting['confidence'] >= 70 ? 'success' : 'warning'; ?>">
                                        <?php echo $sighting['confidence']; ?>%
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo $sighting['status'] === 'Verified' ? 'success' : ($sighting['status'] === 'Rejected' ? 'danger' : 'warning'); ?>">
                                        <?php echo htmlspecialchars($sighting['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($sighting['reporter_name'] ?? 'Anonymous'); ?></td>
                                <td>
                                    <a href="/missing_child/api/admin/verify-sighting.php?id=<?php echo $sighting['id']; ?>" class="btn btn-sm btn-success">Verify</a>
                                    <a href="/missing_child/api/admin/reject-sighting.php?id=<?php echo $sighting['id']; ?>" class="btn btn-sm btn-danger ms-1" onclick="return confirm('Reject this sighting?')">Reject</a>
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