<?php 
require_once __DIR__ . '/../includes/header.php'; 
require_once __DIR__ . '/../core/logger.php';

$msg = ''; $error = '';
$user_id = $_SESSION['user_id'];

// 1. Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    $stmt = $pdo->prepare("UPDATE users SET name=?, phone=? WHERE id=?");
    if ($stmt->execute([$name, $phone, $user_id])) {
        $_SESSION['name'] = $name;
        $msg = "Profile updated successfully.";
    }
}

// 2. Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $hashed = $stmt->fetchColumn();

    if (password_verify($current, $hashed)) {
        if ($new === $confirm) {
            if (strlen($new) >= 6) {
                $new_hash = password_hash($new, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$new_hash, $user_id]);
                $msg = "Security Credentials updated. Please use new password next time.";
                log_activity($pdo, "PASSWORD_CHANGE", "User changed their password.");
            } else { $error = "New password must be at least 6 characters."; }
        } else { $error = "New passwords do not match."; }
    } else { $error = "Current password verification failed."; }
}

// 3. Fetch current data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$me = $stmt->fetch();
?>

<div class="row g-4">
    <!-- Profile Info -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3 border-0"><h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-person-bounding-box me-2"></i>Personal Preferences</h5></div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="update_profile">
                    <div class="mb-3"><label class="form-label small fw-bold">Full Display Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($me['name']) ?>" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Registered Email</label><input type="email" class="form-control bg-light" value="<?= htmlspecialchars($me['email']) ?>" readonly></div>
                    <div class="mb-3"><label class="form-label small fw-bold">Role in System</label><input type="text" class="form-control bg-light" value="<?= strtoupper($me['role']) ?>" readonly></div>
                    <div class="mb-4"><label class="form-label small fw-bold">Phone Number</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($me['phone']) ?>"></div>
                    <button type="submit" class="btn btn-indigo shadow-sm w-100 py-2 fw-bold">Save Preferences</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Security -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3 border-0"><h5 class="mb-0 fw-bold text-danger"><i class="bi bi-shield-lock-fill me-2"></i>Security & Credentials</h5></div>
            <div class="card-body">
                <?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><?= $msg ?></div><?php endif; ?>
                <?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><?= $error ?></div><?php endif; ?>

                <form method="POST">
                    <input type="hidden" name="change_password">
                    <div class="mb-3"><label class="form-label small fw-bold">Current Secure Password</label><input type="password" name="current_password" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-bold">New Secure Password</label><input type="password" name="new_password" class="form-control" required></div>
                    <div class="mb-4"><label class="form-label small fw-bold">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" required></div>
                    <button type="submit" class="btn btn-danger shadow-sm w-100 py-2 fw-bold">Update Account Security</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.text-indigo { color: #4e73df; }
.btn-indigo { background-color: #4e73df; color: white; }
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>