<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/MissingChild.php';
require_once __DIR__ . '/../src/classes/Sighting.php';

$pageTitle = 'Case Details';
include __DIR__ . '/../src/templates/header.php';

$caseId = $_GET['id'] ?? 0;
$case = MissingChild::getCase($caseId);

if (!$case) {
    echo '<div class="container my-5"><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> Case not found.</div></div>';
    include __DIR__ . '/../src/templates/footer.php';
    exit;
}

$sightings = Sighting::getCaseSightings($caseId);
?>

<div class="container my-5">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h3 class="mb-0"><?php echo htmlspecialchars($case['child_name']); ?></h3>
                    <span class="badge bg-warning">Active</span>
                </div>

                <div class="card-body">
                    <!-- Large Photo Display -->
                    <div class="text-center mb-4">
                        <?php if (!empty($case['photo_url'])): ?>
                            <?php $photoUrl = MissingChild::normalizePhotoUrl($case['photo_url']); ?>
                            <div class="case-photo-large">
                                <img src="<?php echo htmlspecialchars($photoUrl); ?>" 
                                     class="img-fluid rounded shadow" 
                                     alt="<?php echo htmlspecialchars($case['child_name']); ?>">
                            </div>
                        <?php else: ?>
                            <div class="photo-placeholder-large">
                                <i class="fas fa-image fa-4x text-muted"></i>
                                <p class="mt-2 text-muted">No photo available</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h5>Basic Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Case Number:</strong></td>
                                    <td><?php echo htmlspecialchars($case['case_number']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Age:</strong></td>
                                    <td><?php echo $case['age']; ?> years</td>
                                </tr>
                                <tr>
                                    <td><strong>Gender:</strong></td>
                                    <td><?php echo htmlspecialchars($case['gender']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Last Seen:</strong></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($case['last_seen_date'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Location:</strong></td>
                                    <td><?php echo htmlspecialchars($case['last_seen_location']); ?></td>
                                </tr>
                                <?php if ($case['reward_amount'] > 0): ?>
                                    <tr>
                                        <td><strong>Reward:</strong></td>
                                        <td class="text-success fw-bold">$<?php echo number_format($case['reward_amount'], 2); ?></td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>

                    <!-- Description -->
                    <hr>
                    <h5>Description</h5>
                    <p><?php echo nl2br(htmlspecialchars($case['description'])); ?></p>

                    <?php if (!empty($case['clothes_description'])): ?>
                        <h6>Clothing When Last Seen</h6>
                        <p><?php echo nl2br(htmlspecialchars($case['clothes_description'])); ?></p>
                    <?php endif; ?>

                    <?php if (!empty($case['distinguishing_marks'])): ?>
                        <h6>Distinguishing Marks</h6>
                        <p><?php echo nl2br(htmlspecialchars($case['distinguishing_marks'])); ?></p>
                    <?php endif; ?>

                    <!-- Reporter Info -->
                    <hr>
                    <h6>Reported by:</h6>
                    <p>
                        <strong><?php echo htmlspecialchars($case['reporter_name']); ?></strong><br>
                        <i class="fas fa-envelope"></i> <a href="mailto:<?php echo htmlspecialchars($case['email']); ?>"><?php echo htmlspecialchars($case['email']); ?></a><br>
                        <i class="fas fa-phone"></i> <?php echo htmlspecialchars($case['phone'] ?? 'Not provided'); ?>
                    </p>
                </div>
            </div>

            <!-- Sightings Section -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Reported Sightings (<?php echo count($sightings); ?>)</h5>
                </div>

                <div class="card-body">
                    <?php if (empty($sightings)): ?>
                        <p class="text-muted">No sightings reported yet.</p>
                    <?php else: ?>
                        <?php foreach ($sightings as $sighting): ?>
                            <div class="card mb-3 border-left-3" style="border-left: 3px solid #0dcaf0;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="card-title">Sighting #<?php echo $sighting['id']; ?></h6>
                                        <span class="badge bg-<?php echo $sighting['status'] === 'Verified' ? 'success' : 'warning'; ?>">
                                            <?php echo htmlspecialchars($sighting['status']); ?>
                                        </span>
                                    </div>

                                    <p><strong>Location:</strong> <?php echo htmlspecialchars($sighting['location']); ?></p>
                                    <p><strong>Date/Time:</strong> <?php echo date('M d, Y H:i', strtotime($sighting['sighting_date'])); ?></p>
                                    <p><strong>Confidence:</strong> 
                                        <span class="badge bg-<?php echo $sighting['confidence'] >= 70 ? 'success' : 'warning'; ?>">
                                            <?php echo $sighting['confidence']; ?>%
                                        </span>
                                    </p>

                                    <p class="card-text"><?php echo nl2br(htmlspecialchars($sighting['description'])); ?></p>

                                    <small class="text-muted">
                                        Reported by: <?php echo htmlspecialchars($sighting['reporter_name']); ?>
                                        <?php if (!empty($sighting['reporter_contact'])): ?>
                                            | Contact: <?php echo htmlspecialchars($sighting['reporter_contact']); ?>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Report Sighting -->
            <div class="card mb-4 border-danger">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-eye"></i> Report a Sighting</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Have you seen this child? Please submit any information you have.</p>
                    <a href="/missing_child/public/report-sighting.php?case_id=<?php echo $caseId; ?>" class="btn btn-danger w-100">
                        <i class="fas fa-plus"></i> Report Sighting
                    </a>
                </div>
            </div>

            <!-- Share Case -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-share"></i> Share Case</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Help spread the word by sharing this case on social media.</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-facebook"></i> Facebook
                        </button>
                        <button class="btn btn-outline-info btn-sm">
                            <i class="fab fa-twitter"></i> Twitter
                        </button>
                        <button class="btn btn-outline-success btn-sm">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </button>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-phone"></i> Emergency Contact</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <strong>Reporter:</strong><br>
                        <?php echo htmlspecialchars($case['reporter_name']); ?><br>
                        <a href="mailto:<?php echo htmlspecialchars($case['email']); ?>"><?php echo htmlspecialchars($case['email']); ?></a><br>
                        <a href="tel:<?php echo htmlspecialchars($case['phone']); ?>"><?php echo htmlspecialchars($case['phone']); ?></a>
                    </p>

                    <hr>

                    <p class="mb-0">
                        <strong>Local Police:</strong><br>
                        1-800-MISSING<br>
                        <small class="text-muted">24/7 Hotline</small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
