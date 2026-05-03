<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : ''; ?>FindMyChild</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="/missing_child/public/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="/missing_child/public/">
                <i class="fas fa-child"></i> FindMyChild
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/missing_child/public/search.php">Search Cases</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/missing_child/public/helpline.php">Helpline</a>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                        <?php if ($_SESSION['role'] !== 'admin'): ?>
                            <?php if ($_SESSION['role'] === 'parent'): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="/missing_child/public/report-missing.php">Report Missing Child</a>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="/missing_child/public/report-sighting.php">Report Sighting</a>
                                </li>
                            <?php endif; ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/missing_child/public/dashboard.php">Dashboard</a>
                            </li>
                        <?php endif; ?>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/missing_child/admin/dashboard.php">Admin</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                <?php if ($_SESSION['role'] !== 'admin'): ?>
                                    <li><a class="dropdown-item" href="/missing_child/public/profile.php">My Profile</a></li>
                                    <?php if ($_SESSION['role'] === 'parent'): ?>
                                        <li><a class="dropdown-item" href="/missing_child/public/my-cases.php">My Cases</a></li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="/missing_child/public/logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/missing_child/public/login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/missing_child/public/register.php">Register</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light btn-sm px-3 me-2" href="/missing_child/public/login.php?admin=1" style="border-color: #fff !important; color: #fff !important;">
                                <i class="fas fa-folder-open"></i>Admin
                            </a>
                        </li>
                        <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
