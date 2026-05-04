<?php
require_once __DIR__ . '/../../includes/header.php';

$dept_id = $_SESSION['dept_id'] ?? null;

if (!$dept_id) {
    echo '<div class="alert alert-warning m-4 shadow-sm border-0"><i class="bi bi-exclamation-triangle-fill me-2"></i><b>Profile Incomplete</b>: Your account is not associated with a specific department. Please contact Admin to assign your HOD role to a Department.</div>';
    require_once __DIR__ . '/../../includes/footer.php';
    exit;
}

// 1. Fetch Department General Info
$dept_info = $pdo->prepare("SELECT * FROM departments WHERE id = ?");
$dept_info->execute([$dept_id]);
$dept = $dept_info->fetch();

// 2. Statistics Cards
// Total Students in Dept
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT u.id) FROM users u 
                       JOIN enrollments e ON u.id = e.student_id 
                       JOIN sections s ON e.section_id = s.id 
                       JOIN courses c ON s.course_id = c.id 
                       WHERE c.dept_id = ? AND u.role = 'student'");
$stmt->execute([$dept_id]);
$total_students = $stmt->fetchColumn();

// Total Faculty in Dept
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE dept_id = ? AND role = 'teacher'");
$stmt->execute([$dept_id]);
$total_faculty = $stmt->fetchColumn();

// Avg. Dept Attendance
$stmt = $pdo->prepare("SELECT AVG(CASE WHEN a.status = 'P' OR a.status = 'L' THEN 100 ELSE 0 END) 
                       FROM attendance a 
                       JOIN subject_assignments sa ON a.assignment_id = sa.id 
                       JOIN subjects sub ON sa.subject_id = sub.id 
                       JOIN courses c ON sub.course_id = c.id 
                       WHERE c.dept_id = ?");
$stmt->execute([$dept_id]);
$avg_attendance = round($stmt->fetchColumn(), 1);

// 3. Course-wise Summary
$sql_courses = "SELECT c.course_name, c.course_code,
                COUNT(DISTINCT s.id) as total_sections,
                AVG(CASE WHEN a.status = 'P' OR a.status = 'L' THEN 100 ELSE 0 END) as course_avg
                FROM courses c
                LEFT JOIN sections s ON c.id = s.course_id
                LEFT JOIN subject_assignments sa ON s.id = sa.section_id
                LEFT JOIN attendance a ON sa.id = a.assignment_id
                WHERE c.dept_id = ?
                GROUP BY c.id ORDER BY course_avg DESC";
$stmt = $pdo->prepare($sql_courses);
$stmt->execute([$dept_id]);
$course_stats = $stmt->fetchAll();

// 4. Critical Shortage Alert List (< 75%)
$sql_shortage = "SELECT u.name, u.registration_no, c.course_name,
                 AVG(CASE WHEN a.status = 'P' OR a.status = 'L' THEN 100 ELSE 0 END) as std_avg
                 FROM users u
                 JOIN enrollments e ON u.id = e.student_id
                 JOIN sections s ON e.section_id = s.id
                 JOIN courses c ON s.course_id = c.id
                 JOIN subject_assignments sa ON s.id = sa.section_id
                 JOIN attendance a ON sa.id = a.assignment_id AND a.student_id = u.id
                 WHERE c.dept_id = ?
                 GROUP BY u.id
                 HAVING std_avg < 75
                 ORDER BY std_avg ASC LIMIT 20";
$stmt = $pdo->prepare($sql_shortage);
$stmt->execute([$dept_id]);
$shortage_list = $stmt->fetchAll();
?>

<div class="row g-4 mb-4">
    <div class="col-12">
        <div
            class="alert bg-indigo text-white shadow-sm border-0 p-4 rounded-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center"><i class="bi bi-briefcase-fill display-6 me-4 opacity-75"></i>
                <div>
                    <h3 class="fw-bold mb-0">
                        <?= htmlspecialchars($dept['dept_name']) ?>
                    </h3>
                    <p class="mb-0 opacity-75">HOD Performance & Quality Assurance Dashboard</p>
                </div>
            </div>
            <div class="text-end d-none d-md-block"><span
                    class="badge bg-white text-indigo px-3 py-2 fw-bold shadow-sm">Code:
                    <?= htmlspecialchars($dept['dept_code']) ?>
                </span></div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-white p-4 rounded-4 h-100 dash-card">
            <h6 class="text-uppercase small fw-bold text-muted mb-3">Overall Dept Attendance</h6>
            <div class="d-flex align-items-center">
                <div class="display-3 fw-bold text-indigo me-3">
                    <?= $avg_attendance ?>%
                </div>
                <div class="flex-grow-1">
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-indigo" style="width: <?= $avg_attendance ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-white p-4 rounded-4 h-100 dash-card">
            <h6 class="text-uppercase small fw-bold text-muted mb-3">Department Personnel</h6>
            <div class="row text-center">
                <div class="col-6 border-end text-indigo">
                    <h2 class="fw-bold mb-0">
                        <?= $total_students ?>
                    </h2><small class="text-muted">Students</small>
                </div>
                <div class="col-6 text-success">
                    <h2 class="fw-bold mb-0">
                        <?= $total_faculty ?>
                    </h2><small class="text-muted">Faculty</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div
            class="card border-0 shadow-sm bg-white p-4 rounded-4 h-100 dash-card d-flex flex-column justify-content-center">
            <button class="btn btn-indigo w-100 py-3 fw-bold mb-2 shadow-sm" onclick="window.print()"><i
                    class="bi bi-file-earmark-pdf-fill me-2"></i>Export Dept Report</button>
            <p class="small text-center text-muted mb-0">Generates a PDF summary of entire department state.</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Course Comparison -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold text-dark">Course Performance Spectrum</h5>
            </div>
            <div class="card-body px-0 py-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4">Program</th>
                                <th class="text-center">Sections</th>
                                <th>Performance</th>
                                <th class="text-end pe-4">Avg. %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($course_stats as $cs):
                                $clr = ($cs['course_avg'] < 75) ? 'danger' : 'success';
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">
                                            <?= htmlspecialchars($cs['course_name']) ?>
                                        </div><code class="small"><?= htmlspecialchars($cs['course_code']) ?></code>
                                    </td>
                                    <td class="text-center"><span class="badge bg-light text-dark border">
                                            <?= $cs['total_sections'] ?>
                                        </span></td>
                                    <td width="200">
                                        <div class="progress shadow-sm" style="height: 6px;">
                                            <div class="progress-bar bg-<?= $clr ?>"
                                                style="width: <?= $cs['course_avg'] ?>%"></div>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 fw-bold text-<?= $clr ?>">
                                        <?= $cs['course_avg'] ?>%
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Shortage List -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-danger border-5">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-danger"><i class="bi bi-exclamation-octagon-fill me-2"></i>Critical
                    Shortage</h5>
                <span class="badge bg-danger rounded-pill">
                    <?= count($shortage_list) ?> Students
                </span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($shortage_list as $sl): ?>
                        <div class="list-group-item border-0 px-4 py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-dark">
                                    <?= htmlspecialchars($sl['name']) ?>
                                </div>
                                <small class="text-muted">
                                    <?= htmlspecialchars($sl['registration_no']) ?> (
                                    <?= htmlspecialchars($sl['course_name']) ?>)
                                </small>
                            </div>
                            <div class="text-end text-danger fw-bold">
                                <?= round($sl['std_avg'], 1) ?>%
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($shortage_list)): ?>
                        <div class="text-center py-5"><i class="bi bi-check-all display-4 text-success opacity-50"></i>
                            <p class="text-muted">No attendance shortage detected.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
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

    .btn-indigo {
        background-color: #4e73df;
        color: white;
        border: none;
    }

    .btn-indigo:hover {
        background-color: #2e59d9;
        color: white;
    }

    .dash-card {
        transition: transform 0.2s ease;
    }

    .dash-card:hover {
        transform: scale(1.02);
    }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>