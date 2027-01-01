<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($page_title); ?> | SiswaShare</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css?v=<?php echo filemtime(__DIR__ . "/../css/style.css"); ?>">
</head>
<body>

<?php
// Used to highlight the menu link of the current page
$current = $_SERVER["PHP_SELF"];
?>

<!-- Menu bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">
            &#127891; SiswaShare
            <?php if (is_admin()): ?>
                <span class="badge badge-warning">Admin</span>
            <?php endif; ?>
        </span>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <!-- Page links -->
            <ul class="navbar-nav mx-auto">
                                <li class="nav-item">
                    <a class="nav-link <?php if ($page_title == "Home") echo "active"; ?>"
                       href="<?php echo $base; ?>index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if (strpos($current, "/drives/") !== false) echo "active"; ?>"
                       href="<?php echo $base; ?>drives/index.php">Collection events</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if (strpos($current, "/collection_points/") !== false) echo "active"; ?>"
                       href="<?php echo $base; ?>collection_points/index.php">Collection points</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php if (strpos($current, "/items/") !== false) echo "active"; ?>"
                       href="<?php echo $base; ?>items/index.php">Item listings</a>
                </li>

                <?php if (isset($_SESSION["user_id"])): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php if (strpos($current, "/requests/index.php") !== false) echo "active"; ?>"
                           href="<?php echo $base; ?>requests/index.php">
                            <?php echo is_admin() ? "All requests" : "My requests"; ?>
                        </a>
                    </li>

                    <?php if (is_admin()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos($current, "/admin/") !== false) echo "active"; ?>"
                               href="<?php echo $base; ?>admin/dashboard.php">Dashboard</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?php if (strpos($current, "/requests/create.php") !== false) echo "active"; ?>"
                               href="<?php echo $base; ?>requests/create.php">Get an item</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <!-- Account links -->
            <ul class="navbar-nav">
                <?php if (isset($_SESSION["user_id"])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base; ?>logout.php">&#8618; Log out</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base; ?>login.php">Log in</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base; ?>register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-4">

<?php
// Show a one-time message, then remove it
if (isset($_SESSION["message"]))
{
    echo "<div class='alert alert-" . e($_SESSION["message_type"]) . "'>"
        . e($_SESSION["message"])
        . "</div>";

    unset($_SESSION["message"], $_SESSION["message_type"]);
}
?>