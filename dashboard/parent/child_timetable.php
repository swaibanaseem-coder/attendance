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

// Auto-select first child if none selected
if (!$selected_child_id && !empty($children)) {
    $selected_child_id = $children[0]['id'];
}

$timetable_data = [];
if ($selected_child_id) {
    // 2. Fetch timetable for the selected child's enrolled sections
    $sql = "SELECT t.*, s.subject_name, sec.section_name, u.name as teacher_name
            FROM timetable t
            JOIN subject_assignments sa ON t.assignment_id = sa.id
            JOIN subjects s ON sa.subject_id = s.id
            JOIN sections sec ON sa.section_id = sec.id
            JOIN student_enrollments e ON sec.id = e.section_id AND s.id = e.subject_id
            LEFT JOIN teacher_allocations ta ON s.id = ta.subject_id
            LEFT JOIN users u ON ta.teacher_id = u.id
            WHERE e.student_id = ?
            ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$selected_child_id]);
    $timetable_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-calendar2-week me-2"></i>Child Weekly Timetable</h5>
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
        <?php if (empty($timetable_data)): ?>
            <div class="text-center py-5">
                <i class="bi bi-calendar-x display-1 text-muted opacity-25"></i>
                <p class="mt-3 text-muted">No schedule found for the selected child.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3" style="width: 150px;">Day</th>
                            <th>Schedule Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        foreach ($days as $day): 
                            $slots = array_filter($timetable_data, function($t) use ($day) { return $t['day_of_week'] == $day; });
                        ?>
                            <tr>
                                <td class="fw-bold bg-light ps-3"><?= $day ?></td>
                                <td class="p-0">
                                    <?php if (empty($slots)): ?>
                                        <div class="p-3 text-muted small fst-italic">No classes scheduled</div>
                                    <?php else: ?>
                                        <div class="d-flex flex-wrap gap-2 p-2">
                                            <?php foreach ($slots as $slot): ?>
                                                <div class="card border shadow-sm" style="min-width: 200px; flex: 1;">
                                                    <div class="card-body p-2">
                                                        <div class="fw-bold text-indigo small"><?= htmlspecialchars($slot['subject_name']) ?></div>
                                                        <div class="small text-muted mb-1"><?= date('H:i', strtotime($slot['start_time'])) ?> - <?= date('H:i', strtotime($slot['end_time'])) ?></div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="badge bg-light text-dark border small">Room <?= htmlspecialchars($slot['room_no']) ?></span>
                                                            <?php if($slot['teacher_name']): ?>
                                                                <span class="x-small text-muted">Prof. <?= explode(' ', $slot['teacher_name'])[0] ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.text-indigo { color: #4e73df; }
.x-small { font-size: 0.75rem; }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
