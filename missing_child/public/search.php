<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/MissingChild.php';

$pageTitle = 'Search Missing Children';
include __DIR__ . '/../src/templates/header.php';

$filters = [];
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!empty($_GET['search'])) $filters['search'] = $_GET['search'];
    if (!empty($_GET['age_min'])) $filters['age_min'] = $_GET['age_min'];
    if (!empty($_GET['age_max'])) $filters['age_max'] = $_GET['age_max'];
    if (!empty($_GET['gender'])) $filters['gender'] = $_GET['gender'];
}

$cases = MissingChild::getAllCases($filters);
?>

<div class="container my-5">
    <h1 class="mb-4">
        <i class="fas fa-search"></i> Search Missing Children
    </h1>

    <!-- Search Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Child Name</label>
                    <input type="text" class="form-control" name="search" placeholder="Search name..." value="<?php echo $_GET['search'] ?? ''; ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Age From</label>
                    <input type="number" class="form-control" name="age_min" placeholder="Min age" value="<?php echo $_GET['age_min'] ?? ''; ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Age To</label>
                    <input type="number" class="form-control" name="age_max" placeholder="Max age" value="<?php echo $_GET['age_max'] ?? ''; ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Gender</label>
                    <select class="form-select" name="gender">
                        <option value="">All</option>
                        <option value="Male" <?php echo ($_GET['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                        <option value="Female" <?php echo ($_GET['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                        <option value="Other" <?php echo ($_GET['gender'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Results -->
    <div>
        <?php if (empty($cases)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No cases found. Please try different search criteria.
            </div>
        <?php else: ?>
            <p class="text-muted mb-4">Found <?php echo count($cases); ?> active case(s)</p>

            <?php foreach ($cases as $case): ?>
                <div class="case-card">
                    <div class="case-card-header">
                        <div class="d-flex align-items-center">
                            <div class="case-photo me-3">
                                <?php if (!empty($case['photo_url'])): ?>
                                    <?php $photoUrl = MissingChild::normalizePhotoUrl($case['photo_url']); ?>
                                    <img src="<?php echo htmlspecialchars($photoUrl); ?>" 
                                         class="img-fluid rounded" 
                                         alt="<?php echo htmlspecialchars($case['child_name']); ?>">
                                <?php else: ?>
                                    <div class="photo-placeholder">
                                        <i class="fas fa-image fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h5><?php echo htmlspecialchars($case['child_name']); ?></h5>
                                <span class="case-number">Case #<?php echo htmlspecialchars($case['case_number']); ?></span>
                            </div>
                        </div>
                        <span class="status-badge status-active">Active</span>
                    </div>

                    <div class="case-details">
                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-birthday-cake"></i></div>
                            <div class="detail-content">
                                <small>Age</small>
                                <strong><?php echo $case['age']; ?> years</strong>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-venus-mars"></i></div>
                            <div class="detail-content">
                                <small>Gender</small>
                                <strong><?php echo htmlspecialchars($case['gender']); ?></strong>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="detail-content">
                                <small>Last Seen</small>
                                <strong><?php echo htmlspecialchars($case['last_seen_location']); ?></strong>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-calendar"></i></div>
                            <div class="detail-content">
                                <small>Date Missing</small>
                                <strong><?php echo date('M d, Y', strtotime($case['last_seen_date'])); ?></strong>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-eye"></i></div>
                            <div class="detail-content">
                                <small>Sightings</small>
                                <strong><?php echo $case['sighting_count']; ?></strong>
                            </div>
                        </div>
                    </div>

                    <p class="mb-3"><?php echo htmlspecialchars(substr($case['description'], 0, 200)); ?>...</p>

                    <a href="/missing_child/public/case-details.php?id=<?php echo $case['id']; ?>" class="btn btn-danger">
                        View Full Details
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
