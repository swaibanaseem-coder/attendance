<?php 
require_once __DIR__ . '/../../includes/header.php'; 

$start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$end_date = $_GET['end_date'] ?? date('Y-m-d');
$assignment_id = $_GET['assignment_id'] ?? '';

// Fetch assignments for the dropdown (Subject + Section)
$asgn_sql = "SELECT sa.id, s.subject_name, sec.section_name 
             FROM subject_assignments sa 
             JOIN subjects s ON sa.subject_id = s.id 
             JOIN sections sec ON sa.section_id = sec.id 
             ORDER BY s.subject_name, sec.section_name";
$assignments = $pdo->query($asgn_sql)->fetchAll();

$defaulters = [];
if (!empty($assignment_id)) {
    // Fetch students with attendance < 75% for the selected assignment and date range
    $sql = "SELECT u.name, u.registration_no, sub.subject_name, sec.section_name,
            AVG(CASE WHEN a.status = 'P' OR a.status = 'L' THEN 100 ELSE 0 END) as avg_p,
            COUNT(a.id) as total_lectures
            FROM users u
            JOIN student_enrollments se ON u.id = se.student_id
            JOIN subject_assignments sa ON se.section_id = sa.section_id AND se.subject_id = sa.subject_id
            JOIN subjects sub ON sa.subject_id = sub.id
            JOIN sections sec ON sa.section_id = sec.id
            JOIN attendance a ON sa.id = a.assignment_id AND a.student_id = u.id
            WHERE sa.id = :assignment_id AND a.attendance_date BETWEEN :start_date AND :end_date
            GROUP BY u.id
            HAVING avg_p < 75
            ORDER BY avg_p ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':assignment_id' => $assignment_id,
        ':start_date' => $start_date,
        ':end_date' => $end_date
    ]);
    $defaulters = $stmt->fetchAll();
}
?>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold small">Select Subject & Section <span class="text-danger">*</span></label>
                <select name="assignment_id" class="form-select" required>
                    <option value="">-- Choose Assignment --</option>
                    <?php foreach($assignments as $asgn): ?>
                        <option value="<?= $asgn['id'] ?>" <?= ($assignment_id == $asgn['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($asgn['subject_name']) ?> — <?= htmlspecialchars($asgn['section_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?= htmlspecialchars($start_date) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?= htmlspecialchars($end_date) ?>" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 border-start border-danger border-5">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Subject-wise Defaulter List (Below 75%)</h5>
        <?php if(!empty($assignment_id)): ?>
        <button class="btn btn-outline-danger btn-sm fw-bold px-3" onclick="window.print()"><i class="bi bi-printer-fill me-1"></i> Print Report</button>
        <?php endif; ?>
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
                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($d['section_name']) ?></span></td>
                        <td><span class="fw-bold"><?= htmlspecialchars($d['subject_name']) ?></span></td>
                        <td class="text-center"><?= $d['total_lectures'] ?></td>
                        <td class="text-end pe-4">
                            <div class="fw-bold text-<?= $clr ?> mb-1"><?= round($d['avg_p'], 1) ?>%</div>
                            <div class="progress" style="height: 4px; width: 80px; margin-left: auto;"><div class="progress-bar bg-<?= $clr ?>" style="width: <?= $d['avg_p'] ?>%"></div></div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($defaulters) && !empty($assignment_id)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-check2-circle display-4 text-success opacity-25"></i><p class="mt-2">Excellent! No defaulters found in the selected date range.</p></td></tr>
                    <?php elseif(empty($assignment_id)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-funnel display-4 text-secondary opacity-25"></i><p class="mt-2">Please select a Subject/Section and date range to view defaulters.</p></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
