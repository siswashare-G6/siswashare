<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";
require_admin();

$id = 0;
if (isset($_POST["id"]))
{
    $id = (int)$_POST["id"];
}


$used = 0;
$stmt = mysqli_prepare($conn, "SELECT (SELECT COUNT(*) FROM items WHERE collection_point_id = ?)
    + (SELECT COUNT(*) FROM move_out_drives WHERE collection_point_id = ?)");
mysqli_stmt_bind_param($stmt, "ii", $id, $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $used);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
{
    $used = mysqli_num_rows($rs_items) + mysqli_num_rows($rs_drives);
}

$_SESSION["message_type"] = "danger";
if ($used > 0)
{
    $_SESSION["message"] = "This point is still used by items or drives. Set it to closed instead.";
}
else
{
    $deleted = false;
    $stmt = mysqli_prepare($conn, "DELETE FROM collection_points WHERE id = ?");
    if ($stmt)
    {
        mysqli_stmt_bind_param($stmt, "i", $id);
        $deleted = mysqli_stmt_execute($stmt);
    }

    if (!$deleted)
    {
        $_SESSION["message"] = "Sorry, the collection point could not be deleted.";
    }
    elseif (mysqli_stmt_affected_rows($stmt) == 0)
    {
        $_SESSION["message"] = "That collection point was not found.";
    }
    else
    {
        $_SESSION["message"] = "Collection point deleted.";
        $_SESSION["message_type"] = "success";
    }
}

mysqli_close($conn);
header("Location: index.php");
exit;
