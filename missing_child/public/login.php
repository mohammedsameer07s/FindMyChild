<?php
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header('Location: /missing_child/admin/dashboard.php');
    } else {
        header('Location: /missing_child/public/dashboard.php');
    }
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../config/config.php';
    require_once __DIR__ . '/../src/classes/Database.php';
    require_once __DIR__ . '/../src/classes/Auth.php';
    
    $requireAdmin = isset($_POST['admin_login']) && $_POST['admin_login'] === '1';
    $result = Auth::login($_POST['email'], $_POST['password'], $requireAdmin);
    
    if ($result['success']) {
        // Redirect admin users to admin dashboard
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            header('Location: /missing_child/admin/dashboard.php');
        } else {
            header('Location: /missing_child/public/dashboard.php');
        }
        exit;
    } else {
        $errors[] = $result['error'];
    }
}

$pageTitle = 'Login';
$isAdminLogin = isset($_GET['admin']) && $_GET['admin'] == '1';
include __DIR__ . '/../src/templates/header.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="card-title text-center mb-4">
                        <i class="fas fa-<?php echo $isAdminLogin ? 'folder-open' : 'sign-in-alt'; ?>"></i> 
                        <?php echo $isAdminLogin ? 'Case Management Login' : 'Login'; ?>
                    </h2>

                    <?php if ($isAdminLogin): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Case Management Access:</strong> Please use your case management credentials to access the case management dashboard.
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error): ?>
                                <?php echo htmlspecialchars($error); ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <input type="hidden" name="admin_login" value="<?php echo $isAdminLogin ? '1' : '0'; ?>">
                        <div class="mb-3">
                            <label class="form-label">Email or Username</label>
                            <input type="text" class="form-control" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input id="loginPassword" type="password" class="form-control" name="password" required autocomplete="current-password">
                                <button type="button" class="btn btn-outline-secondary password-toggle" data-target="#loginPassword" aria-label="Toggle password visibility">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 mb-3">
                            <i class="fas fa-lock-open"></i> Login
                        </button>
                    </form>

                    <div class="text-center">
                        <p>Don't have an account? <a href="/missing_child/public/register.php">Register here</a></p>
                        <p><a href="#">Forgot Password?</a></p>
                        <?php if ($isAdminLogin): ?>
                            <p><small>Not a case manager? <a href="/missing_child/public/login.php">Regular Login</a></small></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
