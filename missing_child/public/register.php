<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    header('Location: /missing_child/public/dashboard.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../config/config.php';
    require_once __DIR__ . '/../src/classes/Database.php';
    require_once __DIR__ . '/../src/classes/Auth.php';
    
    $result = Auth::register($_POST);
    
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $errors = $result['errors'];
    }
}

$pageTitle = 'Register';
include __DIR__ . '/../src/templates/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="card-title text-center mb-4">
                        <i class="fas fa-user-plus"></i> Create Account
                    </h2>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <strong>Registration Failed!</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success">
                            <strong>Success!</strong> <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" name="phone">
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>How would you like to help?</strong></label>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <div class="card border-info">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="role" value="parent" id="roleParent">
                                                <label class="form-check-label" for="roleParent">
                                                    <strong><i class="fas fa-heart text-danger"></i> Parent/Guardian</strong><br>
                                                    <small class="text-muted">
                                                        • Report missing children<br>
                                                        • Manage your cases<br>
                                                        • Track sightings &amp; tips
                                                    </small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <div class="card border-success">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="role" value="volunteer" id="roleVolunteer" checked>
                                                <label class="form-check-label" for="roleVolunteer">
                                                    <strong><i class="fas fa-hands-helping text-success"></i> Volunteer</strong><br>
                                                    <small class="text-muted">
                                                        • Report sightings<br>
                                                        • Search missing cases<br>
                                                        • Help bring children home
                                                    </small>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input id="registerPassword" type="password" class="form-control" name="password" required minlength="6" autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary password-toggle" data-target="#registerPassword" aria-label="Toggle password visibility">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimum 6 characters</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <input id="registerConfirmPassword" type="password" class="form-control" name="confirm_password" required minlength="6" autocomplete="new-password">
                                <button type="button" class="btn btn-outline-secondary password-toggle" data-target="#registerConfirmPassword" aria-label="Toggle password visibility">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the terms and conditions
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 mb-3">
                            <i class="fas fa-check"></i> Create Account
                        </button>
                    </form>

                    <div class="text-center">
                        <p>Already have an account? <a href="/missing_child/public/login.php">Login here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
