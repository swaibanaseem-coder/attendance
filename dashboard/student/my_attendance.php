<?php
require_once __DIR__ . '/../../includes/header.php';

require_once __DIR__ . '/../../core/attendance_guard.php';
$student_id = $_SESSION['user_id'];

// Trigger automated check for notifications
check_attendance_shortage($pdo, $student_id);

// Get attendance summary per subject for the logged-in student
$sql = "SELECT s.subject_name, s.subject_code,
        COUNT(a.id) as total_lectures,
        SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END) as presents,
        SUM(CASE WHEN a.status = 'L' THEN 1 ELSE 0 END) as lates,
        SUM(CASE WHEN a.status = 'A' THEN 1 ELSE 0 END) as absents
        FROM enrollments e
        JOIN subject_assignments sa ON e.section_id = sa.section_id
        JOIN subjects s ON sa.subject_id = s.id
        LEFT JOIN attendance a ON sa.id = a.assignment_id AND a.student_id = ?
        WHERE e.student_id = ?
        GROUP BY s.id";

$stmt = $pdo->prepare($sql);
$stmt->execute([$student_id, $student_id]);
$attendance_stats = $stmt->fetchAll();

// Get recent individual attendance logs
$log_stmt = $pdo->prepare("SELECT a.attendance_date, a.status, s.subject_name, u.name as marked_by
                           FROM attendance a
                           JOIN subject_assignments sa ON a.assignment_id = sa.id
                           JOIN subjects s ON sa.subject_id = s.id
                           JOIN users u ON a.marked_by = u.id
                           WHERE a.student_id = ?
                           ORDER BY a.attendance_date DESC LIMIT 10");
$log_stmt->execute([$student_id]);
$logs = $log_stmt->fetchAll();
?>

<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="alert bg-indigo text-white shadow-sm border-0 p-4 rounded-4">
            <h3 class="fw-bold mb-1"><i class="bi bi-star-fill me-2"></i> Attendance Dashboard</h3>
            <p class="mb-0 opacity-75">Maintain a minimum of 75% attendance in each subject to qualify for final
                examinations.</p>
        </div>
    </div>

    <?php foreach ($attendance_stats as $r):
        $attended = $r['presents'] + $r['lates'];
        $perc = ($r['total_lectures'] > 0) ? round(($attended / $r['total_lectures']) * 100, 1) : 0;
        
        // Standardized FYP Color Logic
        if ($perc >= 75) { $color = 'success'; $status_text = 'Safe'; }
        elseif ($perc >= 60) { $color = 'warning'; $status_text = 'Warning'; }
        else { $color = 'danger'; $status_text = 'Shortage'; }
        ?>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden dash-hover">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <?= htmlspecialchars($r['subject_name']) ?>
                        </h6><code class="small"><?= htmlspecialchars($r['subject_code']) ?></code>
                    </div>
                    <span class="badge rounded-pill bg-<?= $color ?> shadow-sm">
                        <?= ($perc < 75) ? 'Shortage' : 'Safe' ?>
                    </span>
                </div>
                <div class="card-body p-4 text-center">
                    <div class="display-4 fw-bold text-<?= $color ?> mb-0">
                        <?= $perc ?>%
                    </div>
                    <div class="progress my-3 shadow-sm bg-<?= $color ?>-subtle" style="height: 10px;">
                        <div class="progress-bar bg-<?= $color ?> progress-bar-striped progress-bar-animated"
                            role="progressbar" style="width: <?= $perc ?>%"></div>
                    </div>

                    <div class="row g-0 mt-4 border-top pt-3">
                        <div class="col-4 border-end">
                            <h6>
                                <?= $r['presents'] ?>
                            </h6><small class="text-muted text-uppercase">Present</small>
                        </div>
                        <div class="col-4 border-end">
                            <h6>
                                <?= $r['lates'] ?>
                            </h6><small class="text-muted text-uppercase">Late</small>
                        </div>
                        <div class="col-4">
                            <h6>
                                <?= $r['total_lectures'] ?>
                            </h6><small class="text-muted text-uppercase">Total</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-4 border-0">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-clock-history me-2"></i>Recent Attendance History</h5>
    </div>
    <div class="card-body px-0 py-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr class="text-muted small text-uppercase">
                        <th class="ps-4">Date</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Marked By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $l):
                        $badge = ($l['status'] == 'P') ? 'success' : (($l['status'] == 'L') ? 'warning' : 'danger');
                        $txt = ($l['status'] == 'P') ? 'Present' : (($l['status'] == 'L') ? 'Late' : 'Absent');
                        ?>
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">
                                <?= date('d M, Y', strtotime($l['attendance_date'])) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($l['subject_name']) ?>
                            </td>
                            <td><span class="badge bg-<?= $badge ?> shadow-sm px-3">
                                    <?= $txt ?>
                                </span></td>
                            <td class="small text-muted">
                                <?= htmlspecialchars($l['marked_by']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No attendance activity recorded yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .bg-indigo {
        background-color: #4e73df;
    }

    .text-indigo {
        color: #4e73df;
    }

    .bg-success-subtle {
        background-color: #d1fae5;
    }

    .bg-danger-subtle {
        background-color: #fee2e2;
    }

    .bg-warning-subtle {
        background-color: #fef3c7;
    }

    .dash-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .dash-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.1) !important;
    }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>