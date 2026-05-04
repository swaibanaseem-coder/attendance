<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = ''; $error = '';

// Handle Time-Limited Edit Check (24 hours)
$is_editable = true;
if (isset($_POST['attendance_date'])) {
    $target_date = strtotime($_POST['attendance_date']);
    $twenty_four_hours_ago = strtotime('-24 hours');
    if ($target_date < $twenty_four_hours_ago && $_SESSION['role'] !== 'super_admin') {
        $is_editable = false;
        $error = "Access Denied: Attendance for dates older than 24 hours can only be modified by administrators.";
    }
}

// 1. Process Attendance Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance']) && $is_editable) {
    $date = $_POST['attendance_date'];
    $asgn_id = $_POST['assignment_id'];
    $teacher_id = $_SESSION['user_id'];
    
    try {
        // Security Check: Verify teacher is allocated to the subject of this assignment
        $check_stmt = $pdo->prepare("SELECT ta.id 
                                     FROM teacher_allocations ta
                                     JOIN subject_assignments sa ON ta.subject_id = sa.subject_id
                                     WHERE sa.id = ? AND ta.teacher_id = ?");
        $check_stmt->execute([$asgn_id, $teacher_id]);
        if (!$check_stmt->fetch() && $_SESSION['role'] !== 'super_admin') {
            throw new Exception("Security Breach: You are not allocated to this degree program.");
        }

        $pdo->beginTransaction();
        foreach ($_POST['attendance'] as $std_id => $status) {
            $stmt = $pdo->prepare("INSERT INTO attendance (assignment_id, student_id, attendance_date, status, marked_by) 
                                   VALUES (?, ?, ?, ?, ?) 
                                   ON DUPLICATE KEY UPDATE status = ?, marked_by = ?");
            $stmt->execute([$asgn_id, $std_id, $date, $status, $teacher_id, $status, $teacher_id]);
        }
        $pdo->commit();
        $msg = "Attendance for <b>" . date('d-M-Y', strtotime($date)) . "</b> has been recorded successfully.";
        log_activity($pdo, "MARK_ATTENDANCE", "Marked attendance for assignment ID: $asgn_id on $date");
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "System Error: " . $e->getMessage();
    }
}

// REST OF THE FILE REMAINS THE SAME (Selection logic, Student fetch, etc.)
// Re-writing the full file with the time check integrated
$teacher_id = $_SESSION['user_id'];
$assignment_id = $_GET['assignment'] ?? null;

if ($_SESSION['role'] === 'super_admin') {
    $asgn_stmt = $pdo->prepare("SELECT sa.*, s.subject_name, sec.section_name 
                                FROM subject_assignments sa 
                                JOIN subjects s ON sa.subject_id = s.id 
                                JOIN sections sec ON sa.section_id = sec.id");
    $asgn_stmt->execute();
} else {
    $asgn_stmt = $pdo->prepare("SELECT sa.*, s.subject_name, sec.section_name 
                                FROM subject_assignments sa 
                                JOIN subjects s ON sa.subject_id = s.id 
                                JOIN sections sec ON sa.section_id = sec.id 
                                JOIN teacher_allocations ta ON s.id = ta.subject_id
                                WHERE ta.teacher_id = ?");
    $asgn_stmt->execute([$teacher_id]);
}
$my_classes = $asgn_stmt->fetchAll();

$students = [];
if ($assignment_id) {
    $std_stmt = $pdo->prepare("SELECT u.id, u.name, u.registration_no 
                                FROM users u 
                                JOIN student_enrollments e ON u.id = e.student_id 
                                JOIN subject_assignments sa ON e.section_id = sa.section_id AND e.subject_id = sa.subject_id
                                WHERE sa.id = ? AND u.role = 'student' AND u.is_active = 1
                                ORDER BY u.registration_no ASC");
    $std_stmt->execute([$assignment_id]);
    $students = $std_stmt->fetchAll();

    $current_date = date('Y-m-d');
    $existing_stmt = $pdo->prepare("SELECT student_id, status FROM attendance WHERE assignment_id = ? AND attendance_date = ?");
    $existing_stmt->execute([$assignment_id, $current_date]);
    $existing_records = $existing_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}
?>

<div class="row">
    <div class="col-12">
        <div class="card card-outline card-indigo shadow-sm border-0">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title fw-bold text-indigo"><i class="bi bi-calendar-check me-2"></i>Mark Daily Attendance</h5>
                <span class="badge bg-warning-subtle text-warning float-end"><i class="bi bi-clock-history me-1"></i> 24h Edit Policy</span>
            </div>
            <div class="card-body">
                <?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><?= $msg ?></div><?php endif; ?>
                <?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><?= $error ?></div><?php endif; ?>

                <form method="GET" class="row g-3 align-items-end mb-4 bg-light p-3 rounded-3 border">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Select Active Class Assignment</label>
                        <select name="assignment" class="form-select border-0 shadow-sm" onchange="this.form.submit()">
                            <option value="">-- Choose Subject & Section --</option>
                            <?php foreach($my_classes as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= ($assignment_id == $c['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['subject_name']) ?> — <?= htmlspecialchars($c['section_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>

                <?php if ($assignment_id): ?>
                <form method="POST">
                    <input type="hidden" name="assignment_id" value="<?= $assignment_id ?>">
                    <div class="row mb-4 align-items-center">
                        <div class="col-auto"><label class="fw-bold mb-0">Attendance Date:</label></div>
                        <div class="col-md-3"><input type="date" name="attendance_date" class="form-control border-indigo shadow-sm" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required></div>
                        <div class="col text-end"><span class="badge bg-indigo-subtle text-indigo p-2 px-3 fw-bold"><?= count($students) ?> Students Enrolled</span></div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-body-tertiary">
                                <tr>
                                    <th class="ps-4">Registration No</th>
                                    <th>Full Name</th>
                                    <th class="text-center" width="300">Attendance Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($students as $s): 
                                    $status = $existing_records[$s['id']] ?? 'P';
                                ?>
                                <tr>
                                    <td class="ps-4"><code><?= htmlspecialchars($s['registration_no']) ?></code></td>
                                    <td class="fw-bold text-dark"><?= htmlspecialchars($s['name']) ?></td>
                                    <td class="text-center">
                                        <div class="btn-group w-100 shadow-sm">
                                            <input type="radio" class="btn-check" name="attendance[<?= $s['id'] ?>]" id="p<?= $s['id'] ?>" value="P" <?= ($status == 'P') ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-success btn-sm" for="p<?= $s['id'] ?>">Present</label>
                                            <input type="radio" class="btn-check" name="attendance[<?= $s['id'] ?>]" id="a<?= $s['id'] ?>" value="A" <?= ($status == 'A') ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-danger btn-sm" for="a<?= $s['id'] ?>">Absent</label>
                                            <input type="radio" class="btn-check" name="attendance[<?= $s['id'] ?>]" id="l<?= $s['id'] ?>" value="L" <?= ($status == 'L') ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-warning btn-sm" for="l<?= $s['id'] ?>">Leave</label>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php if($is_editable): ?>
                    <div class="mt-4 p-3 bg-light rounded-3 text-end"><button type="submit" class="btn btn-indigo px-5 py-2 fw-bold shadow-sm rounded-pill">Save Attendance</button></div>
                    <?php endif; ?>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>