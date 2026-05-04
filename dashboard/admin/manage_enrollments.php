<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = '';
$error = '';

// 1. Handle Enrollment Processing
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'enroll') {
    $degree_id = $_POST['degree_id'] ?? null;
    $subject_id = $_POST['subject_id'] ?? null;
    $section_id = $_POST['section_id'] ?? null;
    $student_ids = $_POST['students'] ?? [];

    if ($subject_id && $section_id && $degree_id) {
        try {
            $course_id = $degree_id;
            if ($course_id) {
                $pdo->beginTransaction();
                
                // Clear existing enrollments for this specific SUBJECT and SECTION
                $delStmt = $pdo->prepare("DELETE FROM student_enrollments WHERE subject_id = ? AND section_id = ?");
                $delStmt->execute([$subject_id, $section_id]);

                // Insert all checked students
                $insStmt = $pdo->prepare("INSERT INTO student_enrollments (student_id, subject_id, course_id, section_id) VALUES (?, ?, ?, ?)");
                foreach ($student_ids as $sid) {
                    $insStmt->execute([$sid, $subject_id, $course_id, $section_id]);
                }

                $pdo->commit();
                $msg = "Enrollments updated successfully for the selected subject.";
                log_activity($pdo, "ENROLL_SUBJECT", "Updated enrollments for Subject ID: $subject_id, Section ID: $section_id");
            } else { $error = "Invalid subject selected."; }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = "System Error: " . $e->getMessage();
        }
    } else { $error = "Missing subject or section selection."; }
}

// 2. Fetch Data for Filters
$degrees = $pdo->query("SELECT id, course_name FROM courses ORDER BY course_name")->fetchAll();

$selected_degree = $_GET['degree'] ?? null;
$selected_subject = $_GET['subject'] ?? null;
$selected_section = $_GET['section'] ?? null;

$subjects = [];
if ($selected_degree) {
    $subjects = $pdo->prepare("SELECT DISTINCT s.id, s.subject_name 
                               FROM subjects s 
                               JOIN subject_assignments sa ON s.id = sa.subject_id 
                               JOIN sections sec ON sa.section_id = sec.id 
                               WHERE sec.course_id = ? 
                               ORDER BY s.subject_name");
    $subjects->execute([$selected_degree]);
    $subjects = $subjects->fetchAll();
}

$sections = [];
if ($selected_subject) {
    $sections = $pdo->prepare("SELECT DISTINCT sec.id, sec.section_name 
                                FROM sections sec 
                                JOIN subject_assignments sa ON sec.id = sa.section_id 
                                WHERE sa.subject_id = ?");
    $sections->execute([$selected_subject]);
    $sections = $sections->fetchAll();
}

$students = [];
$enrolled_ids = [];

if ($selected_degree && $selected_subject && $selected_section) {
    // Load all students in this degree's department
    $stuStmt = $pdo->prepare("SELECT u.id, u.name, u.registration_no, u.email 
                               FROM users u 
                               JOIN courses c ON u.dept_id = c.dept_id
                               WHERE u.role = 'student' AND c.id = ? 
                               ORDER BY u.registration_no ASC");
    $stuStmt->execute([$selected_degree]);
    $students = $stuStmt->fetchAll();

    // Load currently enrolled IDs for this specific SUBJECT and SECTION
    $enrStmt = $pdo->prepare("SELECT student_id FROM student_enrollments WHERE subject_id = ? AND section_id = ?");
    $enrStmt->execute([$selected_subject, $selected_section]);
    $enrolled_ids = $enrStmt->fetchAll(PDO::FETCH_COLUMN);
}
?>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-funnel-fill me-2"></i>Subject Enrollment Filter</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-bold">1. Select Degree</label>
                <select name="degree" class="form-select" onchange="this.form.submit()" required>
                    <option value="">-- Choose Degree --</option>
                    <?php foreach($degrees as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= ($selected_degree == $d['id']) ? 'selected' : '' ?>><?= htmlspecialchars($d['course_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">2. Select Subject</label>
                <select name="subject" class="form-select" onchange="this.form.submit()" <?= empty($subjects) ? 'disabled' : '' ?> required>
                    <option value="">-- Choose Subject --</option>
                    <?php foreach($subjects as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= ($selected_subject == $s['id']) ? 'selected' : '' ?>><?= htmlspecialchars($s['subject_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">3. Select Section</label>
                <select name="section" class="form-select" onchange="this.form.submit()" <?= empty($sections) ? 'disabled' : '' ?> required>
                    <option value="">-- Choose Section --</option>
                    <?php foreach($sections as $sec): ?>
                        <option value="<?= $sec['id'] ?>" <?= ($selected_section == $sec['id']) ? 'selected' : '' ?>><?= htmlspecialchars($sec['section_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-indigo w-100 fw-bold">Load</button>
            </div>
        </form>
    </div>
</div>

<?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><i class="bi bi-check-circle-fill me-2"></i><?= $msg ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $error ?></div><?php endif; ?>

<?php if($selected_section && $selected_subject): ?>
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Student Enrollment Roster</h5>
        <span class="badge bg-indigo-subtle text-indigo px-3 py-2 rounded-pill"><?= count($students) ?> Students Available</span>
    </div>
    <div class="card-body p-0">
        <form method="POST">
            <input type="hidden" name="action" value="enroll">
            <input type="hidden" name="degree_id" value="<?= htmlspecialchars($selected_degree) ?>">
            <input type="hidden" name="subject_id" value="<?= htmlspecialchars($selected_subject) ?>">
            <input type="hidden" name="section_id" value="<?= htmlspecialchars($selected_section) ?>">
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4" width="50"><input class="form-check-input" type="checkbox" id="selectAll" onclick="toggleAll(this)"></th>
                            <th>Registration No</th>
                            <th>Student Name</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $s): 
                            $isEnrolled = in_array($s['id'], $enrolled_ids);
                        ?>
                        <tr class="<?= $isEnrolled ? 'table-success-subtle' : '' ?>">
                            <td class="ps-4"><input class="form-check-input student-chk" type="checkbox" name="students[]" value="<?= $s['id'] ?>" <?= $isEnrolled ? 'checked' : '' ?>></td>
                            <td><code><?= htmlspecialchars($s['registration_no']) ?></code></td>
                            <td class="fw-bold"><?= htmlspecialchars($s['name']) ?></td>
                            <td class="text-center">
                                <?= $isEnrolled ? '<span class="badge bg-success shadow-sm">Enrolled</span>' : '<span class="badge bg-light text-muted border">Unenrolled</span>' ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-4 bg-light border-top text-end">
                <button type="submit" class="btn btn-success btn-lg px-5 fw-bold shadow-sm rounded-pill">Update Subject Enrollments</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<style>
.text-indigo { color: #4e73df; }
.btn-indigo { background-color: #4e73df; color: white; border: none; }
.bg-indigo-subtle { background-color: #eef2ff !important; }
.table-success-subtle { background-color: #f0fdf4 !important; }
</style>

<script>
function toggleAll(source) {
    document.querySelectorAll('.student-chk').forEach(chk => {
        chk.checked = source.checked;
        const tr = chk.closest('tr');
        if (source.checked) tr.classList.add('table-success-subtle');
        else tr.classList.remove('table-success-subtle');
    });
}
document.querySelectorAll('.student-chk').forEach(chk => {
    chk.addEventListener('change', function() {
        const tr = this.closest('tr');
        if (this.checked) tr.classList.add('table-success-subtle');
        else tr.classList.remove('table-success-subtle');
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
