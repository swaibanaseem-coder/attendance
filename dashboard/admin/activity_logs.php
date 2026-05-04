<?php 
require_once __DIR__ . '/../../includes/header.php'; 

// Fetch logs with user details
$sql = "SELECT al.*, u.name as user_name, u.role as user_role 
        FROM activity_logs al 
        LEFT JOIN users u ON al.user_id = u.id 
        ORDER BY al.created_at DESC LIMIT 100";
$logs = $pdo->query($sql)->fetchAll();
?>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-indigo"><i class="bi bi-shield-check me-2"></i>System Activity Audit</h5>
        <button class="btn btn-light btn-sm shadow-sm px-3" onclick="location.reload()"><i class="bi bi-arrow-clockwise me-1"></i> Refresh</button>
    </div>
    <div class="card-body px-0 py-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                        <th>IP Address</th>
                        <th class="pe-4 text-end">Device/Agent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $l): 
                        $badge = ($l['user_role'] === 'super_admin') ? 'danger' : (($l['user_role'] === 'teacher') ? 'primary' : 'success');
                    ?>
                    <tr>
                        <td class="ps-4 small fw-bold text-dark"><?= date('d-M H:i', strtotime($l['created_at'])) ?></td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($l['user_name'] ?: 'System/Guest') ?></div>
                            <?php if($l['user_role']): ?><span class="badge bg-<?= $badge ?>-subtle text-<?= $badge ?> mt-1"><?= $l['user_role'] ?></span><?php endif; ?>
                        </td>
                        <td><span class="fw-bold text-indigo"><?= htmlspecialchars($l['action']) ?></span></td>
                        <td class="small text-muted" style="max-width: 250px;"><?= htmlspecialchars($l['description']) ?></td>
                        <td><code><?= $l['ip_address'] ?></code></td>
                        <td class="pe-4 text-end small text-muted truncate-agent" title="<?= $l['user_agent'] ?>">
                            <?= substr($l['user_agent'], 0, 30) ?>...
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($logs)): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">No activities have been logged yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.bg-primary-subtle { background-color: #e0e7ff; }
.bg-danger-subtle { background-color: #fee2e2; }
.bg-success-subtle { background-color: #d1fae5; }
.text-indigo { color: #4e73df; }
.truncate-agent { cursor: help; }
</style>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
