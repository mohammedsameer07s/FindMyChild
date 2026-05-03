<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/Admin.php';

$pageTitle = 'Helpline Contacts';
include __DIR__ . '/../src/templates/header.php';

// Check if user is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: /missing_child/public/index.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = Admin::addHelplineContact($_POST);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $errors[] = $result['error'];
    }
}

$contacts = Admin::getHelplineContacts();
?>

<div class="container my-5">
    <h1 class="mb-4"><i class="fas fa-phone"></i> Emergency Helpline Contacts</h1>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <?php echo htmlspecialchars($error); ?><br>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <!-- Existing Contacts -->
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Registered Contacts</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($contacts)): ?>
                        <p class="text-muted">No contacts registered yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Phone</th>
                                        <th>Area Coverage</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($contacts as $contact): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                            <td><span class="badge bg-info"><?php echo htmlspecialchars($contact['type']); ?></span></td>
                                            <td><a href="tel:<?php echo htmlspecialchars($contact['phone']); ?>"><?php echo htmlspecialchars($contact['phone']); ?></a></td>
                                            <td><?php echo htmlspecialchars($contact['area_coverage']); ?></td>
                                            <td>
                                                <a href="/missing_child/api/admin/delete-contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this contact?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Add New Contact -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Add New Contact</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Organization Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type" required>
                                <option value="Police">Police</option>
                                <option value="NGO">NGO</option>
                                <option value="Hospital">Hospital</option>
                                <option value="Government">Government</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Area Coverage</label>
                            <input type="text" class="form-control" name="area_coverage" placeholder="City/Region">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Add Contact</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>
