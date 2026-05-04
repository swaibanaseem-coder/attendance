<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = ''; $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $reg = $_POST['registration_no'] ?? '';
    $identity = $_POST['identity_no'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $dept_id = $_POST['dept_id'] ?? null;
    $section_id = $_POST['section_id'] ?? null;
    $active = isset($_POST['is_active']) ? 1 : 0;

    if ($action === 'enroll') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, registration_no=?, identity_no=?, phone=?, dept_id=?, is_active=? WHERE id=? AND role='student'");
            if ($stmt->execute([$name, $email, $reg, $identity, $phone, $dept_id, $active, $id])) {
                $msg = "Student academic records updated.";
                log_activity($pdo, "UPDATE_STUDENT", "Updated student: $name ($reg)");
            }
        } else {
            $pass = password_hash('student123', PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, registration_no, identity_no, phone, is_active, dept_id) VALUES (?, ?, ?, 'student', ?, ?, ?, 1, ?)");
                $stmt->execute([$name, $email, $pass, $reg, $identity, $phone, $dept_id]);
                $msg = "Student enrolled successfully. Pass: <b>student123</b>";
                log_activity($pdo, "CREATE_STUDENT", "Enrolled student: $name ($reg)");
            } catch (Exception $e) { $error = "Duplicate Entry (Email/Reg No/CNIC)."; }
        }
    }
}

if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    // Clear out blocking foreign keys from old legacy logs/enrollments
    $pdo->prepare("DELETE FROM enrollments WHERE student_id=?")->execute([$del_id]);
    $pdo->prepare("DELETE FROM attendance WHERE student_id=?")->execute([$del_id]);
    $pdo->prepare("DELETE FROM parent_student WHERE student_id=?")->execute([$del_id]);
    
    $pdo->prepare("DELETE FROM users WHERE id=? AND role='student'")->execute([$del_id]);
    $msg = "Student records purged.";
    log_activity($pdo, "DELETE_STUDENT", "Removed student ID: " . $_GET['delete']);
}

// Data Fetching
$depts = $pdo->query("SELECT * FROM departments ORDER BY dept_name ASC")->fetchAll();
$sections = $pdo->query("SELECT s.*, c.course_name, c.dept_id FROM sections s JOIN courses c ON s.course_id = c.id ORDER BY c.course_name, s.section_name")->fetchAll();
$students = $pdo->query("SELECT u.*, d.dept_name FROM users u LEFT JOIN departments d ON u.dept_id = d.id WHERE u.role='student' ORDER BY u.registration_no DESC")->fetchAll();
$std_stats = $pdo->query("SELECT COUNT(*) as total, SUM(CASE WHEN is_active=1 THEN 1 ELSE 0 END) as active FROM users WHERE role='student'")->fetch();
?>

<div class="row g-4 mb-4">
    <div class="col-md-3"><div class="card border-0 shadow-sm bg-success text-white px-3 py-4 text-center"><h6>Active Students</h6><h2 class="fw-bold mb-0"><?= $std_stats['active'] ?? 0 ?></h2></div></div>
    <div class="col-md-3"><div class="card border-0 shadow-sm bg-indigo text-white px-3 py-4 text-center"><h6>Total Enrollment</h6><h2 class="fw-bold mb-0"><?= $std_stats['total'] ?></h2></div></div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="card-header bg-white py-3 border-0 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <h5 class="mb-0 fw-bold text-success">Student Management</h5>
        <div class="d-flex gap-2">
            <div class="input-group shadow-sm" style="max-width:300px">
                <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
                <input type="text" id="stdSearch" class="form-control border-0" placeholder="Filter by Name/Roll No..." onkeyup="filterTable('stdSearch', 'stdTable')">
            </div>
            <button class="btn btn-outline-success border-0 px-3 shadow-sm bg-white" onclick="ExportUtil.toExcel('stdTable', 'Students_Record.csv')"><i class="bi bi-file-earmark-excel-fill"></i></button>
            <button class="btn btn-success px-4" data-bs-toggle="modal" data-bs-target="#stdModal"><i class="bi bi-person-plus-fill me-2"></i>New Enrollment</button>
        </div>
    </div>
    <div class="card-body">
        <?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><?= $msg ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><?= $error ?></div><?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="stdTable">
                <thead class="table-light"><tr><th>Registration</th><th>Full Name</th><th>Department</th><th>Contact</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    <?php foreach($students as $s): ?>
                    <tr>
                        <td class="fw-bold text-success"><code><?= htmlspecialchars($s['registration_no']) ?></code></td>
                        <td><div class="fw-bold"><?= htmlspecialchars($s['name']) ?></div><div class="small text-muted"><?= htmlspecialchars($s['email']) ?></div></td>
                        <td><span class="badge bg-light text-success border fw-normal"><?= htmlspecialchars($s['dept_name'] ?: 'N/A') ?></span></td>
                        <td class="small text-muted"><?= htmlspecialchars($s['phone'] ?: 'N/A') ?><br><?= htmlspecialchars($s['identity_no']) ?></td>
                        <td><span class="badge rounded-pill bg-<?= $s['is_active'] ? 'success' : 'danger' ?>"><?= $s['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-success border-0 me-1" onclick='editStd(<?= json_encode($s) ?>)'><i class="bi bi-pencil-fill"></i></button>
                            <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Archive Student Record?')"><i class="bi bi-trash-fill"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Student Modal -->
<div class="modal fade" id="stdModal" tabindex="-1">
    <div class="modal-dialog modal-lg"><form method="POST" class="modal-content border-0 shadow">
        <div class="modal-header border-0 bg-light p-4"><h5 class="fw-bold text-success" id="sHead">Admission Registry: New Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body p-4"><div class="row g-4">
            <input type="hidden" name="action" value="enroll"><input type="hidden" name="id" id="sId">
            <div class="col-md-6"><label class="form-label fw-bold small">Reg Number</label><input type="text" name="registration_no" id="sReg" class="form-control bg-light" placeholder="2024-CS-00" required></div>
            <div class="col-md-6"><label class="form-label fw-bold small">Department</label><select name="dept_id" id="sDept" class="form-select bg-light" required><option value="">-- Select Dept --</option><?php foreach($depts as $d): ?><option value="<?= $d['id'] ?>"><?= $d['dept_name'] ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label fw-bold small">Full Legal Name</label><input type="text" name="name" id="sName" class="form-control bg-light" required></div>
            <div class="col-md-6"><label class="form-label fw-bold small">Institution Email</label><input type="email" name="email" id="sEmail" class="form-control bg-light" required></div>
            <div class="col-md-6"><label class="form-label fw-bold small">ID Card / CNIC</label><input type="text" name="identity_no" id="sCNIC" class="form-control bg-light" required></div>
            <div class="col-md-6"><label class="form-label fw-bold small">Contact Number</label><input type="text" name="phone" id="sPhone" class="form-control bg-light"></div>
            <div class="col-12" id="stStat" style="display:none"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" id="sActive" checked><label class="form-check-label ms-2">Account is active and verified</label></div></div>
        </div></div>
        <div class="modal-footer border-0 p-4 pt-0"><button type="submit" class="btn btn-success px-5 fw-bold shadow-sm">Save Student Details</button></div>
    </form></div>
</div>

<style>
.bg-indigo { background: #4e73df; }
.bg-success-subtle { background: #ecfdf5; color: #10b981; }
</style>

<script src="<?= BASE_URL ?>assets/js/table_utility.js"></script>
<script>
function editStd(s) {
    document.getElementById('sHead').innerText = 'Admission Registry: Update Info';
    document.getElementById('sId').value = s.id;
    document.getElementById('sReg').value = s.registration_no;
    document.getElementById('sName').value = s.name;
    document.getElementById('sEmail').value = s.email;
    document.getElementById('sDept').value = s.dept_id || '';
    document.getElementById('sCNIC').value = s.identity_no;
    document.getElementById('sPhone').value = s.phone;
    document.getElementById('stStat').style.display = 'block';
    document.getElementById('sActive').checked = (s.is_active == 1);
    bootstrap.Modal.getOrCreateInstance(document.getElementById('stdModal')).show();
}

</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
