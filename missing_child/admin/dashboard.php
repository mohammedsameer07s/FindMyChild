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

$pageTitle = 'Case Management Dashboard';
include __DIR__ . '/../src/templates/header.php';

$stats = Admin::getStatistics();

// Get recent cases for quick overview
try {
    $recentCases = Database::selectAll("SELECT id, child_name, status, created_at FROM missing_children ORDER BY created_at DESC LIMIT 5");
} catch (Exception $e) {
    $recentCases = [];
}
?>

<div class="container-fluid my-5 admin-dashboard">
    <h1 class="mb-4"><i class="fas fa-folder-open"></i> Case Management Dashboard</h1>

    <!-- Case Statistics -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['active_cases'] ?? 0; ?></div>
                <div class="stat-label">Active Cases</div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);">
                <div class="stat-number"><?php echo $stats['found_cases'] ?? 0; ?></div>
                <div class="stat-label">Cases Resolved</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Case Management Actions -->
        <div class="col-lg-6">
            <div class="dashboard-section">
                <h5 class="mb-3"><i class="fas fa-tasks"></i> Case Management</h5>
                <div class="list-group">
                    <a href="/missing_child/admin/cases.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-folder-open"></i> View All Cases
                    </a>
                    <a href="/missing_child/admin/cases.php?status=Active" class="list-group-item list-group-item-action">
                        <i class="fas fa-search"></i> Active Cases Only
                    </a>
                </div>
            </div>

            <!-- Recent Cases -->
            <div class="dashboard-section">
                <h5 class="mb-3"><i class="fas fa-clock"></i> Recent Cases</h5>
                <div class="list-group list-group-flush recent-cases">
                    <?php if (empty($recentCases)): ?>
                        <p class="text-muted small">No recent cases</p>
                    <?php else: ?>
                        <?php foreach ($recentCases as $case): ?>
                            <a href="/missing_child/public/case-details.php?id=<?php echo $case['id']; ?>" class="list-group-item list-group-item-action py-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong class="small"><?php echo htmlspecialchars($case['child_name']); ?></strong>
                                        <br>
                                        <small class="text-muted"><?php echo date('M d, Y', strtotime($case['created_at'])); ?></small>
                                    </div>
                                    <span class="badge bg-<?php echo $case['status'] === 'Active' ? 'warning' : ($case['status'] === 'Found' ? 'success' : 'secondary'); ?> small">
                                        <?php echo $case['status']; ?>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Case Statistics Summary -->
        <div class="col-lg-6">
            <div class="dashboard-section">
                <h5 class="mb-3"><i class="fas fa-chart-bar"></i> Case Summary</h5>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="case-summary-card">
                            <h3 class="text-primary mb-1"><?php echo $stats['active_cases'] ?? 0; ?></h3>
                            <small class="text-muted">Active</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="case-summary-card">
                            <h3 class="text-success mb-1"><?php echo $stats['found_cases'] ?? 0; ?></h3>
                            <small class="text-muted">Resolved</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
