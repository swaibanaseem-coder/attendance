<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../core/logger.php';

$msg = '';
$error = '';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $name = $_POST['course_name'] ?? '';
    $code = $_POST['course_code'] ?? '';
    $dept_id = $_POST['dept_id'] ?? null;

    if ($action === 'save') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE courses SET course_name=?, course_code=?, dept_id=? WHERE id=?");
            if ($stmt->execute([$name, $code, $dept_id, $id])) {
                $msg = "Course updated successfully.";
                log_activity($pdo, "UPDATE_COURSE", "Updated course: $name ($code)");
            }
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO courses (course_name, course_code, dept_id) VALUES (?, ?, ?)");
                $stmt->execute([$name, $code, $dept_id]);
                $msg = "New course added successfully.";
                log_activity($pdo, "CREATE_COURSE", "Added course: $name ($code)");
            } catch (Exception $e) {
                $error = "Error: Duplicate course code or name.";
            }
        }
    }
}

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE id=?");
        if ($stmt->execute([$_GET['delete']])) {
            $msg = "Course removed.";
            log_activity($pdo, "DELETE_COURSE", "Removed course ID: " . $_GET['delete']);
        }
    } catch (Exception $e) {
        $error = "Cannot delete course: It has active subjects or students.";
    }
}

// Fetch Data
$depts = $pdo->query("SELECT * FROM departments ORDER BY dept_name ASC")->fetchAll();
$courses = $pdo->query("SELECT c.*, d.dept_name, 
            (SELECT COUNT(DISTINCT sa.subject_id) FROM subject_assignments sa JOIN sections sec ON sa.section_id = sec.id WHERE sec.course_id = c.id) as total_subjects,
            (SELECT COUNT(DISTINCT e.student_id) FROM student_enrollments e JOIN sections sec ON e.section_id = sec.id WHERE sec.course_id = c.id) as total_students
            FROM courses c JOIN departments d ON c.dept_id = d.id ORDER BY c.course_name ASC")->fetchAll();
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-mortarboard-fill me-2"></i>Manage Degrees</h5>
        <button class="btn btn-indigo shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#courseModal"><i
                class="bi bi-plus-circle me-2"></i>Add New Degree</button>
    </div>
    <div class="card-body">
        <?php if ($msg): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4"><?= $msg ?><button
                    type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4"><?= $error ?><button
                    type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Degree Details</th>
                        <th>Code</th>
                        <th>Department</th>
                        <th class="text-center">Subjects</th>
                        <th class="text-center">Students</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $c): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($c['course_name']) ?></div>
                                <div class="small text-muted">ID: #<?= $c['id'] ?></div>
                            </td>
                            <td><code
                                    class="px-2 py-1 bg-light rounded text-primary"><?= htmlspecialchars($c['course_code']) ?></code>
                            </td>
                            <td><span
                                    class="badge bg-light text-indigo border fw-normal"><?= htmlspecialchars($c['dept_name']) ?></span>
                            </td>
                            <td class="text-center"><span
                                    class="badge rounded-pill bg-info-subtle text-info"><?= $c['total_subjects'] ?></span>
                            </td>
                            <td class="text-center"><span
                                    class="badge rounded-pill bg-success-subtle text-success"><?= $c['total_students'] ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-icon text-indigo me-1" onclick='editCourse(<?= json_encode($c) ?>)'
                                    title="Edit"><i class="bi bi-pencil-square"></i></button>
                                <a href="?delete=<?= $c['id'] ?>" class="btn btn-icon text-danger"
                                    onclick="return confirm('Note: Deleting a degree will fail if it has links. Carry on?')"
                                    title="Delete"><i class="bi bi-trash3"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Course Modal -->
<div class="modal fade" id="courseModal" tabindex="-1">
    <div class="modal-dialog modal-md border-0 shadow">
        <form method="POST" class="modal-content border-0">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold text-indigo" id="mTitle">Register: New Degree Program</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="cId">
                <div class="mb-4">
                    <label class="form-label fw-bold small">Degree Full Name</label>
                    <input type="text" name="course_name" id="cName" class="form-control"
                        placeholder="e.g. BS Software Engineering" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">Degree Code</label>
                    <input type="text" name="course_code" id="cCode" class="form-control" placeholder="e.g. BS-SE"
                        required>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold small">Hosting Department</label>
                    <select name="dept_id" id="cDept" class="form-select" required>
                        <option value="">-- Select Department --</option>
                        <?php foreach ($depts as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= $d['dept_name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-indigo shadow-sm px-5 fw-bold w-100 py-2">Save Degree
                    Registry</button>
            </div>
        </form>
    </div>
</div>

<style>
    .bg-indigo {
        background-color: #4e73df !important;
    }

    .text-indigo {
        color: #4e73df !important;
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

    .btn-icon {
        background: none;
        border: none;
        padding: 0.25rem 0.5rem;
        border-radius: 0.35rem;
        transition: background 0.2s;
    }

    .btn-icon:hover {
        background: #f8f9fc;
    }

    .bg-info-subtle {
        background-color: #e0f2fe;
    }

    .bg-success-subtle {
        background-color: #d1fae5;
    }
</style>

<script>
    function editCourse(c) {
        document.getElementById('mTitle').innerText = 'Register: Edit Degree Entry';
        document.getElementById('cId').value = c.id;
        document.getElementById('cName').value = c.course_name;
        document.getElementById('cCode').value = c.course_code;
        document.getElementById('cDept').value = c.dept_id;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('courseModal')).show();
    }
    document.getElementById('courseModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('mTitle').innerText = 'Register: New Degree Program';
        document.getElementById('cId').value = '';
    });
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>