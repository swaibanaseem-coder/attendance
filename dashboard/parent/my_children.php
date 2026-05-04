<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../core/logger.php';

// Dynamic RBAC already handled in header.php

$parent_id = $_SESSION['user_id'];

// 1. Fetch linked children (Admin sees all students for management, Parents see linked only)
if ($_SESSION['role'] === 'super_admin') {
    $stmt = $pdo->prepare("SELECT u.id, u.name, u.registration_no, u.email, d.dept_name 
                           FROM users u
                           LEFT JOIN departments d ON u.dept_id = d.id
                           WHERE u.role = 'student' AND u.is_active = 1");
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("SELECT u.id, u.name, u.registration_no, u.email, d.dept_name 
                           FROM users u
                           JOIN parent_student ps ON u.id = ps.student_id
                           LEFT JOIN departments d ON u.dept_id = d.id
                           WHERE ps.parent_id = ? AND u.is_active = 1");
    $stmt->execute([$parent_id]);
}
$children = $stmt->fetchAll(PDO::FETCH_ASSOC);

function calculateAttendance($pdo, $student_id) {
    $stmt = $pdo->prepare("SELECT 
                            COUNT(id) as total_classes,
                            SUM(CASE WHEN status = 'P' THEN 1 ELSE 0 END) as present_classes
                           FROM attendance
                           WHERE student_id = ?");
    $stmt->execute([$student_id]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($res['total_classes'] > 0) {
        return round(($res['present_classes'] / $res['total_classes']) * 100);
    }
    return 0; // No attendance marked yet
}

?>

<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-people-fill me-2"></i>My Children Overview</h5>
            </div>
            <div class="card-body">
                <?php if (empty($children)): ?>
                    <div class="alert bg-light border-0 text-center p-5 rounded-4">
                        <i class="bi bi-person-exclamation display-4 text-muted mb-3 d-block"></i>
                        <h5 class="text-secondary fw-bold">No Children Linked</h5>
                        <p class="text-muted">There are currenty no student profiles linked to your parent account. Please contact the administration to link your child's registration number to your profile.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach($children as $child): 
                            $percentage = calculateAttendance($pdo, $child['id']);
                            $color = 'success';
                            if ($percentage < 75) $color = 'danger';
                            elseif ($percentage < 85) $color = 'warning';
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card bg-light border-0 shadow-none rounded-4 h-100">
                                <div class="card-body p-4 text-center border-bottom">
                                    <img src="<?= BASE_URL ?>assets/img/avatar.png" class="rounded-circle shadow-sm mb-3 border border-3 border-white" width="90" height="90" alt="Student">
                                    <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($child['name']) ?></h5>
                                    <div class="small fw-bold text-muted mb-2">Registration: <code><?= htmlspecialchars($child['registration_no']) ?></code></div>
                                    <span class="badge bg-indigo-subtle text-indigo px-3 py-2 rounded-pill"><?= htmlspecialchars($child['dept_name'] ?? 'Undeclared Dept') ?></span>
                                </div>
                                <div class="card-body p-4 bg-white rounded-bottom-4">
                                    <div class="d-flex justify-content-between align-items-end mb-2">
                                        <div class="small fw-bold text-muted">Overall Attendance</div>
                                        <div class="h5 fw-bold text-<?= $color ?> mb-0"><?= $percentage ?>%</div>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-<?= $color ?>" role="progressbar" style="width: <?= $percentage ?>%" aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="mt-4 text-center">
                                        <a href="child_attendance.php?id=<?= $child['id'] ?>" class="btn btn-indigo w-100 fw-bold shadow-sm py-2 rounded-pill">View Detailed Report</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.text-indigo { color: #4e73df !important; }
.btn-indigo { background-color: #4e73df; color: white; border: none; }
.btn-indigo:hover { background-color: #2e59d9; color: white; }
.bg-indigo-subtle { background-color: #e0e5f9; }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
