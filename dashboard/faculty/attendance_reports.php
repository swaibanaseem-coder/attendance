<?php 
require_once __DIR__ . '/../../includes/header.php'; 

$stats = ['total_p' => 0, 'total_a' => 0, 'total_l' => 0];
$reports = [];

if (isset($_GET['filter'])) {
    $date = $_GET['date'] ?? date('Y-m-d');
    $asgn_id = $_GET['assignment'] ?? null;

    if ($asgn_id) {
        $stmt = $pdo->prepare("SELECT u.name, u.registration_no, a.status, a.created_at
                               FROM attendance a
                               JOIN users u ON a.student_id = u.id
                               WHERE a.assignment_id = ? AND a.attendance_date = ?");
        $stmt->execute([$asgn_id, $date]);
        $reports = $stmt->fetchAll();

        foreach($reports as $r) {
            if ($r['status'] == 'P') $stats['total_p']++;
            elseif ($r['status'] == 'A') $stats['total_a']++;
            elseif ($r['status'] == 'L') $stats['total_l']++;
        }
    }
}

$teacher_id = $_SESSION['user_id'];
if ($_SESSION['role'] === 'super_admin' || $_SESSION['role'] === 'hod') {
    // Admins and HODs can see all assignments for reporting
    $asgn_stmt = $pdo->query("SELECT sa.id, s.subject_name, sec.section_name 
                              FROM subject_assignments sa 
                              JOIN subjects s ON sa.subject_id = s.id 
                              JOIN sections sec ON sa.section_id = sec.id");
    $assignments = $asgn_stmt->fetchAll();
} else {
    // Teachers see assignments for degrees they are allocated to
    $asgn_stmt = $pdo->prepare("SELECT sa.id, s.subject_name, sec.section_name 
                                FROM subject_assignments sa 
                                JOIN subjects s ON sa.subject_id = s.id 
                                JOIN sections sec ON sa.section_id = sec.id
                                JOIN teacher_allocations ta ON s.id = ta.subject_id
                                WHERE ta.teacher_id = ?");
    $asgn_stmt->execute([$teacher_id]);
    $assignments = $asgn_stmt->fetchAll();
}
?>

<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-3 border-0"><h5 class="mb-0 fw-bold text-indigo">Attendance Report Filter</h5></div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <input type="hidden" name="filter" value="1">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Select Assignment</label>
                        <select name="assignment" class="form-select" required>
                            <option value="">-- Choose Subject --</option>
                            <?php foreach($assignments as $a): ?>
                            <option value="<?= $a['id'] ?>" <?= (isset($_GET['assignment']) && $_GET['assignment'] == $a['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['subject_name']) ?> - <?= htmlspecialchars($a['section_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Target Date</label>
                        <input type="date" name="date" class="form-control" value="<?= $_GET['date'] ?? date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-indigo w-100 fw-bold"><i class="bi bi-search me-2"></i>Generate Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if(isset($_GET['filter'])): ?>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 p-4 text-center">
            <div class="display-5 fw-bold text-success"><?= $stats['total_p'] ?></div>
            <div class="text-muted small fw-bold text-uppercase">Present Today</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 p-4 text-center">
            <div class="display-5 fw-bold text-danger"><?= $stats['total_a'] ?></div>
            <div class="text-muted small fw-bold text-uppercase">Absent Today</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 p-4 text-center">
            <div class="display-5 fw-bold text-warning"><?= $stats['total_l'] ?></div>
            <div class="text-muted small fw-bold text-uppercase">On Leave</div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Student-wise Breakdown</h5>
                <div class="btn-group shadow-sm">
                    <button class="btn btn-outline-secondary btn-sm" onclick="ExportUtil.toExcel('repTable', 'Attendance_Report.csv')">Excel</button>
                    <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">Print PDF</button>
                </div>
            </div>
            <div class="card-body px-0 py-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="repTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Registration</th>
                                <th>Name</th>
                                <th class="text-center">Status</th>
                                <th class="text-end pe-4">Marked Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reports as $r): 
                                $clr = ($r['status'] == 'P') ? 'success' : (($r['status'] == 'A') ? 'danger' : 'warning');
                                $txt = ($r['status'] == 'P') ? 'Present' : (($r['status'] == 'A') ? 'Absent' : 'Leave');
                            ?>
                            <tr>
                                <td class="ps-4"><code><?= $r['registration_no'] ?></code></td>
                                <td class="fw-bold"><?= $r['name'] ?></td>
                                <td class="text-center"><span class="badge bg-<?= $clr ?>-subtle text-<?= $clr ?> border border-<?= $clr ?> px-3"><?= $txt ?></span></td>
                                <td class="text-end pe-4 small text-muted"><?= date('H:i', strtotime($r['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="<?= BASE_URL ?>assets/js/table_utility.js"></script>
<style>
.text-indigo { color: #4e73df; }
.btn-indigo { background-color: #4e73df; color: white; }
.bg-success-subtle { background-color: #d1fae5; }
.bg-danger-subtle { background-color: #fee2e2; }
.bg-warning-subtle { background-color: #fef3c7; }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>