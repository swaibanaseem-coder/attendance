<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../core/logger.php';

$msg = '';
$error = '';

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = $_POST['id'] ?? null;
    $name = $_POST['subject_name'] ?? '';
    $code = $_POST['subject_code'] ?? '';
    $credits = $_POST['credit_hours'] ?? 3;

    if ($action === 'save') {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE subjects SET subject_name=?, subject_code=?, credit_hours=? WHERE id=?");
            if ($stmt->execute([$name, $code, $credits, $id])) {
                $msg = "Subject updated successfully.";
                log_activity($pdo, "UPDATE_SUBJECT", "Updated subject: $name ($code)");
            }
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, subject_code, credit_hours) VALUES (?, ?, ?)");
                $stmt->execute([$name, $code, $credits]);
                $msg = "New subject added successfully.";
                log_activity($pdo, "CREATE_SUBJECT", "Added subject: $name ($code)");
            } catch (Exception $e) {
                $error = "Error: Duplicate subject code.";
            }
        }
    }
}

if (isset($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM subjects WHERE id=?");
        if ($stmt->execute([$_GET['delete']])) {
            $msg = "Subject record removed.";
            log_activity($pdo, "DELETE_SUBJECT", "Removed subject ID: " . $_GET['delete']);
        }
    } catch (Exception $e) {
        $error = "Cannot delete: This subject has active attendance or assignments.";
    }
}

// Fetch Data
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY subject_name ASC")->fetchAll();
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-journal-check me-2"></i>Manage Subjects</h5>
        <button class="btn btn-indigo shadow-sm px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#subjectModal"><i
                class="bi bi-plus-square me-2"></i>Register Subject</button>
    </div>
    <div class="card-body">
        <?php if ($msg): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
                <?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
                <?= $error ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Subject Title</th>
                        <th>Code</th>
                        <th class="text-center">Credits</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $s): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">
                                    <?= htmlspecialchars($s['subject_name']) ?>
                                </div>
                            </td>
                            <td><code><?= htmlspecialchars($s['subject_code']) ?></code></td>
                            <td class="text-center"><span
                                    class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle fw-bold">
                                    <?= $s['credit_hours'] ?> CH
                                </span></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-icon text-indigo me-1"
                                    onclick='editSubject(<?= json_encode($s) ?>)'><i
                                        class="bi bi-pencil-square"></i></button>
                                <a href="?delete=<?= $s['id'] ?>" class="btn btn-icon text-danger"
                                    onclick="return confirm('Delete this subject permanently?')"><i
                                        class="bi bi-trash3"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Subject Modal -->
<div class="modal fade" id="subjectModal" tabindex="-1">
    <div class="modal-dialog border-0 shadow">
        <form method="POST" class="modal-content border-0">
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold text-indigo" id="subTitle">Register: New Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" id="sId">
                <div class="mb-4">
                    <label class="form-label fw-bold small">Subject Full Name</label>
                    <input type="text" name="subject_name" id="sName" class="form-control"
                        placeholder="e.g. Data Structures" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold small">Subject Code</label>
                    <input type="text" name="subject_code" id="sCode" class="form-control" placeholder="e.g. CS-201"
                        required>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-bold small">Credit Hours</label>
                        <input type="number" name="credit_hours" id="sCredits" class="form-control" value="3" min="1"
                            max="6">
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" class="btn btn-indigo shadow-sm px-5 fw-bold w-100 py-2">Save Subject
                    Entry</button>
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

    .bg-primary-subtle {
        background-color: #eef2ff;
    }
</style>

<script>
    function editSubject(s) {
        document.getElementById('subTitle').innerText = 'Register: Edit Subject Entry';
        document.getElementById('sId').value = s.id;
        document.getElementById('sName').value = s.subject_name;
        document.getElementById('sCode').value = s.subject_code;
        document.getElementById('sCredits').value = s.credit_hours;
        bootstrap.Modal.getOrCreateInstance(document.getElementById('subjectModal')).show();
    }
    document.getElementById('subjectModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('subTitle').innerText = 'Register: New Subject';
        document.getElementById('sId').value = '';
    });
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>