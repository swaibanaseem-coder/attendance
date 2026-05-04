<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = ''; $error = '';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $name = $_POST['dept_name'] ?? '';
    $code = $_POST['dept_code'] ?? '';

    if ($action === 'save') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE departments SET dept_name=?, dept_code=? WHERE id=?");
            if ($stmt->execute([$name, $code, $id])) {
                $msg = "Department updated successfully.";
                log_activity($pdo, "UPDATE_DEPT", "Updated department: $name ($code)");
            }
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO departments (dept_name, dept_code) VALUES (?, ?)");
                $stmt->execute([$name, $code]);
                $msg = "New department added successfully.";
                log_activity($pdo, "CREATE_DEPT", "Added department: $name ($code)");
            } catch (Exception $e) { $error = "Error: Duplicate department details."; }
        }
    }
}

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM departments WHERE id=?");
        if ($stmt->execute([$_GET['delete']])) {
            $msg = "Department removed from system.";
            log_activity($pdo, "DELETE_DEPT", "Removed department ID: " . $_GET['delete']);
        }
    } catch (Exception $e) { $error = "Constraint Error: Highly likely this department has linked users or courses."; }
}

// Fetch Data
$departments = $pdo->query("SELECT d.*, 
    (SELECT COUNT(*) FROM users WHERE dept_id = d.id AND role='teacher') as faculty_count,
    (SELECT COUNT(*) FROM courses WHERE dept_id = d.id) as course_count
    FROM departments d ORDER BY d.dept_name ASC")->fetchAll();
?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-building me-2"></i>Manage Departments</h5>
        <button class="btn btn-indigo shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#deptModal"><i class="bi bi-plus-circle me-2"></i>Create New Dept</button>
    </div>
    <div class="card-body">
        <?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><?= $msg ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><?= $error ?></div><?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Department Name</th>
                        <th>Code</th>
                        <th class="text-center">Active Faculty</th>
                        <th class="text-center">Offered courses</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($departments as $d): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark"><?= htmlspecialchars($d['dept_name']) ?></td>
                        <td><code class="px-2 py-1 bg-light rounded text-primary"><?= htmlspecialchars($d['dept_code']) ?></code></td>
                        <td class="text-center"><span class="badge rounded-pill bg-primary-subtle text-primary"><?= $d['faculty_count'] ?></span></td>
                        <td class="text-center"><span class="badge rounded-pill bg-success-subtle text-success"><?= $d['course_count'] ?></span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-icon text-indigo me-1" onclick='editDept(<?= json_encode($d) ?>)'><i class="bi bi-pencil-square"></i></button>
                            <a href="?delete=<?= $d['id'] ?>" class="btn btn-icon text-danger" onclick="return confirm('Note: Deletion will fail if links exist. Proceed?')"><i class="bi bi-trash3"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Dept Modal -->
<div class="modal fade" id="deptModal" tabindex="-1">
    <div class="modal-dialog border-0 shadow">
        <form method="POST" class="modal-content border-0">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold text-indigo" id="mTitle">Register: New University Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="dId">
                <div class="mb-4">
                    <label class="form-label fw-bold small">Department Name</label>
                    <input type="text" name="dept_name" id="dName" class="form-control" placeholder="e.g. Faculty of Computing" required>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold small">Department Abbreviation/Code</label>
                    <input type="text" name="dept_code" id="dCode" class="form-control" placeholder="e.g. FOC" required>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-indigo shadow-sm px-5 fw-bold w-100 py-2">Save Department Registry</button>
            </div>
        </form>
    </div>
</div>

<style>
.bg-primary-subtle { background-color: #e0e7ff; }
.bg-success-subtle { background-color: #d1fae5; }
.text-indigo { color: #4e73df; }
.btn-indigo { background-color: #4e73df; color: white; }
.btn-icon { background: none; border: none; padding: 0.25rem 0.5rem; border-radius: 0.35rem; transition: background 0.2s; }
.btn-icon:hover { background: #f8f9fc; }
</style>

<script>
function editDept(d) {
    document.getElementById('mTitle').innerText = 'Register: Edit Department Details';
    document.getElementById('dId').value = d.id;
    document.getElementById('dName').value = d.dept_name;
    document.getElementById('dCode').value = d.dept_code;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('deptModal')).show();
}
document.getElementById('deptModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('mTitle').innerText = 'Register: New University Department';
    document.getElementById('dId').value = '';
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
