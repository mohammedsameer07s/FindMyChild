<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header('Location: /missing_child/public/login.php');
    exit;
}

// Only parents can edit cases
if ($_SESSION['role'] !== 'parent') {
    header('Location: /missing_child/public/dashboard.php');
    exit;
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/MissingChild.php';

$pageTitle = 'Edit Case';
include __DIR__ . '/../src/templates/header.php';

$caseId = $_GET['id'] ?? 0;
$case = MissingChild::getCase($caseId);

// Verify ownership
if (!$case || $case['user_id'] != $_SESSION['user_id']) {
    echo '<div class="container my-5"><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> You do not have permission to edit this case.</div></div>';
    include __DIR__ . '/../src/templates/footer.php';
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if this is a quick status update
    if (isset($_POST['quick_update']) && isset($_POST['status'])) {
        $updateData = ['status' => $_POST['status']];
    } else {
        // Full form update
        $updateData = [
            'child_name' => $_POST['child_name'] ?? '',
            'age' => $_POST['age'] ?? '',
            'gender' => $_POST['gender'] ?? '',
            'description' => $_POST['description'] ?? '',
            'last_seen_location' => $_POST['last_seen_location'] ?? '',
            'last_seen_date' => $_POST['last_seen_date'] ?? '',
            'distinguishing_marks' => $_POST['distinguishing_marks'] ?? '',
            'clothes_description' => $_POST['clothes_description'] ?? '',
            'reward_amount' => $_POST['reward_amount'] ?? 0
        ];

        if (isset($_POST['status']) && ($_SESSION['role'] === 'admin' || $_SESSION['user_id'] == $case['user_id'])) {
            $updateData['status'] = $_POST['status'];
        }
    }

    $result = MissingChild::updateCase($caseId, $updateData);
    
    if ($result['success']) {
        // Special message for found cases
        if (isset($_POST['status']) && $_POST['status'] === 'Found') {
            $success = "🎉 Congratulations! Your case for {$case['child_name']} has been marked as found. Thank you for updating the community!";
        } else {
            $success = $result['message'];
        }
        
        // For quick updates, redirect back to my-cases page
        if (isset($_POST['quick_update'])) {
            header('Location: /missing_child/public/my-cases.php?success=' . urlencode($success));
            exit;
        }
        
        // Refresh case data for full updates
        $case = MissingChild::getCase($caseId);
    } else {
        $errors[] = $result['error'] ?? 'Failed to update case';
    }
}
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4">
                <i class="fas fa-edit"></i> Edit Case: <?php echo htmlspecialchars($case['child_name']); ?>
            </h1>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <?php foreach ($errors as $error): ?>
                        <?php echo htmlspecialchars($error); ?><br>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Case Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Child's Full Name</label>
                                <input type="text" class="form-control" name="child_name" value="<?php echo htmlspecialchars($case['child_name']); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Age</label>
                                <input type="number" class="form-control" name="age" value="<?php echo $case['age']; ?>" min="0" max="18" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender" required>
                                    <option value="Male" <?php echo $case['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $case['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo $case['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Last Seen Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="last_seen_location" value="<?php echo htmlspecialchars($case['last_seen_location']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date & Time</label>
                                <input type="datetime-local" class="form-control" name="last_seen_date" value="<?php echo $case['last_seen_date']; ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Physical Description</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">General Description</label>
                            <textarea class="form-control" name="description" rows="3" required><?php echo htmlspecialchars($case['description']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Clothing When Last Seen</label>
                            <textarea class="form-control" name="clothes_description" rows="2"><?php echo htmlspecialchars($case['clothes_description']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Distinguishing Marks</label>
                            <textarea class="form-control" name="distinguishing_marks" rows="2"><?php echo htmlspecialchars($case['distinguishing_marks']); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Additional Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Reward Amount (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" name="reward_amount" value="<?php echo $case['reward_amount']; ?>" min="0" step="0.01">
                            </div>
                        </div>

                        <?php if ($_SESSION['role'] === 'admin' || $_SESSION['user_id'] == $case['user_id']): ?>
                            <div class="mb-3">
                                <label class="form-label">Case Status</label>
                                <select class="form-select" name="status">
                                    <option value="Active" <?php echo $case['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="Found" <?php echo $case['status'] === 'Found' ? 'selected' : ''; ?>>Found</option>
                                    <?php if ($_SESSION['role'] === 'admin'): ?>
                                        <option value="Closed" <?php echo $case['status'] === 'Closed' ? 'selected' : ''; ?>>Closed</option>
                                    <?php endif; ?>
                                </select>
                                <?php if ($_SESSION['user_id'] == $case['user_id'] && $case['status'] !== 'Found'): ?>
                                    <div class="form-text text-success">
                                        <i class="fas fa-info-circle"></i> Select "Found" when your child has been safely reunited with you.
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="/missing_child/public/case-details.php?id=<?php echo $caseId; ?>" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
