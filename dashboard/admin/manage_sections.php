<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = ''; $error = '';

// 1. Handle CRUD Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $name = $_POST['section_name'] ?? '';
    $course_id = $_POST['course_id'] ?? null;

    if ($action === 'save') {
        try {
            if ($id) {
                $stmt = $pdo->prepare("UPDATE sections SET section_name=?, course_id=? WHERE id=?");
                $stmt->execute([$name, $course_id, $id]);
                $msg = "Section updated successfully.";
                log_activity($pdo, "UPDATE_SECTION", "Updated section: $name");
            } else {
                $stmt = $pdo->prepare("INSERT INTO sections (section_name, course_id) VALUES (?, ?)");
                $stmt->execute([$name, $course_id]);
                $msg = "New section created.";
                log_activity($pdo, "CREATE_SECTION", "Added section: $name");
            }
        } catch (Exception $e) { $error = "Error: " . $e->getMessage(); }
    }
}

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM sections WHERE id=?");
        $stmt->execute([$_GET['delete']]);
        $msg = "Section deleted.";
    } catch (Exception $e) { $error = "Cannot delete: This section has active subject assignments or student enrollments."; }
}

// 2. Fetch Data
$degrees = $pdo->query("SELECT id, course_name FROM courses ORDER BY course_name")->fetchAll();
$sections = $pdo->query("SELECT s.*, c.course_name,
                        (SELECT COUNT(*) FROM student_enrollments WHERE section_id = s.id) as total_students
                        FROM sections s 
                        JOIN courses c ON s.course_id = c.id 
                        ORDER BY c.course_name, s.section_name")->fetchAll();
?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-grid-3x3-gap-fill me-2"></i>Manage Academic Sections</h5>
        <button class="btn btn-indigo shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#sectionModal"><i class="bi bi-plus-circle me-2"></i>Create New Section</button>
    </div>
    <div class="card-body">
        <?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><?= $msg ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><?= $error ?></div><?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Section Name</th>
                        <th>Degree Program</th>
                        <th class="text-center">Enrolled Students</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($sections as $s): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($s['section_name']) ?></div>
                            <div class="small text-muted">ID: #<?= $s['id'] ?></div>
                        </td>
                        <td><span class="badge bg-indigo-subtle text-indigo border fw-normal"><?= htmlspecialchars($s['course_name']) ?></span></td>
                        <td class="text-center"><span class="badge rounded-pill bg-light text-dark border"><?= $s['total_students'] ?></span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-icon text-indigo me-1" onclick='editSection(<?= json_encode($s) ?>)'><i class="bi bi-pencil-square"></i></button>
                            <a href="?delete=<?= $s['id'] ?>" class="btn btn-icon text-danger" onclick="return confirm('Confirm deletion?')"><i class="bi bi-trash3"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Section Modal -->
<div class="modal fade" id="sectionModal" tabindex="-1">
    <div class="modal-dialog modal-md border-0 shadow">
        <form method="POST" class="modal-content border-0">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold text-indigo" id="mTitle">Register: New Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="sId">
                <div class="mb-4">
                    <label class="form-label fw-bold small">Section Label</label>
                    <input type="text" name="section_name" id="sName" class="form-control" placeholder="e.g. BSCS-8A" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">Associated Degree Program</label>
                    <select name="course_id" id="sCourse" class="form-select" required>
                        <option value="">-- Select Degree --</option>
                        <?php foreach($degrees as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= $d['course_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-indigo shadow-sm px-5 fw-bold w-100 py-2">Save Section Info</button>
            </div>
        </form>
    </div>
</div>

<style>
.text-indigo { color: #4e73df; }
.bg-indigo-subtle { background-color: #eef2ff !important; }
.btn-indigo { background-color: #4e73df; color: white; }
.btn-icon { background: none; border: none; padding: 5px 10px; border-radius: 5px; }
.btn-icon:hover { background: #f8f9fc; }
</style>

<script>
function editSection(s) {
    document.getElementById('mTitle').innerText = 'Register: Edit Section';
    document.getElementById('sId').value = s.id;
    document.getElementById('sName').value = s.section_name;
    document.getElementById('sCourse').value = s.course_id;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('sectionModal')).show();
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
