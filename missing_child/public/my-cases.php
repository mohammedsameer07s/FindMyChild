<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header('Location: /missing_child/public/login.php');
    exit;
}

// Only parents can view "My Cases"
if ($_SESSION['role'] !== 'parent') {
    header('Location: /missing_child/public/dashboard.php');
    exit;
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/MissingChild.php';

$pageTitle = 'My Cases';
include __DIR__ . '/../src/templates/header.php';

$userId = $_SESSION['user_id'];
$userCases = MissingChild::getUserCases($userId);

// Check for success message from quick update
$success = $_GET['success'] ?? '';
?>

<div class="container my-5">
    <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <h1 class="mb-4"><i class="fas fa-folder-open"></i> My Missing Child Cases</h1>

    <div class="row mb-4">
        <div class="col">
            <a href="/missing_child/public/report-missing.php" class="btn btn-danger btn-lg">
                <i class="fas fa-plus-circle"></i> Report New Case
            </a>
        </div>
    </div>

    <?php if (empty($userCases)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> You haven't reported any missing children yet.
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($userCases as $case): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <?php if (!empty($case['photo_url'])): ?>
                            <?php $photoUrl = MissingChild::normalizePhotoUrl($case['photo_url']); ?>
                            <img src="<?php echo htmlspecialchars($photoUrl); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($case['child_name']); ?>">
                        <?php else: ?>
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="font-size: 3rem; color: white; height: 250px;">
                                <i class="fas fa-image"></i>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($case['child_name']); ?></h5>
                            <p class="card-text">
                                <small class="text-muted">
                                    <strong><?php echo $case['age']; ?> years, <?php echo htmlspecialchars($case['gender']); ?></strong><br>
                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($case['last_seen_location']); ?><br>
                                    <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($case['last_seen_date'])); ?>
                                </small>
                            </p>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-<?php echo $case['status'] === 'Active' ? 'warning' : ($case['status'] === 'Found' ? 'success' : 'secondary'); ?>">
                                    <?php echo htmlspecialchars($case['status']); ?>
                                </span>
                            </div>
                        </div>

                        <div class="card-footer bg-white">
                            <a href="/missing_child/public/case-details.php?id=<?php echo $case['id']; ?>" class="btn btn-sm btn-primary">View Case</a>
                            <a href="/missing_child/public/edit-case.php?id=<?php echo $case['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <?php if ($case['status'] === 'Active'): ?>
                                <button type="button" class="btn btn-sm btn-success" onclick="markAsFound(<?php echo $case['id']; ?>, '<?php echo htmlspecialchars($case['child_name']); ?>')">
                                    <i class="fas fa-check-circle"></i> Mark Found
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function markAsFound(caseId, childName) {
    if (confirm(`🎉 Great news! Are you sure ${childName} has been found and safely reunited?\n\nThis will close the case and notify the community.`)) {
        // Show loading message
        const button = event.target.closest('button');
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
        button.disabled = true;
        
        // Create a form to submit the update
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/missing_child/public/edit-case.php?id=' + caseId;
        
        // Add quick update flag
        const quickUpdateInput = document.createElement('input');
        quickUpdateInput.type = 'hidden';
        quickUpdateInput.name = 'quick_update';
        quickUpdateInput.value = '1';
        
        // Add the status field
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = 'Found';
        
        form.appendChild(quickUpdateInput);
        form.appendChild(statusInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
