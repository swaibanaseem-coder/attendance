<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = ''; $error = '';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $identity = $_POST['identity_no'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $dept_id = $_POST['dept_id'] ?? null;
    $active = isset($_POST['is_active']) ? 1 : 0;

    if ($action === 'save') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, identity_no=?, phone=?, dept_id=?, is_active=? WHERE id=? AND role='teacher'");
            if ($stmt->execute([$name, $email, $identity, $phone, $dept_id, $active, $id])) {
                $msg = "Faculty record updated successfully.";
                log_activity($pdo, "UPDATE_FACULTY", "Updated faculty: $name ($identity)");
            }
        } else {
            $pass = password_hash('teacher123', PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, identity_no, phone, dept_id, is_active) VALUES (?, ?, ?, 'teacher', ?, ?, ?, 1)");
                $stmt->execute([$name, $email, $pass, $identity, $phone, $dept_id]);
                $msg = "New faculty added. Default password: <b>teacher123</b>";
                log_activity($pdo, "CREATE_FACULTY", "Added faculty: $name ($identity)");
            } catch (Exception $e) { $error = "Error: Duplicate email or Employee ID."; }
        }
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=? AND role='teacher'");
    if ($stmt->execute([$_GET['delete']])) {
        $msg = "Faculty record removed.";
        log_activity($pdo, "DELETE_FACULTY", "Removed faculty ID: " . $_GET['delete']);
    }
}

// Fetch Data
$depts = $pdo->query("SELECT * FROM departments ORDER BY dept_name ASC")->fetchAll();
$faculty = $pdo->query("SELECT u.*, d.dept_name FROM users u LEFT JOIN departments d ON u.dept_id = d.id WHERE u.role='teacher' ORDER BY u.name ASC")->fetchAll();
$stats = $pdo->query("SELECT COUNT(*) as total, SUM(CASE WHEN is_active=1 THEN 1 ELSE 0 END) as active FROM users WHERE role='teacher'")->fetch();
?>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-indigo text-white shadow-sm">
            <div class="card-body">
                <h6 class="text-uppercase small fw-bold opacity-75">Total Faculty</h6>
                <h2 class="mb-0 fw-bold"><?= $stats['total'] ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <h6 class="text-uppercase small fw-bold opacity-75">Active Members</h6>
                <h2 class="mb-0 fw-bold"><?= $stats['active'] ?? 0 ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-0">
        <div class="row align-items-center">
            <div class="col"><h5 class="mb-0 fw-bold text-indigo">Faculty Directory</h5></div>
            <div class="col-auto"><button class="btn btn-indigo shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#facultyModal"><i class="bi bi-person-plus-fill me-2"></i>Add Faculty</button></div>
        </div>
    </div>
    <div class="card-body">
        <?php if($msg): ?><div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4"><?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Faculty Member</th>
                        <th>Department</th>
                        <th>Employee ID</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($faculty as $f): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle me-3"><?= strtoupper(substr($f['name'], 0, 1)) ?></div>
                                <div><div class="fw-bold text-dark"><?= htmlspecialchars($f['name']) ?></div><div class="small text-muted"><?= htmlspecialchars($f['email']) ?></div></div>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-indigo border fw-normal"><?= htmlspecialchars($f['dept_name'] ?? 'General') ?></span></td>
                        <td><code><?= htmlspecialchars($f['identity_no']) ?></code></td>
                        <td class="small text-muted"><?= htmlspecialchars($f['phone'] ?: 'N/A') ?></td>
                        <td><span class="badge rounded-pill bg-<?= $f['is_active'] ? 'success-subtle text-success' : 'danger-subtle text-danger' ?>"><?= $f['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-icon text-indigo me-1" onclick='editFaculty(<?= json_encode($f) ?>)'><i class="bi bi-pencil-square"></i></button>
                            <a href="?delete=<?= $f['id'] ?>" class="btn btn-icon text-danger" onclick="return confirm('Remove this faculty member permanently?')"><i class="bi bi-trash3"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($faculty)): ?><tr><td colspan="6" class="text-center py-5 text-muted">No faculty members found. Click "Add Faculty" to begin.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Faculty Modal -->
<div class="modal fade" id="facultyModal" tabindex="-1">
    <div class="modal-dialog modal-lg border-0 shadow">
        <form method="POST" class="modal-content border-0">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold text-indigo" id="mTitle">Registry: New Faculty Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="fId">
                <div class="row g-4">
                    <div class="col-md-6"><label class="form-label fw-bold">Full Name</label><input type="text" name="name" id="fName" class="form-control" placeholder="Prof. John Doe" required></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Department</label><select name="dept_id" id="fDept" class="form-select" required><option value="">-- Choose Dept --</option><?php foreach($depts as $d): ?><option value="<?= $d['id'] ?>"><?= $d['dept_name'] ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-6"><label class="form-label fw-bold">University Email</label><input type="email" name="email" id="fEmail" class="form-control" placeholder="faculty@university.edu" required></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Employee/National ID</label><input type="text" name="identity_no" id="fIdentity" class="form-control" placeholder="FAC-00XX" required></div>
                    <div class="col-md-6"><label class="form-label fw-bold">Phone Number</label><input type="text" name="phone" id="fPhone" class="form-control" placeholder="0300-1234567"></div>
                    <div class="col-12" id="stGrp" style="display:none"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" id="fActive" checked><label class="form-check-label ms-2">Account active and accessible</label></div></div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0"><button type="submit" class="btn btn-indigo shadow-sm px-5 fw-bold">Save Record</button></div>
        </form>
    </div>
</div>

<style>
.avatar-circle { width: 40px; height: 40px; background: #e0e7ff; color: #4e73df; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; }
.bg-indigo { background-color: #4e73df !important; }
.text-indigo { color: #4e73df !important; }
.btn-indigo { background-color: #4e73df; color: white; border: none; }
.btn-indigo:hover { background-color: #2e59d9; color: white; }
.btn-icon { background: none; border: none; padding: 0.25rem 0.5rem; border-radius: 0.35rem; transition: background 0.2s; }
.btn-icon:hover { background: #f8f9fc; }
.bg-success-subtle { background-color: #d1fae5; }
.bg-danger-subtle { background-color: #fee2e2; }
</style>

<script>
function editFaculty(f) {
    document.getElementById('mTitle').innerText = 'Registry: Edit Faculty Record';
    document.getElementById('fId').value = f.id;
    document.getElementById('fName').value = f.name;
    document.getElementById('fEmail').value = f.email;
    document.getElementById('fIdentity').value = f.identity_no;
    document.getElementById('fPhone').value = f.phone;
    document.getElementById('fDept').value = f.dept_id;
    document.getElementById('stGrp').style.display = 'block';
    document.getElementById('fActive').checked = (f.is_active == 1);
    bootstrap.Modal.getOrCreateInstance(document.getElementById('facultyModal')).show();
}
document.getElementById('facultyModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('mTitle').innerText = 'Registry: New Faculty Member';
    document.getElementById('fId').value = '';
    document.getElementById('stGrp').style.display = 'none';
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
