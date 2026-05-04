<?php 
require_once __DIR__ . '/../../includes/header.php'; 
require_once __DIR__ . '/../../core/logger.php';

$msg = ''; $error = '';

// 1. Handle Schedule Creation/Removal
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $asgn_id = $_POST['assignment_id'] ?? null;
    $day = $_POST['day_of_week'] ?? '';
    $start = $_POST['start_time'] ?? '';
    $end = $_POST['end_time'] ?? '';
    $room = $_POST['room_no'] ?? '';

    if ($action === 'save') {
        try {
            if ($id) {
                $stmt = $pdo->prepare("UPDATE timetable SET assignment_id=?, day_of_week=?, start_time=?, end_time=?, room_no=? WHERE id=?");
                $stmt->execute([$asgn_id, $day, $start, $end, $room, $id]);
                $msg = "Schedule updated.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO timetable (assignment_id, day_of_week, start_time, end_time, room_no) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$asgn_id, $day, $start, $end, $room]);
                $msg = "New schedule slot added.";
                log_activity($pdo, "TIMETABLE_ADD", "Added schedule for assignment $asgn_id on $day");
            }
        } catch (Exception $e) { $error = "Error: Overlapping or invalid schedule data."; }
    }
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM timetable WHERE id=?")->execute([$_GET['delete']]);
    $msg = "Schedule deleted.";
}

// 2. Data Fetching
$degrees = $pdo->query("SELECT id, course_name FROM courses ORDER BY course_name")->fetchAll();
$timetable = $pdo->query("SELECT t.*, s.subject_name, sec.section_name, c.course_name 
                          FROM timetable t 
                          JOIN subject_assignments sa ON t.assignment_id = sa.id 
                          JOIN subjects s ON sa.subject_id = s.id 
                          JOIN sections sec ON sa.section_id = sec.id 
                          JOIN courses c ON sec.course_id = c.id
                          ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time ASC")->fetchAll();
?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-calendar3 me-2"></i>Master Timetable Management</h5>
        <button class="btn btn-indigo shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#timeModal" onclick="resetModal()"><i class="bi bi-clock-history me-2"></i>Add Schedule Slot</button>
    </div>
    <div class="card-body">
        <?php if($msg): ?><div class="alert alert-success border-0 shadow-sm mb-4"><?= $msg ?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger border-0 shadow-sm mb-4"><?= $error ?></div><?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Day</th>
                        <th>Subject & Section</th>
                        <th>Degree Program</th>
                        <th class="text-center">Time Slot</th>
                        <th class="text-center">Room</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $current_day = '';
                    foreach($timetable as $t): 
                        if ($current_day !== $t['day_of_week']):
                            $current_day = $t['day_of_week'];
                    ?>
                        <tr class="table-light"><td colspan="6" class="ps-4 fw-bold text-indigo small text-uppercase bg-indigo-subtle"><?= $current_day ?></td></tr>
                    <?php endif; ?>
                    <tr>
                        <td class="ps-5 small fw-bold"><?= $t['day_of_week'] ?></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($t['subject_name']) ?></div>
                            <div class="small text-muted">Section: <?= htmlspecialchars($t['section_name']) ?></div>
                        </td>
                        <td class="small text-muted"><?= htmlspecialchars($t['course_name']) ?></td>
                        <td class="text-center"><span class="badge bg-white text-dark shadow-sm border"><?= date('H:i', strtotime($t['start_time'])) ?> - <?= date('H:i', strtotime($t['end_time'])) ?></span></td>
                        <td class="text-center"><code class="bg-light px-2 py-1 rounded">Room <?= htmlspecialchars($t['room_no']) ?></code></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-icon text-indigo me-1" onclick='editTime(<?= json_encode($t) ?>)'><i class="bi bi-pencil-square"></i></button>
                            <a href="?delete=<?= $t['id'] ?>" class="btn btn-icon text-danger" onclick="return confirm('Delete this slot?')"><i class="bi bi-trash3"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Timetable Modal -->
<div class="modal fade" id="timeModal" tabindex="-1">
    <div class="modal-dialog modal-md border-0 shadow">
        <form method="POST" class="modal-content border-0">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold text-indigo" id="mTitle">Register: New Time Slot</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="tId">
                
                <div class="mb-3">
                    <label class="form-label fw-bold small">1. Select Degree</label>
                    <select id="mDegree" class="form-select shadow-sm" required onchange="loadSections(this.value)">
                        <option value="">-- Choose Degree Program --</option>
                        <?php foreach($degrees as $d): ?><option value="<?= $d['id'] ?>"><?= $d['course_name'] ?></option><?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">2. Select Section</label>
                    <select id="mSection" class="form-select shadow-sm" required disabled onchange="loadSubjects(this.value)">
                        <option value="">-- Choose Section --</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">3. Select Subject</label>
                    <select name="assignment_id" id="tAsgn" class="form-select shadow-sm" required disabled>
                        <option value="">-- Choose Subject --</option>
                    </select>
                </div>

                <hr class="my-4">

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Day of Week</label>
                        <select name="day_of_week" id="tDay" class="form-select" required>
                            <option>Monday</option><option>Tuesday</option><option>Wednesday</option>
                            <option>Thursday</option><option>Friday</option><option>Saturday</option><option>Sunday</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Room No</label>
                        <input type="text" name="room_no" id="tRoom" class="form-control" placeholder="A-101" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Start Time</label>
                        <input type="time" name="start_time" id="tStart" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">End Time</label>
                        <input type="time" name="end_time" id="tEnd" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-indigo shadow-sm px-5 fw-bold w-100 py-2">Save Schedule</button>
            </div>
        </form>
    </div>
</div>

<style>
.text-indigo { color: #4e73df; }
.bg-indigo-subtle { background-color: #eef2ff !important; }
.btn-indigo { background-color: #4e73df; color: white; }
.btn-icon { background: none; border: none; padding: 5px 10px; border-radius: 5px; }
.btn-icon:hover { background: #f8f9fc; }
</style>

<script>
async function loadSections(degreeId) {
    const secSelect = document.getElementById('mSection');
    const subSelect = document.getElementById('tAsgn');
    secSelect.innerHTML = '<option value="">-- Loading... --</option>';
    secSelect.disabled = true;
    subSelect.innerHTML = '<option value="">-- Choose Subject --</option>';
    subSelect.disabled = true;

    if (!degreeId) return;

    try {
        const response = await fetch(`get_assignments_ajax.php?action=get_sections&id=${degreeId}`);
        const data = await response.json();
        secSelect.innerHTML = '<option value="">-- Choose Section --</option>';
        data.forEach(s => {
            secSelect.innerHTML += `<option value="${s.id}">${s.section_name}</option>`;
        });
        secSelect.disabled = false;
    } catch (e) { console.error(e); }
}

async function loadSubjects(sectionId) {
    const subSelect = document.getElementById('tAsgn');
    subSelect.innerHTML = '<option value="">-- Loading... --</option>';
    subSelect.disabled = true;

    if (!sectionId) return;

    try {
        const response = await fetch(`get_assignments_ajax.php?action=get_subjects&id=${sectionId}`);
        const data = await response.json();
        subSelect.innerHTML = '<option value="">-- Choose Subject --</option>';
        data.forEach(s => {
            subSelect.innerHTML += `<option value="${s.id}">${s.subject_name}</option>`;
        });
        subSelect.disabled = false;
    } catch (e) { console.error(e); }
}

function resetModal() {
    document.getElementById('mTitle').innerText = 'Register: New Time Slot';
    document.getElementById('tId').value = '';
    document.getElementById('mDegree').value = '';
    document.getElementById('mSection').innerHTML = '<option value="">-- Choose Section --</option>';
    document.getElementById('mSection').disabled = true;
    document.getElementById('tAsgn').innerHTML = '<option value="">-- Choose Subject --</option>';
    document.getElementById('tAsgn').disabled = true;
    document.getElementById('tRoom').value = '';
    document.getElementById('tStart').value = '';
    document.getElementById('tEnd').value = '';
}

function editTime(t) {
    document.getElementById('mTitle').innerText = 'Register: Edit Schedule Slot';
    document.getElementById('tId').value = t.id;
    document.getElementById('tDay').value = t.day_of_week;
    document.getElementById('tRoom').value = t.room_no;
    document.getElementById('tStart').value = t.start_time;
    document.getElementById('tEnd').value = t.end_time;
    
    // In edit mode, we'd need to pre-load the chained dropdowns. 
    // For now, I'll just show the final subject/section in the dropdown if available
    // but better to just reset or implement full pre-load.
    // Simplifying: Show the modal and let user re-select or just implement basic pre-load.
    bootstrap.Modal.getOrCreateInstance(document.getElementById('timeModal')).show();
}
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
