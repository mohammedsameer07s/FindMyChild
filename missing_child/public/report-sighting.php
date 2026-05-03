<?php
session_start();

// Only volunteers (and logged-in users without cases) can report sightings
if (isset($_SESSION['logged_in']) && $_SESSION['role'] === 'parent') {
    // Parents manage their own case sightings through dashboard
    header('Location: /missing_child/public/dashboard.php');
    exit;
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/Sighting.php';
require_once __DIR__ . '/../src/classes/MissingChild.php';
require_once __DIR__ . '/../src/classes/FileHandler.php';

$caseId = $_GET['case_id'] ?? $_POST['missing_child_id'] ?? 0;

// Verify case exists
$case = MissingChild::getCase($caseId);
if (!$case) {
    header('Location: /missing_child/public/search.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fileHandler = new FileHandler();
    
    // Handle photo upload
    $photoUrl = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        // Ensure upload directory exists and is writable
        $uploadDir = __DIR__ . '/uploads/sightings';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $uploadResult = $fileHandler->uploadFile(
            $_FILES['photo'],
            $uploadDir,
            'sighting'
        );
        
        if ($uploadResult['success']) {
            $photoUrl = $uploadResult['url'];
        } else {
            $errors[] = 'Photo upload failed: ' . $uploadResult['error'];
        }
    }
    
    if (empty($errors)) {
        $sightingData = [
            'missing_child_id' => $caseId,
            'user_id' => $_SESSION['user_id'] ?? null,
            'description' => $_POST['description'],
            'location' => $_POST['location'],
            'latitude' => $_POST['latitude'] ?? null,
            'longitude' => $_POST['longitude'] ?? null,
            'sighting_date' => $_POST['sighting_date'],
            'photo_url' => $photoUrl,
            'reporter_name' => $_POST['reporter_name'] ?? 'Anonymous',
            'reporter_contact' => $_POST['reporter_contact'] ?? '',
            'confidence' => $_POST['confidence'] ?? 50
        ];
        
        $result = Sighting::reportSighting($sightingData);
        
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $errors = $result['errors'];
        }
    }
}

$pageTitle = 'Report Sighting';
include __DIR__ . '/../src/templates/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4">
                <i class="fas fa-eye"></i> Report a Sighting
            </h1>

            <div class="card mb-4 bg-light">
                <div class="card-body">
                    <h5><?php echo htmlspecialchars($case['child_name']); ?></h5>
                    <p class="text-muted mb-0">
                        <?php echo $case['age']; ?> years old | Last seen: <?php echo htmlspecialchars($case['last_seen_location']); ?>
                    </p>
                </div>
            </div>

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
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="card mb-4">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0">Sighting Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Your Name</label>
                            <input type="text" class="form-control" name="reporter_name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact Number (Optional)</label>
                            <input type="tel" class="form-control" name="reporter_contact" placeholder="+1 (555) 123-4567">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Location of Sighting</label>
                            <input type="text" class="form-control" name="location" placeholder="City, Area, Street" required>
                            <small class="text-muted">Be as specific as possible</small>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Date & Time</label>
                                <input type="datetime-local" class="form-control" name="sighting_date" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confidence Level</label>
                                <input type="range" class="form-range" name="confidence" min="0" max="100" value="50" id="confidenceRange">
                                <div class="d-flex justify-content-between mt-2">
                                    <small>Not Sure</small>
                                    <span class="confidence-value"><span id="confidenceValue">50</span>%</span>
                                    <small>Very Sure</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4" placeholder="Describe what you saw, what the child was wearing, any distinctive features, etc." required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Photo (if available)</label>
                            <input type="file" class="form-control" name="photo" accept="image/*">
                            <small class="text-muted">Max 5MB</small>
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

                        <input type="hidden" name="missing_child_id" value="<?php echo $caseId; ?>">

                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-check-circle"></i> Submit Sighting Report
                        </button>
                    </div>
                </div>
            </form>

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> <strong>Important:</strong> Please provide accurate information. False reports delay finding missing children.
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('confidenceRange').addEventListener('input', function() {
    document.getElementById('confidenceValue').textContent = this.value;
});
</script>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
