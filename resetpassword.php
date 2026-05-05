<?php
require 'core/db.php';

$message = '';
$error = '';

// Handle Password Reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $user_id = $_POST['user_id'];
    $new_pass = $_POST['new_password'];
    
    if (empty($user_id) || empty($new_pass)) {
        $error = "Please select a user and enter a new password.";
    } else {
        $hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($stmt->execute([$hash, $user_id])) {
            $message = "Password updated successfully for User ID: $user_id";
        } else {
            $error = "Failed to update password.";
        }
    }
}

// Fetch all users for selection
$users = $pdo->query("SELECT id, name, email, role FROM users ORDER BY role, name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PowerUser Reset - University ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --indigo: #4e73df; --dark-indigo: #2e59d9; }
        body { background: #f8f9fc; font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        .reset-card { border: none; border-radius: 1.5rem; box-shadow: 0 1rem 3rem rgba(0,0,0,.1); overflow: hidden; }
        .user-list { height: 400px; overflow-y: auto; border: 1px solid #e3e6f0; border-radius: 1rem; background: #fff; }
        .user-item { cursor: pointer; transition: all 0.2s; border-bottom: 1px solid #f1f3f9; padding: 12px 15px; }
        .user-item:hover { background: #f8f9fc; }
        .user-item.selected { background: var(--indigo); color: white; }
        .user-item.selected .text-muted { color: rgba(255,255,255,0.7) !important; }
        .search-box { border-radius: 2rem; border: 1px solid #d1d3e2; padding-left: 2.5rem; }
        .search-icon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #b7b9cc; }
        .btn-indigo { background: var(--indigo); color: white; border-radius: 2rem; padding: 0.8rem 2rem; font-weight: 600; border: none; }
        .btn-indigo:hover { background: var(--dark-indigo); color: white; }
        .role-badge { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; }
        .drag-zone { border: 2px dashed #d1d3e2; border-radius: 1rem; padding: 2rem; text-align: center; transition: all 0.3s; background: #fff; }
        .drag-zone.dragover { border-color: var(--indigo); background: rgba(78, 115, 223, 0.05); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card reset-card">
                <div class="row g-0">
                    <!-- Left: User Selection -->
                    <div class="col-md-5 bg-white p-4 border-end">
                        <h4 class="fw-bold mb-4 text-dark"><i class="bi bi-people me-2"></i>Select User</h4>
                        <div class="position-relative mb-3">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" id="userSearch" class="form-control search-box" placeholder="Search name or email...">
                        </div>
                        <div class="user-list" id="userList">
                            <?php foreach ($users as $u): ?>
                            <div class="user-item" 
                                 data-id="<?= $u['id'] ?>" 
                                 data-name="<?= htmlspecialchars($u['name']) ?>"
                                 draggable="true" 
                                 ondragstart="drag(event)">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-bold name-text"><?= htmlspecialchars($u['name']) ?></div>
                                        <div class="small text-muted email-text"><?= htmlspecialchars($u['email']) ?></div>
                                    </div>
                                    <span class="badge bg-light text-dark border role-badge"><?= $u['role'] ?></span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Right: Reset Form -->
                    <div class="col-md-7 p-5 bg-light">
                        <div class="text-center mb-5">
                            <div class="display-6 fw-bold text-indigo mb-2">Power Reset</div>
                            <p class="text-muted">Drag a user from the list or click to select them for a password reset.</p>
                        </div>

                        <?php if($message): ?>
                            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i> <?= $message ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if($error): ?>
                            <div class="alert alert-danger border-0 shadow-sm" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
                            </div>
                        <?php endif; ?>

                        <div id="dropZone" class="drag-zone mb-4" ondrop="drop(event)" ondragover="allowDrop(event)">
                            <div id="dropContent">
                                <i class="bi bi-person-bounding-box display-4 text-muted opacity-25"></i>
                                <p class="mt-2 text-muted fw-bold">Drop User Here to Select</p>
                            </div>
                            <div id="selectedUserInfo" style="display:none;">
                                <div class="p-3 bg-white rounded-3 border shadow-sm">
                                    <h5 class="fw-bold text-indigo mb-0" id="selectedName">No User Selected</h5>
                                    <p class="text-muted small mb-0" id="selectedIdText">ID: -</p>
                                </div>
                                <button class="btn btn-link btn-sm text-danger mt-2" onclick="clearSelection()">Clear Selection</button>
                            </div>
                        </div>

                        <form method="POST" id="resetForm">
                            <input type="hidden" name="user_id" id="targetUserId">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-shield-lock text-muted"></i></span>
                                    <input type="text" name="new_password" class="form-control border-start-0 ps-0" placeholder="Enter new password" required>
                                </div>
                            </div>
                            <button type="submit" name="reset_password" class="btn btn-indigo w-100 shadow">
                                <i class="bi bi-lightning-fill me-2"></i> Update Password Now
                            </button>
                        </form>
                        
                        <div class="mt-5 text-center">
                            <a href="login.php" class="text-indigo text-decoration-none small fw-bold">
                                <i class="bi bi-arrow-left me-1"></i> Back to Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4 text-muted small">
                <i class="bi bi-shield-exclamation me-1"></i> <strong>Security Note:</strong> This is a powerful administrative tool. Delete this file after use.
            </div>
        </div>
    </div>
</div>

<script>
    function allowDrop(ev) {
        ev.preventDefault();
        document.getElementById("dropZone").classList.add("dragover");
    }

    function drag(ev) {
        ev.dataTransfer.setData("id", ev.currentTarget.getAttribute("data-id"));
        ev.dataTransfer.setData("name", ev.currentTarget.getAttribute("data-name"));
    }

    function drop(ev) {
        ev.preventDefault();
        document.getElementById("dropZone").classList.remove("dragover");
        const id = ev.dataTransfer.getData("id");
        const name = ev.dataTransfer.getData("name");
        selectUser(id, name);
    }

    // Click to select
    document.querySelectorAll('.user-item').forEach(item => {
        item.addEventListener('click', () => {
            const id = item.getAttribute('data-id');
            const name = item.getAttribute('data-name');
            selectUser(id, name);
        });
    });

    function selectUser(id, name) {
        document.getElementById("targetUserId").value = id;
        document.getElementById("selectedName").innerText = name;
        document.getElementById("selectedIdText").innerText = "User ID: " + id;
        document.getElementById("dropContent").style.display = "none";
        document.getElementById("selectedUserInfo").style.display = "block";
        document.getElementById("dropZone").style.borderColor = "#4e73df";
        document.getElementById("dropZone").style.background = "rgba(78, 115, 223, 0.05)";
        
        // Highlight in list
        document.querySelectorAll('.user-item').forEach(i => i.classList.remove('selected'));
        const active = document.querySelector(`.user-item[data-id="${id}"]`);
        if(active) active.classList.add('selected');
    }

    function clearSelection() {
        document.getElementById("targetUserId").value = "";
        document.getElementById("dropContent").style.display = "block";
        document.getElementById("selectedUserInfo").style.display = "none";
        document.getElementById("dropZone").style.borderColor = "#d1d3e2";
        document.getElementById("dropZone").style.background = "#fff";
        document.querySelectorAll('.user-item').forEach(i => i.classList.remove('selected'));
    }

    // Search functionality
    document.getElementById('userSearch').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let items = document.querySelectorAll('.user-item');
        
        items.forEach(item => {
            let name = item.querySelector('.name-text').innerText.toLowerCase();
            let email = item.querySelector('.email-text').innerText.toLowerCase();
            if (name.includes(filter) || email.includes(filter)) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }
        });
    });
    
    // UI feedback for dragover exit
    document.getElementById("dropZone").addEventListener("dragleave", function() {
        this.classList.remove("dragover");
    });
</script>

</body>
</html>