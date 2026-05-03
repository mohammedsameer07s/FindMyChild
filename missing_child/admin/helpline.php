<?php
session_start();

// Check if user is admin
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header('Location: /missing_child/public/login.php');
    exit;
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/Admin.php';

$pageTitle = 'Manage Helpline';
include __DIR__ . '/../../src/templates/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add_contact') {
        $result = Admin::addHelplineContact($_POST);
        $message = $result['success'] ? $result['message'] : $result['error'];
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete_contact') {
        $result = Admin::deleteHelplineContact($_POST['contact_id']);
        $message = $result['success'] ? $result['message'] : $result['error'];
    }
}

$contacts = Admin::getHelplineContacts();
?>

<div class="container-fluid my-5">
    <h1 class="mb-4"><i class="fas fa-phone"></i> Helpline Management</h1>

    <?php if (isset($message)): ?>
        <div class="alert alert-<?php echo isset($result['success']) && $result['success'] ? 'success' : 'danger'; ?> alert-dismissible fade show">
            <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Add Contact Form -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Add New Contact</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="add_contact">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="Police">Police</option>
                                <option value="NGO">NGO</option>
                                <option value="Hospital">Hospital</option>
                                <option value="Helpline">Helpline</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email (Optional)</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="area_coverage" class="form-label">Area Coverage (Optional)</label>
                            <input type="text" class="form-control" id="area_coverage" name="area_coverage" placeholder="e.g., City, State">
                        </div>
                        <button type="submit" class="btn btn-success">Add Contact</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contacts List -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Helpline Contacts</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Area</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($contacts as $contact): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($contact['name']); ?></strong></td>
                                        <td>
                                            <span class="badge bg-info"><?php echo htmlspecialchars($contact['type']); ?></span>
                                        </td>
                                        <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($contact['email'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($contact['area_coverage'] ?: '-'); ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_contact">
                                                <input type="hidden" name="contact_id" value="<?php echo $contact['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this contact?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../src/templates/footer.php'; ?>