<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/MissingChild.php';

$pageTitle = 'Home';
include __DIR__ . '/../src/templates/header.php';
?>

<div class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <div class="hero-icon mb-4">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1 class="mb-4 animate-fade-in">Find Missing Children</h1>
                <p class="lead mb-5 animate-fade-in-delay">A unified platform connecting families, volunteers, authorities, and the public to bring missing children home</p>

                <div class="hero-buttons animate-fade-in-delay-2">
                    <?php if (!isset($_SESSION['logged_in'])): ?>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center mb-3">
                            <a href="/missing_child/public/register.php" class="btn btn-light btn-lg btn-glow">
                                <i class="fas fa-user-plus"></i> Register as Volunteer
                            </a>
                            <a href="/missing_child/public/register.php" class="btn btn-light btn-lg btn-glow">
                                <i class="fas fa-heart"></i> Register as Parent
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="/missing_child/public/report-missing.php" class="btn btn-light btn-lg btn-glow mb-3">
                            <i class="fas fa-plus-circle"></i> Report Missing Child
                        </a>
                    <?php endif; ?>
                    <a href="/missing_child/public/search.php" class="btn btn-outline-light btn-lg btn-glow">
                        <i class="fas fa-search"></i> Search Cases
                    </a>
                </div>

                <!-- Trust Indicators -->
                <div class="trust-indicators mt-5">
                    <div class="row g-4">
                        <div class="col-6 col-md-3">
                            <div class="trust-item">
                                <i class="fas fa-users"></i>
                                <span>10K+ Volunteers</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="trust-item">
                                <i class="fas fa-map-marked-alt"></i>
                                <span>Nationwide Coverage</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="trust-item">
                                <i class="fas fa-clock"></i>
                                <span>24/7 Support</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="trust-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>Verified Reports</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Elements -->
    <div class="floating-elements">
        <div class="floating-circle circle-1"></div>
        <div class="floating-circle circle-2"></div>
        <div class="floating-circle circle-3"></div>
    </div>
</div>

<!-- Call to Action Section -->
<div class="cta-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="cta-title">Every Child Deserves to Come Home</h2>
                <p class="cta-text">Join thousands of volunteers and families working together to bring missing children home. Your involvement can make the difference.</p>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="cta-buttons">
                    <a href="/missing_child/public/register.php" class="btn btn-danger btn-lg me-3 mb-2">
                        <i class="fas fa-hand-holding-heart"></i> Join the Cause
                    </a>
                    <a href="/missing_child/public/helpline.php" class="btn btn-outline-light btn-lg mb-2">
                        <i class="fas fa-phone"></i> Get Help
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <!-- Quick Stats -->
    <div class="row mb-5">
        <?php
        try {
            $activeCount = Database::selectOne("SELECT COUNT(*) as count FROM missing_children WHERE status = 'Active'")['count'];
            $foundCount = Database::selectOne("SELECT COUNT(*) as count FROM missing_children WHERE status = 'Found'")['count'];
            $sightingCount = Database::selectOne("SELECT COUNT(*) as count FROM sightings WHERE status = 'Verified'")['count'];
        } catch (Exception $e) {
            $activeCount = $foundCount = $sightingCount = 0;
        }
        ?>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-danger"><?php echo $activeCount; ?></h2>
                    <p class="text-muted">Active Cases</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-success"><?php echo $foundCount; ?></h2>
                    <p class="text-muted">Children Found</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-info"><?php echo $sightingCount; ?></h2>
                    <p class="text-muted">Verified Sightings</p>
                </div>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="text-center mb-4">How It Works</h2>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-file-alt fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Report a Missing Child</h5>
                    <p class="card-text">Parents/guardians can quickly post a case with photos, location, and description</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-eye fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Report Sightings</h5>
                    <p class="card-text">Public can submit tips and sightings with photos and location details</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5 class="card-title">Verify & Reunite</h5>
                    <p class="card-text">Authorities verify sightings and coordinate reunification efforts</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="testimonials-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Success Stories</h2>
                    <p class="section-subtitle">Real families reunited through our platform</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <div class="quote-icon">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <p>"Thanks to this platform and the amazing volunteers, we found our daughter within 48 hours. The community support was incredible."</p>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div class="author-info">
                                    <h6>Sarah Johnson</h6>
                                    <small>Mother of reunited child</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <div class="quote-icon">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <p>"As a volunteer, I was able to help locate a missing child in my neighborhood. This platform makes it easy to contribute."</p>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div class="author-info">
                                    <h6>Michael Chen</h6>
                                    <small>Community Volunteer</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <div class="quote-icon">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <p>"The quick response and coordination between volunteers and authorities helped us bring our son home safely."</p>
                            <div class="testimonial-author">
                                <div class="author-avatar">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <div class="author-info">
                                    <h6>David Rodriguez</h6>
                                    <small>Father of reunited child</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- For Parents Section -->
    <div class="row mb-5 p-4 bg-light rounded">
        <div class="col-12 mb-4">
            <h2 class="text-center mb-2"><i class="fas fa-heart text-danger"></i> For Parents & Guardians</h2>
            <p class="text-center text-muted">If your child is missing, we're here to help you every step of the way</p>
        </div>
        <?php if (!isset($_SESSION['logged_in'])): ?>
            <div class="col-md-6 mb-3">
                <div class="card h-100 border-danger">
                    <div class="card-body text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Report Your Child Missing</h5>
                        <p class="card-text mb-3">Create an account and submit a missing child case immediately with photos and details</p>
                        <a href="/missing_child/public/register.php" class="btn btn-danger">
                            <i class="fas fa-user-plus"></i> Register Now
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100 border-info">
                    <div class="card-body text-center">
                        <i class="fas fa-search fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Search for Your Child</h5>
                        <p class="card-text mb-3">Check if your child has been reported or spotted in our system</p>
                        <a href="/missing_child/public/search.php" class="btn btn-info">
                            <i class="fas fa-search"></i> Search Now
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100 border-danger">
                    <div class="card-body text-center">
                        <i class="fas fa-plus-circle fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Report Missing Child</h5>
                        <p class="card-text mb-3">Create a new case with photos and location details</p>
                        <a href="/missing_child/public/report-missing.php" class="btn btn-danger">
                            <i class="fas fa-plus"></i> Report Now
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 border-warning">
                    <div class="card-body text-center">
                        <i class="fas fa-folder-open fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Manage My Cases</h5>
                        <p class="card-text mb-3">View, edit, and track your reported cases</p>
                        <a href="/missing_child/public/my-cases.php" class="btn btn-warning">
                            <i class="fas fa-folder"></i> My Cases
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 border-info">
                    <div class="card-body text-center">
                        <i class="fas fa-search fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Search for Help</h5>
                        <p class="card-text mb-3">Search all active cases and reported sightings</p>
                        <a href="/missing_child/public/search.php" class="btn btn-info">
                            <i class="fas fa-search"></i> Search
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Recent Cases -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Recent Active Cases</h2>
        </div>
        <?php
        $recentCases = MissingChild::getAllCases(['limit' => 6]);
        if (!empty($recentCases)):
            foreach ($recentCases as $case):
        ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <?php if (!empty($case['photo_url'])): ?>
                        <?php $photoUrl = MissingChild::normalizePhotoUrl($case['photo_url']); ?>
                        <img src="<?php echo htmlspecialchars($photoUrl); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($case['child_name']); ?>">
                    <?php else: ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="font-size: 3rem; color: white;">
                            <i class="fas fa-image"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($case['child_name']); ?></h5>
                        <p class="card-text">
                            <small class="text-muted">
                                <strong><?php echo $case['age']; ?> years, <?php echo htmlspecialchars($case['gender']); ?></strong><br>
                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($case['last_seen_location']); ?>
                            </small>
                        </p>
                        <p class="card-text text-muted" style="font-size: 0.9rem;">
                            <?php echo substr(htmlspecialchars($case['description']), 0, 100); ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-warning">Active</span>
                            <a href="/missing_child/public/case-details.php?id=<?php echo $case['id']; ?>" class="btn btn-sm btn-danger">View Case</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php
            endforeach;
        else:
        ?>
            <div class="col-12">
                <div class="alert alert-info">No active cases at this moment.</div>
            </div>
        <?php endif; ?>
    </div>

    <div class="row mt-4">
        <div class="col-12 text-center">
            <a href="/missing_child/public/search.php" class="btn btn-danger btn-lg">
                <i class="fas fa-search"></i> View All Cases
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>

