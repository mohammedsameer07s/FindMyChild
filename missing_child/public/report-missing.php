<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: /missing_child/public/login.php');
    exit;
}

// Only parents can report missing children
if ($_SESSION['role'] !== 'parent') {
    header('Location: /missing_child/public/dashboard.php');
    exit;
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/MissingChild.php';
require_once __DIR__ . '/../src/classes/FileHandler.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fileHandler = new FileHandler();
    
    // Handle file upload
    $photoUrl = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Ensure upload directory exists and is writable
        $uploadDir = __DIR__ . '/uploads/children';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $uploadResult = $fileHandler->uploadFile(
            $_FILES['photo'],
            $uploadDir,
            'child'
        );
        
        if ($uploadResult['success']) {
            $photoUrl = $uploadResult['url'];
        } else {
            $errors[] = 'Photo upload failed: ' . $uploadResult['error'];
        }
    }
    
    // Prepare data
    $postData = [
        'user_id' => $_SESSION['user_id'],
        'child_name' => $_POST['child_name'] ?? '',
        'age' => $_POST['age'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'description' => $_POST['description'] ?? '',
        'photo_url' => $photoUrl,
        'last_seen_location' => $_POST['last_seen_location'] ?? '',
        'last_seen_date' => $_POST['last_seen_date'] ?? '',
        'latitude' => $_POST['latitude'] ?? '',
        'longitude' => $_POST['longitude'] ?? '',
        'distinguishing_marks' => $_POST['distinguishing_marks'] ?? '',
        'clothes_description' => $_POST['clothes_description'] ?? '',
        'reward_amount' => $_POST['reward_amount'] ?? 0
    ];
    
    if (empty($errors)) {
        $result = MissingChild::createCase($postData);
        
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $errors = $result['errors'];
        }
    }
}

$pageTitle = 'Report Missing Child';
include __DIR__ . '/../src/templates/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4">
                <i class="fas fa-exclamation-circle"></i> Report a Missing Child
            </h1>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <strong>Errors:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                    <br><a href="/missing_child/public/my-cases.php" class="mt-2 d-inline-block">View my cases</a>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="needs-validation">
                <!-- Basic Information -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Child's Full Name</label>
                                <input type="text" class="form-control" name="child_name" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Age</label>
                                <input type="number" class="form-control" name="age" min="0" max="18" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Gender</label>
                                <select class="form-select" name="gender" required>
                                    <option value="">Select...</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Photo</label>
                            <input type="file" class="form-control" name="photo" accept="image/*" required>
                            <small class="text-muted">Max 5MB. Formats: JPG, PNG, GIF, WEBP</small>
                        </div>
                    </div>
                </div>

                <!-- Last Seen Information -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Last Seen Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="last_seen_location" placeholder="City, Area, Street" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date & Time</label>
                                <input type="datetime-local" class="form-control" name="last_seen_date" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Latitude (Optional)</label>
                                <input type="number" class="form-control" name="latitude" step="any" placeholder="-90 to 90">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Longitude (Optional)</label>
                                <input type="number" class="form-control" name="longitude" step="any" placeholder="-180 to 180">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Physical Description -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Physical Description</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">General Description</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Physical features, complexion, height, build, etc." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Clothing When Last Seen</label>
                            <textarea class="form-control" name="clothes_description" rows="2" placeholder="Color, style, brand, accessories worn"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Distinguishing Marks</label>
                            <textarea class="form-control" name="distinguishing_marks" rows="2" placeholder="Scars, tattoos, birthmarks, braces, glasses, etc."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Additional Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Reward Amount (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control" name="reward_amount" min="0" step="0.01" placeholder="0.00">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" id="accuracy" required>
                    <label class="form-check-label" for="accuracy">
                        I confirm that the information provided is accurate and truthful.
                    </label>
                </div>

                <button type="submit" class="btn btn-danger btn-lg">
                    <i class="fas fa-plus-circle"></i> Submit Missing Child Report
                </button>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-info-circle"></i> Important Information
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>Provide Clear Photos</strong><br>
                            <small>Use recent, clear photos showing the child's face</small>
                        </li>
                        <li class="mb-2">
                            <strong>Be Specific</strong><br>
                            <small>Include as many details as possible about appearance and circumstances</small>
                        </li>
                        <li class="mb-2">
                            <strong>Act Fast</strong><br>
                            <small>The first hours are crucial in missing child cases</small>
                        </li>
                        <li class="mb-2">
                            <strong>Contact Police</strong><br>
                            <small>File an official report with local authorities</small>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card mt-4 border-danger">
                <div class="card-body">
                    <h5 class="card-title text-danger">Need Help?</h5>
                    <p><strong>National Helpline:</strong></p>
                    <p class="mb-0">
                        <i class="fas fa-phone"></i> <strong>1-800-MISSING</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
