<?php 
require_once __DIR__ . '/../../includes/header.php'; 

// Fetch all students with attendance < 75% in ANY subject
$sql = "SELECT u.name, u.registration_no, c.course_name, sub.subject_name,
        AVG(CASE WHEN a.status = 'P' OR a.status = 'L' THEN 100 ELSE 0 END) as avg_p,
        COUNT(a.id) as total_lectures
        FROM users u
        JOIN enrollments e ON u.id = e.student_id
        JOIN sections s ON e.section_id = s.id
        JOIN courses c ON s.course_id = c.id
        JOIN subject_assignments sa ON s.id = sa.section_id
        JOIN subjects sub ON sa.subject_id = sub.id
        JOIN attendance a ON sa.id = a.assignment_id AND a.student_id = u.id
        GROUP BY u.id, sub.id
        HAVING avg_p < 75
        ORDER BY avg_p ASC";

$defaulters = $pdo->query($sql)->fetchAll();
?>

<div class="card shadow-sm border-0 rounded-4 border-start border-danger border-5">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Subject-wise Defaulter List (Below 75%)</h5>
        <button class="btn btn-outline-danger btn-sm fw-bold px-3" onclick="window.print()"><i class="bi bi-printer-fill me-1"></i> Print Report</button>
    </div>
    <div class="card-body px-0 py-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="defTable">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">Student Info</th>
                        <th>Program</th>
                        <th>Subject</th>
                        <th class="text-center">Lectures</th>
                        <th class="text-end pe-4">Attendance %</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($defaulters as $d): 
                        $clr = ($d['avg_p'] < 60) ? 'danger' : 'warning';
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($d['name']) ?></div>
                            <code class="small"><?= htmlspecialchars($d['registration_no']) ?></code>
                        </td>
                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($d['course_name']) ?></span></td>
                        <td><span class="fw-bold"><?= htmlspecialchars($d['subject_name']) ?></span></td>
                        <td class="text-center"><?= $d['total_lectures'] ?></td>
                        <td class="text-end pe-4">
                            <div class="fw-bold text-<?= $clr ?> mb-1"><?= round($d['avg_p'], 1) ?>%</div>
                            <div class="progress" style="height: 4px; width: 80px; margin-left: auto;"><div class="progress-bar bg-<?= $clr ?>" style="width: <?= $d['avg_p'] ?>%"></div></div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($defaulters)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-check2-circle display-4 text-success opacity-25"></i><p class="mt-2">Excellent! No defaulters found in the system currently.</p></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
