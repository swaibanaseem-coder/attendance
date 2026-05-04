<?php
require_once __DIR__ . '/../../includes/header.php';

$parent_id = $_SESSION['user_id'];
$selected_child_id = $_GET['child_id'] ?? null;

// 1. Fetch children for the dropdown (Admin sees all students, Parents see linked only)
if ($_SESSION['role'] === 'super_admin') {
    $stmt = $pdo->prepare("SELECT u.id, u.name, u.registration_no 
                           FROM users u 
                           WHERE u.role = 'student' AND u.is_active = 1");
    $stmt->execute();
} else {
    $stmt = $pdo->prepare("SELECT u.id, u.name, u.registration_no 
                           FROM users u
                           JOIN parent_student ps ON u.id = ps.student_id
                           WHERE ps.parent_id = ? AND u.is_active = 1");
    $stmt->execute([$parent_id]);
}
$children = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$selected_child_id && !empty($children)) {
    $selected_child_id = $children[0]['id'];
}

$faculty_list = [];
if ($selected_child_id) {
    // 2. Fetch faculty details for the child's enrolled subjects
    $sql = "SELECT DISTINCT u.name, u.email, u.phone, u.avatar, s.subject_name, d.dept_name
            FROM users u
            JOIN teacher_allocations ta ON u.id = ta.teacher_id
            JOIN subjects s ON ta.subject_id = s.id
            JOIN student_enrollments e ON s.id = e.subject_id
            LEFT JOIN departments d ON u.dept_id = d.id
            WHERE e.student_id = ? AND u.role = 'teacher'
            ORDER BY s.subject_name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$selected_child_id]);
    $faculty_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-person-lines-fill me-2"></i>Subject Teachers Directory</h5>
            </div>
            <div class="col-md-6">
                <form method="GET" class="d-flex gap-2">
                    <select name="child_id" class="form-select shadow-sm" onchange="this.form.submit()">
                        <?php foreach($children as $child): ?>
                            <option value="<?= $child['id'] ?>" <?= ($selected_child_id == $child['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($child['name']) ?> (<?= htmlspecialchars($child['registration_no']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($faculty_list)): ?>
            <div class="text-center py-5">
                <i class="bi bi-person-x display-1 text-muted opacity-25"></i>
                <p class="mt-3 text-muted">No faculty information found for the selected child.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach($faculty_list as $f): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm bg-light rounded-4 overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-4">
                                    <img src="<?= !empty($f['avatar']) ? BASE_URL.$f['avatar'] : BASE_URL.'assets/img/avatar.png' ?>" class="rounded-circle shadow-sm me-3 border border-3 border-white" width="60" height="60">
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($f['name']) ?></h6>
                                        <small class="text-indigo fw-semibold"><?= htmlspecialchars($f['dept_name'] ?? 'Faculty Member') ?></small>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="small text-muted fw-bold d-block mb-1">Assigned Subject</label>
                                    <div class="bg-white p-2 rounded border small fw-bold">
                                        <i class="bi bi-book me-2 text-indigo"></i><?= htmlspecialchars($f['subject_name']) ?>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <a href="mailto:<?= $f['email'] ?>" class="btn btn-white btn-sm border shadow-sm text-start">
                                        <i class="bi bi-envelope-fill me-2 text-primary"></i><?= htmlspecialchars($f['email']) ?>
                                    </a>
                                    <?php if($f['phone']): ?>
                                    <a href="tel:<?= $f['phone'] ?>" class="btn btn-white btn-sm border shadow-sm text-start">
                                        <i class="bi bi-telephone-fill me-2 text-success"></i><?= htmlspecialchars($f['phone']) ?>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.text-indigo { color: #4e73df; }
.btn-white { background: #fff; }
.btn-white:hover { background: #f8f9fa; }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
