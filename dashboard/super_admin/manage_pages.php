<?php 
require_once '../../includes/header.php'; 

// Handle Create Page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_page'])) {
    $pName = $_POST['page_name'];
    $pUrl = $_POST['page_url'];
    $pParent = $_POST['parent_id'];
    $pIcon = $_POST['icon_class'];
    $roles = $_POST['roles'] ?? [];

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO sys_pages (parent_id, page_name, page_url, icon_class) VALUES (?,?,?,?)");
        $stmt->execute([$pParent, $pName, $pUrl, $pIcon]);
        $pageId = $pdo->lastInsertId();

        $permStmt = $pdo->prepare("INSERT INTO role_access (role_key, page_id) VALUES (?, ?)");
        foreach($roles as $rKey) {
            $permStmt->execute([$rKey, $pageId]);
        }
        $pdo->commit();
        $msg = "Page created successfully.";
    } catch(Exception $e) { $pdo->rollBack(); $error = $e->getMessage(); }
}

// Handle Bulk Access Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_access'])) {
    $access_matrix = $_POST['access'] ?? []; // format: [page_id][role_key] = 1
    
    $pdo->beginTransaction();
    try {
        // Clear all access first (DANGEROUS but efficient for this implementation)
        // Better: Only clear what we are managing
        $pdo->query("DELETE FROM role_access");
        
        $stmt = $pdo->prepare("INSERT INTO role_access (page_id, role_key) VALUES (?, ?)");
        foreach($access_matrix as $pid => $roles) {
            foreach($roles as $rkey => $val) {
                $stmt->execute([$pid, $rkey]);
            }
        }
        $pdo->commit();
        $msg = "Access permissions updated successfully.";
    } catch(Exception $e) { $pdo->rollBack(); $error = $e->getMessage(); }
}

// Fetch Data for Grid
$all_pages = $pdo->query("SELECT * FROM sys_pages ORDER BY parent_id, sort_order")->fetchAll();
$all_roles = $pdo->query("SELECT * FROM sys_roles")->fetchAll();
$existing_access = $pdo->query("SELECT page_id, role_key FROM role_access")->fetchAll(PDO::FETCH_GROUP|PDO::FETCH_COLUMN);
?>

<div class="row g-4">
    <div class="col-12">
        <div class="card card-indigo card-outline">
            <div class="card-header bg-white"><h3 class="card-title fw-bold">Add New Page</h3></div>
            <div class="card-body">
                <?php if(isset($msg)) echo "<div class='alert alert-success small py-2'>$msg</div>"; ?>
                <?php if(isset($error)) echo "<div class='alert alert-danger small py-2'>$error</div>"; ?>
                <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label>Page Name</label>
                <input type="text" name="page_name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>URL</label>
                <input type="text" name="page_url" class="form-control" placeholder="dashboard/..." required>
            </div>
            <div class="col-md-6">
                <label>Parent Menu</label>
                <select name="parent_id" class="form-select">
                    <option value="0">Root (No Parent)</option>
                    <?php 
                    $parents = $pdo->query("SELECT * FROM sys_pages WHERE page_url = '#'")->fetchAll();
                    foreach($parents as $p) echo "<option value='{$p['id']}'>{$p['page_name']}</option>";
                    ?>
                </select>
            </div>
            <div class="col-md-6">
                <label>Icon (Bootstrap Icons)</label>
                <input type="text" name="icon_class" class="form-control" placeholder="bi bi-circle">
            </div>
            <div class="col-12">
                <label class="form-label d-block">Assign Access Immediately:</label>
                <?php 
                $roles = $pdo->query("SELECT * FROM sys_roles")->fetchAll();
                foreach($roles as $r): 
                ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="roles[]" value="<?= $r['role_key'] ?>" checked>
                    <label class="form-check-label"><?= $r['role_name'] ?></label>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="col-12">
                <button type="submit" name="create_page" class="btn btn-primary w-100">Create Page</button>
            </div>
        </form>
    </div>
</div>

<div class="col-12">
    <div class="card card-indigo card-outline">
        <div class="card-header bg-white">
            <h3 class="card-title fw-bold">Access Control Grid</h3>
            <div class="card-tools">
                <button type="submit" form="accessForm" name="update_access" class="btn btn-success btn-sm">
                    <i class="bi bi-save"></i> Save All Permissions
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <form method="POST" id="accessForm">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3" style="width: 250px;">Page Name</th>
                                <?php foreach($all_roles as $r): ?>
                                    <th class="text-center small text-uppercase" title="<?= $r['role_key'] ?>">
                                        <?= htmlspecialchars($r['role_name']) ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($all_pages as $p): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <i class="<?= $p['icon_class'] ?: 'bi bi-circle' ?> text-muted me-2"></i>
                                        <div>
                                            <div class="fw-bold"><?= htmlspecialchars($p['page_name']) ?></div>
                                            <code class="small text-muted"><?= htmlspecialchars($p['page_url']) ?></code>
                                        </div>
                                    </div>
                                </td>
                                <?php foreach($all_roles as $r): 
                                    $has_access = isset($existing_access[$p['id']]) && in_array($r['role_key'], $existing_access[$p['id']]);
                                ?>
                                <td class="text-center">
                                    <input type="checkbox" name="access[<?= $p['id'] ?>][<?= $r['role_key'] ?>]" 
                                           class="form-check-input" <?= $has_access ? 'checked' : '' ?>>
                                </td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<?php require_once '../../includes/footer.php'; ?>