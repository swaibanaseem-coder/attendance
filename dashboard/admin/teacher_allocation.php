<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = ''; $error = '';

// 1. Handle CRUD Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $teacher_id = $_POST['teacher_id'] ?? null;
    $subject_id = $_POST['subject_id'] ?? null;

    if ($action === 'save') {
        try {
            if ($id) {
                $stmt = $pdo->prepare("UPDATE teacher_allocations SET teacher_id=?, subject_id=? WHERE id=?");
                $stmt->execute([$teacher_id, $subject_id, $id]);
                $msg = "Allocation updated.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO teacher_allocations (teacher_id, subject_id) VALUES (?, ?)");
                $stmt->execute([$teacher_id, $subject_id]);
                $msg = "Teacher allocated to subject.";
            }
        } catch (Exception $e) { $error = "Error: This teacher is already allocated to this subject."; }
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM teacher_allocations WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    $msg = "Allocation removed.";
}

// 2. Fetch Data
$teachers = $pdo->query("SELECT id, name FROM users WHERE role='teacher' AND is_active=1 ORDER BY name")->fetchAll();
$subjects = $pdo->query("SELECT id, subject_name, subject_code FROM subjects ORDER BY subject_name")->fetchAll();
$allocations = $pdo->query("SELECT ta.*, u.name as teacher_name, s.subject_name, s.subject_code 
                            FROM teacher_allocations ta 
                            JOIN users u ON ta.teacher_id = u.id 
                            JOIN subjects s ON ta.subject_id = s.id 
                            ORDER BY u.name, s.subject_name")->fetchAll();
?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-person-badge-fill me-2"></i>Faculty-Subject Allocation</h5>
        <button class="btn btn-indigo shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#allocModal"><i class="bi bi-plus-circle me-2"></i>New Allocation</button>
    </div>
    <div class="card-body">
        <?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><?= $msg ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><?= $error ?></div><?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Teacher Name</th>
                        <th>Allocated Subject</th>
                        <th>Code</th>
                        <th>Allocation Date</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($allocations as $a): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-dark"><?= htmlspecialchars($a['teacher_name']) ?></td>
                        <td><div class="fw-bold"><?= htmlspecialchars($a['subject_name']) ?></div></td>
                        <td><code><?= htmlspecialchars($a['subject_code']) ?></code></td>
                        <td class="small text-muted"><?= date('d M Y', strtotime($a['allocated_at'])) ?></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-icon text-indigo me-1" onclick='editAlloc(<?= json_encode($a) ?>)'><i class="bi bi-pencil-square"></i></button>
                            <a href="?delete=<?= $a['id'] ?>" class="btn btn-icon text-danger" onclick="return confirm('Remove allocation?')"><i class="bi bi-trash3"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="allocModal" tabindex="-1">
    <div class="modal-dialog border-0 shadow">
        <form method="POST" class="modal-content border-0">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold text-indigo" id="mTitle">Subject Allocation Registry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" value="save"><input type="hidden" name="id" id="aId">
                <div class="mb-4">
                    <label class="form-label fw-bold small">Select Faculty Teacher</label>
                    <select name="teacher_id" id="aTeacher" class="form-select" required>
                        <option value="">-- Choose Teacher --</option>
                        <?php foreach($teachers as $t): ?><option value="<?= $t['id'] ?>"><?= $t['name'] ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold small">Select Global Subject</label>
                    <select name="subject_id" id="aSubject" class="form-select" required>
                        <option value="">-- Choose Subject --</option>
                        <?php foreach($subjects as $s): ?><option value="<?= $s['id'] ?>"><?= $s['subject_name'] ?> (<?= $s['subject_code'] ?>)</option><?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-indigo shadow-sm px-5 fw-bold w-100 py-2">Confirm Allocation</button>
            </div>
        </form>
    </div>
</div>

<style>
.text-indigo { color: #4e73df; }
.btn-indigo { background-color: #4e73df; color: white; }
.btn-icon { background: none; border: none; padding: 5px 10px; border-radius: 5px; }
.btn-icon:hover { background: #f8f9fc; }
.bg-indigo-subtle { background-color: #eef2ff !important; }
</style>

<script>
function editAlloc(a) {
    document.getElementById('mTitle').innerText = 'Edit Subject Allocation';
    document.getElementById('aId').value = a.id;
    document.getElementById('aTeacher').value = a.teacher_id;
    document.getElementById('aSubject').value = a.subject_id;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('allocModal')).show();
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
