<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";
require_once "../items/validate.php";

if (empty($_SESSION["user_id"]))
{
    $_SESSION["message"]      = "Please log in as an administrator.";
    $_SESSION["message_type"] = "warning";
    header("Location: ../login.php");
    exit;
}

if (($_SESSION["role"] ?? "") !== "admin")
{
    $_SESSION["message"]      = "Access denied. Administrators only.";
    $_SESSION["message_type"] = "danger";
    header("Location: ../items/index.php");
    exit;
}

function get_count($conn, $sql)
{
    try
    {
        $res = mysqli_query($conn, $sql);
        if (!$res) return 0;
        $row = mysqli_fetch_row($res);
        return (int)($row[0] ?? 0);
    }
    catch (Throwable $e)
    {
        return 0;
    }
}

$stats = array(
    "total_items"     => get_count($conn, "SELECT COUNT(*) FROM items"),
    "pending_items"   => get_count($conn, "SELECT COUNT(*) FROM items WHERE status = 'pending'"),
    "available_items" => get_count($conn, "SELECT COUNT(*) FROM items WHERE status = 'available'"),
    "total_requests"  => get_count($conn, "SELECT COUNT(*) FROM item_requests"),
    "open_points"     => get_count($conn, "SELECT COUNT(*) FROM collection_points WHERE status = 'open'"),
    "total_points"    => get_count($conn, "SELECT COUNT(*) FROM collection_points"),
    "students"        => get_count($conn, "SELECT COUNT(*) FROM users WHERE role = 'student'"),
    "drives"          => get_count($conn, "SELECT COUNT(*) FROM move_out_drives"),
);

$all_items     = array();
$pending_items = array();
$db_error      = false;

try
{
    $sql_all = "SELECT i.*, c.name AS category_name, cp.name AS point_name, cp.campus, u.name AS owner_name
                FROM items i
                JOIN categories c ON i.category_id = c.id
                JOIN collection_points cp ON i.collection_point_id = cp.id
                JOIN users u ON i.user_id = u.id
                ORDER BY FIELD(i.status, 'pending', 'available', 'reserved', 'collected', 'rejected'), i.created_at DESC";
    $res_all = mysqli_query($conn, $sql_all);

    if ($res_all)
    {
        while ($row = mysqli_fetch_assoc($res_all))
        {
            $all_items[] = $row;
            if ($row["status"] === "pending")
            {
                $pending_items[] = $row;
            }
        }
    }
}
catch (Throwable $e)
{
    $db_error = true;
}

$base       = "../";
$page_title = "Admin Dashboard";
require "../includes/header.php";
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Admin Dashboard</h1>
        <p class="text-muted small mb-0">Overview and moderation panel for SiswaShare (SDG 12).</p>
    </div>
    <div class="mt-2 mt-md-0">
        <a href="../items/create.php" class="btn btn-success btn-sm mr-1">+ Add Item</a>
        <a href="../collection_points/index.php" class="btn btn-outline-secondary btn-sm mr-1">Collection Points</a>
        <a href="../requests/index.php" class="btn btn-outline-secondary btn-sm">Item Requests</a>
    </div>
</div>

<?php if ($db_error): ?>
    <div class="alert alert-danger">Could not load some dashboard records right now.</div>
<?php endif; ?>

<!-- Summary Stat Cards -->
<div class="row mb-4">
    <div class="col-6 col-md-3 mb-3">
        <div class="card shadow-sm h-100" style="border-left: 4px solid #28a745;">
            <div class="card-body">
                <div class="small text-muted">Total Items</div>
                <div class="h3 mb-0"><?php echo $stats["total_items"]; ?></div>
                <small class="text-success"><?php echo $stats["available_items"]; ?> available</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card shadow-sm h-100" style="border-left: 4px solid #ffc107;">
            <div class="card-body">
                <div class="small text-muted">Pending Approval</div>
                <div class="h3 mb-0"><?php echo $stats["pending_items"]; ?></div>
                <small class="text-muted">Items awaiting review</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card shadow-sm h-100" style="border-left: 4px solid #17a2b8;">
            <div class="card-body">
                <div class="small text-muted">Item Requests</div>
                <div class="h3 mb-0"><?php echo $stats["total_requests"]; ?></div>
                <small class="text-muted"><?php echo $stats["students"]; ?> students</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card shadow-sm h-100" style="border-left: 4px solid #007bff;">
            <div class="card-body">
                <div class="small text-muted">Collection Points</div>
                <div class="h3 mb-0"><?php echo $stats["open_points"]; ?>/<?php echo $stats["total_points"]; ?></div>
                <small class="text-muted"><?php echo $stats["drives"]; ?> collection event(s)</small>
            </div>
        </div>
    </div>
</div>

<!-- Pending Items Approval Queue -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white font-weight-bold">Pending Items Review</div>
    <div class="card-body">
        <?php if (count($pending_items) === 0): ?>
            <p class="text-muted small mb-0">No items waiting for approval.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Owner</th>
                            <th>Point</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending_items as $p): ?>
                            <tr>
                                <td><a href="../items/view.php?id=<?php echo (int)$p["id"]; ?>"><?php echo e($p["name"]); ?></a></td>
                                <td><?php echo e($p["category_name"]); ?></td>
                                <td><?php echo e($p["owner_name"]); ?></td>
                                <td><?php echo e($p["point_name"]); ?></td>
                                <td class="text-nowrap">
                                    <form method="post" action="item_status.php" class="d-inline">
                                        <input type="hidden" name="item_id" value="<?php echo (int)$p["id"]; ?>">
                                        <input type="hidden" name="status" value="available">
                                        <button type="submit" class="btn btn-success btn-sm mr-1">Approve</button>
                                    </form>
                                    <form method="post" action="item_status.php" class="d-inline">
                                        <input type="hidden" name="item_id" value="<?php echo (int)$p["id"]; ?>">
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- All Items Table -->
<div class="card shadow-sm">
    <div class="card-header bg-white font-weight-bold">All Item Listings</div>
    <div class="card-body">
        <?php if (count($all_items) === 0): ?>
            <p class="text-muted small mb-0">No items found in database.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Owner</th>
                            <th>Campus</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_items as $row): ?>
                            <tr>
                                <td><?php echo (int)$row["id"]; ?></td>
                                <td><?php echo e($row["name"]); ?></td>
                                <td><?php echo e($row["category_name"]); ?></td>
                                <td><?php echo e($row["owner_name"]); ?></td>
                                <td><?php echo e($row["campus"]); ?></td>
                                <td><span class="badge <?php echo item_status_badge($row["status"]); ?>"><?php echo e(ucfirst($row["status"])); ?></span></td>
                                <td class="text-nowrap">
                                    <a href="../items/view.php?id=<?php echo (int)$row["id"]; ?>" class="btn btn-outline-success btn-sm mr-1">View</a>
                                    <a href="../items/edit.php?id=<?php echo (int)$row["id"]; ?>" class="btn btn-outline-primary btn-sm mr-1">Edit</a>
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm js-delete-btn"
                                            data-toggle="modal"
                                            data-target="#deleteModal"
                                            data-id="<?php echo (int)$row["id"]; ?>"
                                            data-name="<?php echo e($row["name"]); ?>">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Delete <strong id="delete-item-name">this item</strong> permanently?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form method="post" action="../items/delete.php" class="d-inline">
                    <input type="hidden" name="item_id" id="delete-item-id" value="">
                    <input type="hidden" name="redirect" value="dashboard">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll(".js-delete-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
        document.getElementById("delete-item-id").value = btn.dataset.id;
        document.getElementById("delete-item-name").textContent = btn.dataset.name;
    });
});
</script>

<?php require "../includes/footer.php"; ?>