<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = ''; $error = '';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $subject_id = $_POST['subject_id'] ?? null;
    $section_id = $_POST['section_id'] ?? null;

    if ($action === 'save') {
        try {
            if ($id) {
                $stmt = $pdo->prepare("UPDATE subject_assignments SET subject_id=?, section_id=? WHERE id=?");
                $stmt->execute([$subject_id, $section_id, $id]);
                $msg = "Assignment updated.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO subject_assignments (subject_id, section_id) VALUES (?, ?)");
                $stmt->execute([$subject_id, $section_id]);
                $msg = "Subject assigned to section.";
            }
        } catch (Exception $e) { $error = "Error: This subject is already assigned to this section."; }
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM subject_assignments WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    $msg = "Assignment removed.";
}

// Fetch Data
$subjects = $pdo->query("SELECT id, subject_name, subject_code FROM subjects ORDER BY subject_name")->fetchAll();
$sections = $pdo->query("SELECT s.id, s.section_name, c.course_name FROM sections s JOIN courses c ON s.course_id = c.id ORDER BY c.course_name, s.section_name")->fetchAll();
$assignments = $pdo->query("SELECT sa.*, s.subject_name, s.subject_code, sec.section_name, c.course_name 
                            FROM subject_assignments sa 
                            JOIN subjects s ON sa.subject_id = s.id 
                            JOIN sections sec ON sa.section_id = sec.id 
                            JOIN courses c ON sec.course_id = c.id
                            ORDER BY c.course_name, sec.section_name, s.subject_name ASC")->fetchAll();
?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-link-45deg me-2"></i>Subject-Section Assignment</h5>
        <button class="btn btn-indigo shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#assignModal"><i class="bi bi-plus-circle me-2"></i>New Assignment</button>
    </div>
    <div class="card-body">
        <?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><?= $msg ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><?= $error ?></div><?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Degree / Section</th>
                        <th>Subject Title</th>
                        <th>Subject Code</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $curr_sec = '';
                    foreach($assignments as $a): 
                        if ($curr_sec !== $a['course_name'] . ' - ' . $a['section_name']):
                            $curr_sec = $a['course_name'] . ' - ' . $a['section_name'];
                    ?>
                        <tr class="table-light"><td colspan="4" class="ps-4 fw-bold text-indigo small text-uppercase bg-indigo-subtle"><?= $curr_sec ?></td></tr>
                    <?php endif; ?>
                    <tr>
                        <td class="ps-4 small text-muted"><?= $a['course_name'] ?> - <?= $a['section_name'] ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($a['subject_name']) ?></td>
                        <td><code><?= htmlspecialchars($a['subject_code']) ?></code></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-icon text-indigo me-1" onclick='editAssign(<?= json_encode($a) ?>)'><i class="bi bi-pencil-square"></i></button>
                            <a href="?delete=<?= $a['id'] ?>" class="btn btn-icon text-danger" onclick="return confirm('Remove assignment?')"><i class="bi bi-trash3"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog border-0 shadow">
        <form method="POST" class="modal-content border-0">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold text-indigo" id="mTitle">Assign Subject to Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" value="save"><input type="hidden" name="id" id="aId">
                <div class="mb-4">
                    <label class="form-label fw-bold small">Select Subject (Global)</label>
                    <select name="subject_id" id="aSubject" class="form-select" required>
                        <option value="">-- Choose Subject --</option>
                        <?php foreach($subjects as $s): ?><option value="<?= $s['id'] ?>"><?= $s['subject_name'] ?> (<?= $s['subject_code'] ?>)</option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold small">Target Section (Academic Group)</label>
                    <select name="section_id" id="aSection" class="form-select" required>
                        <option value="">-- Choose Section --</option>
                        <?php foreach($sections as $sec): ?><option value="<?= $sec['id'] ?>"><?= $sec['course_name'] ?> - <?= $sec['section_name'] ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-indigo shadow-sm px-5 fw-bold w-100 py-2">Save Assignment</button>
            </div>
        </form>
    </div>
</div>

<style>
.text-indigo { color: #4e73df; }
.btn-indigo { background-color: #4e73df; color: white; }
.btn-icon { background: none; border: none; padding: 5px 10px; border-radius: 5px; }
.btn-icon:hover { background: #f8f9fc; }
.bg-indigo-subtle { background-color: #f0f4ff !important; }
</style>

<script>
function editAssign(a) {
    document.getElementById('mTitle').innerText = 'Edit Assignment';
    document.getElementById('aId').value = a.id;
    document.getElementById('aSubject').value = a.subject_id;
    document.getElementById('aSection').value = a.section_id;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('assignModal')).show();
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
