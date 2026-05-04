<?php
require_once __DIR__ . '/../../core/session.php'; // Needed for DB and Session

$child_id = $_GET['id'] ?? null;
if (!$child_id) {
    header("Location: my_children.php");
    exit;
}

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../core/logger.php';

$parent_id = $_SESSION['user_id'];

// 1. Fetch child basic info (Admin sees all, Parents see linked only)
if ($_SESSION['role'] === 'super_admin') {
    $verify = $pdo->prepare("SELECT u.name, u.registration_no, d.dept_name 
                             FROM users u
                             LEFT JOIN departments d ON u.dept_id = d.id
                             WHERE u.id = ? AND u.role = 'student'");
    $verify->execute([$child_id]);
} else {
    $verify = $pdo->prepare("SELECT u.name, u.registration_no, d.dept_name 
                             FROM users u
                             JOIN parent_student ps ON u.id = ps.student_id
                             LEFT JOIN departments d ON u.dept_id = d.id
                             WHERE ps.parent_id = ? AND ps.student_id = ?");
    $verify->execute([$parent_id, $child_id]);
}
$child = $verify->fetch(PDO::FETCH_ASSOC);

if (!$child) {
    echo "<div class='alert alert-danger m-4'>Error: Student record not found or you do not have permission to view it.</div>";
    require_once __DIR__ . '/../../includes/footer.php';
    exit;
}

// 2. Fetch specific attendance records
$stmt = $pdo->prepare("
    SELECT a.attendance_date, a.status, s.subject_name, c.course_name
    FROM attendance a
    JOIN subject_assignments sa ON a.assignment_id = sa.id
    JOIN subjects s ON sa.subject_id = s.id
    JOIN sections sec ON sa.section_id = sec.id
    JOIN courses c ON sec.course_id = c.id
    WHERE a.student_id = ?
    ORDER BY a.attendance_date DESC
");
$stmt->execute([$child_id]);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate metrics
$total = count($records);
$present = 0;
foreach($records as $r) {
    if ($r['status'] == 'P') $present++;
}
$percent = ($total > 0) ? round(($present / $total) * 100) : 0;
$badge_color = ($percent >= 75) ? 'success' : (($percent >= 60) ? 'warning' : 'danger');

?>

<div class="row g-4">
    <!-- Profile Header -->
    <div class="col-12">
        <div class="card bg-white border-0 shadow-sm rounded-4">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center">
                    <img src="<?= BASE_URL ?>assets/img/avatar.png" class="rounded-circle shadow-sm me-4" width="80" height="80">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($child['name']) ?></h4>
                        <div class="text-muted"><i class="bi bi-person-badge fw-bold text-indigo me-2"></i><?= htmlspecialchars($child['registration_no']) ?> | <?= htmlspecialchars($child['dept_name']) ?></div>
                    </div>
                </div>
                <div class="text-end border-start px-4">
                    <div class="small fw-bold text-muted mb-1">Total Attendance</div>
                    <div class="h2 fw-bold text-<?= $badge_color ?> mb-0"><?= $percent ?>%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-calendar3 me-2"></i>Detailed Attendance Log</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Course</th>
                                <th>Subject</th>
                                <th class="text-center pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($records)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">No attendance records found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($records as $r): 
                                    $status_html = '';
                                    if ($r['status'] == 'P') $status_html = '<span class="badge bg-success w-100 py-2">Present</span>';
                                    elseif ($r['status'] == 'A') $status_html = '<span class="badge bg-danger w-100 py-2">Absent</span>';
                                    elseif ($r['status'] == 'L') $status_html = '<span class="badge bg-warning text-dark w-100 py-2">Leave</span>';
                                ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-dark"><?= date('d M Y', strtotime($r['attendance_date'])) ?></td>
                                    <td><?= htmlspecialchars($r['course_name']) ?></td>
                                    <td><?= htmlspecialchars($r['subject_name']) ?></td>
                                    <td class="text-center pe-4" width="15%"><?= $status_html ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.text-indigo { color: #4e73df !important; }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
