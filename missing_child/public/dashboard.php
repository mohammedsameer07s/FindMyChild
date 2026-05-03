<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: /missing_child/public/login.php');
    exit;
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/MissingChild.php';
require_once __DIR__ . '/../src/classes/Notification.php';

$pageTitle = 'Dashboard';
include __DIR__ . '/../src/templates/header.php';

$userId = $_SESSION['user_id'];

// Get user's cases
$userCases = MissingChild::getUserCases($userId);

// Get notifications
$notifications = Notification::getUserNotifications($userId);
$unreadCount = Notification::getUnreadCount($userId);
?>

<div class="container my-5">
    <div class="row mb-4">
        <div class="col">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
            <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        </div>
    </div>

    <?php if ($unreadCount > 0): ?>
        <div class="alert alert-info alert-dismissible fade show">
            <i class="fas fa-bell"></i> You have <?php echo $unreadCount; ?> new notification(s)
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Parent-Specific Guidance -->
    <?php if ($_SESSION['role'] === 'parent'): ?>
    <div class="alert alert-warning border-2 mb-4">
        <h5 class="alert-heading"><i class="fas fa-heart text-danger"></i> Parent & Guardian Resources</h5>
        <p class="mb-2">As a parent/guardian, you can:</p>
        <ul class="mb-2">
            <li><strong>Report Your Missing Child:</strong> Create and manage cases with photos, location details, and description</li>
            <li><strong>Track Sightings:</strong> View all reported sightings and tips about your child</li>
            <li><strong>Manage Cases:</strong> Edit case information, update status as situation changes</li>
        </ul>
        <p class="text-muted mb-0"><i class="fas fa-phone"></i> <strong>Need immediate help?</strong> Check our <a href="/missing_child/public/helpline.php" class="alert-link">Helpline Contacts</a></p>
    </div>
    <?php elseif ($_SESSION['role'] === 'volunteer'): ?>
    <div class="alert alert-info border-2 mb-4">
        <h5 class="alert-heading"><i class="fas fa-hands-helping"></i> Volunteer Information</h5>
        <p class="mb-2">As a volunteer, you can:</p>
        <ul class="mb-2">
            <li><strong>Report Sightings:</strong> Help families by reporting sightings of missing children</li>
            <li><strong>Search Cases:</strong> Browse all active missing child cases in the database</li>
            <li><strong>Track Your Contributions:</strong> View sightings you've reported and their verification status</li>
        </ul>
        <p class="text-muted mb-0"><i class="fas fa-handshake"></i> Your reports help bring missing children home!</p>
    </div>
    <?php endif; ?>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <?php if ($_SESSION['role'] === 'parent'): ?>
                <!-- My Cases (Parents Only) -->
                <div class="dashboard-section">
                    <h3 class="mb-4">
                        <i class="fas fa-file-alt"></i> My Missing Child Cases
                    </h3>

                    <?php
                    $hasFoundCases = false;
                    foreach ($userCases as $case) {
                        if ($case['status'] === 'Found') {
                            $hasFoundCases = true;
                            break;
                        }
                    }
                    ?>

                    <?php if ($hasFoundCases): ?>
                        <div class="alert alert-success mb-3">
                            <i class="fas fa-heart"></i> <strong>Reunited!</strong> Some of your cases have been marked as found. Thank you for keeping the community updated!
                        </div>
                    <?php endif; ?>

                    <?php if (empty($userCases)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> You haven't reported any missing children yet.
                            <a href="/missing_child/public/report-missing.php" class="alert-link">Report one now</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($userCases as $case): ?>
                            <div class="case-card">
                                <div class="case-card-header">
                                    <h5 class="mb-2"><?php echo htmlspecialchars($case['child_name']); ?></h5>
                                    <span class="status-badge status-<?php echo strtolower($case['status']); ?>">
                                        <?php echo htmlspecialchars($case['status']); ?>
                                    </span>
                                </div>

                                <div class="case-details">
                                    <div class="detail-item">
                                        <strong><?php echo $case['age']; ?> years, <?php echo htmlspecialchars($case['gender']); ?></strong>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($case['last_seen_location']); ?>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-calendar"></i> <?php echo date('M d, Y H:i', strtotime($case['last_seen_date'])); ?>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <a href="/missing_child/public/case-details.php?id=<?php echo $case['id']; ?>" class="btn btn-sm btn-danger">View Details</a>
                                    <a href="/missing_child/public/edit-case.php?id=<?php echo $case['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Volunteer Activity -->
                <div class="dashboard-section">
                    <h3 class="mb-4">
                        <i class="fas fa-eye"></i> Your Sighting Reports
                    </h3>

                    <?php
                    try {
                        $volunteerSightings = Database::selectAll(
                            "SELECT s.*, mc.child_name, mc.photo_url FROM sightings s
                             LEFT JOIN missing_children mc ON s.missing_child_id = mc.id
                             WHERE s.user_id = ? ORDER BY s.created_at DESC",
                            "i",
                            [$userId]
                        );
                    } catch (Exception $e) {
                        $volunteerSightings = [];
                    }
                    ?>

                    <?php if (empty($volunteerSightings)): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> You haven't reported any sightings yet.
                            <a href="/missing_child/public/search.php" class="alert-link">Search cases and report a sighting</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($volunteerSightings as $sighting): ?>
                            <div class="case-card">
                                <div class="case-card-header">
                                    <h5 class="mb-2"><?php echo htmlspecialchars($sighting['child_name'] ?? 'Unknown'); ?></h5>
                                    <span class="status-badge status-<?php echo strtolower($sighting['status']); ?>">
                                        <?php echo htmlspecialchars($sighting['status']); ?>
                                    </span>
                                </div>

                                <div class="case-details">
                                    <div class="detail-item">
                                        <strong>Sighting Location:</strong> <?php echo htmlspecialchars($sighting['location']); ?>
                                    </div>
                                    <div class="detail-item">
                                        <strong>Confidence:</strong> <?php echo $sighting['confidence']; ?>%
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-calendar"></i> <?php echo date('M d, Y H:i', strtotime($sighting['sighting_date'])); ?>
                                    </div>
                                    <?php if ($sighting['description']): ?>
                                        <div class="detail-item">
                                            <small class="text-muted"><?php echo htmlspecialchars(substr($sighting['description'], 0, 100)); ?>...</small>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-3">
                                    <a href="/missing_child/public/case-details.php?id=<?php echo $sighting['missing_child_id']; ?>" class="btn btn-sm btn-primary">View Case</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Actions -->
            <div class="dashboard-section">
                <h5 class="mb-3"><i class="fas fa-bolt"></i> Quick Actions</h5>
                <?php if ($_SESSION['role'] === 'parent'): ?>
                    <a href="/missing_child/public/report-missing.php" class="btn btn-danger w-100 mb-2">
                        <i class="fas fa-plus"></i> Report Missing Child
                    </a>
                    <a href="/missing_child/public/search.php" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search Cases
                    </a>
                <?php else: ?>
                    <a href="/missing_child/public/report-sighting.php" class="btn btn-success w-100 mb-2">
                        <i class="fas fa-eye"></i> Report Sighting
                    </a>
                    <a href="/missing_child/public/search.php" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search Cases
                    </a>
                <?php endif; ?>
            </div>

            <!-- Recent Notifications -->
            <div class="dashboard-section">
                <h5 class="mb-3"><i class="fas fa-bell"></i> Recent Notifications</h5>
                <?php if (empty($notifications)): ?>
                    <p class="text-muted">No notifications yet.</p>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach (array_slice($notifications, 0, 5) as $notif): ?>
                            <div class="list-group-item <?php echo !$notif['is_read'] ? 'bg-light' : ''; ?>">
                                <small class="text-muted"><?php echo date('M d, Y', strtotime($notif['created_at'])); ?></small>
                                <p class="mb-0"><?php echo htmlspecialchars($notif['message']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Profile Card -->
            <div class="dashboard-section">
                <h5 class="mb-3"><i class="fas fa-user"></i> My Profile</h5>
                <?php
                try {
                    $userProfile = Database::selectOne("SELECT * FROM users WHERE id = ?", "i", [$userId]);
                ?>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($userProfile['full_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($userProfile['email']); ?></p>
                    <p><strong>Role:</strong> <span class="badge bg-info"><?php echo ucfirst($userProfile['role']); ?></span></p>
                    <p><strong>Member Since:</strong> <?php echo date('M d, Y', strtotime($userProfile['created_at'])); ?></p>
                    <a href="/missing_child/public/profile.php" class="btn btn-sm btn-outline-danger">Edit Profile</a>
                <?php
                } catch (Exception $e) {
                    echo '<p class="text-danger">Unable to load profile</p>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
