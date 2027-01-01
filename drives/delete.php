<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";
require_admin();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"]))
{
    $id = (int)$_POST["id"];

    $stmt = mysqli_prepare($conn, "DELETE FROM move_out_drives WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt))
    {
        $_SESSION["message"] = "Collection event deleted.";
        $_SESSION["message_type"] = "success";
    }
    else
    {
        $_SESSION["message"] = "Sorry, the event could not be deleted.";
        $_SESSION["message_type"] = "danger";
    }
}

header("Location: index.php");
exit;