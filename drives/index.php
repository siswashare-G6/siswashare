<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";
require_once "weather.php";
//read the search box and the campus list
$keyword = "";
$campus = "";
if (isset($_GET["keyword"]))
{
    
$keyword = trim($_GET["keyword"]);
}
if (isset($_GET["campus"]))
{
    
$campus = $_GET["campus"];
}
//JOIN gets the name and campus of the collection point
$strSQL = "SELECT d.id, d.title, d.drive_date, d.description, c.name, c.campus, c.latitude, c.longitude
           
FROM move_out_drives d
           
INNER JOIN collection_points c ON d.collection_point_id = c.id
           
WHERE (d.title LIKE ? OR c.name LIKE ?) AND c.campus LIKE ?
           
ORDER BY d.drive_date";
$like_keyword = "%" . $keyword . "%";
$like_campus = "%" . $campus . "%";
$stmt = mysqli_prepare($conn, $strSQL);
mysqli_stmt_bind_param($stmt, "sss", $like_keyword, $like_keyword, $like_campus);
mysqli_stmt_execute($stmt);
$rs = mysqli_stmt_get_result($stmt);
$base = "../";
$page_title = "Collection events";
require "../includes/header.php";
?>
<h1 class="h3">Collection events</h1>
<script src="../js/weather.js"></script>
<?php
if (is_admin())
{
    
echo "<p><a class='btn btn-success' href='create.php'>Add event</a></p>";
}
?>
<form method="get" class="row mb-3">
  
<div class="col-md-6 mb-2">
    
<input type="text" class="form-control" name="keyword" placeholder="Title or place" value="<?php echo e($keyword); ?>">
  
</div>
  
<div class="col-md-3 mb-2">
    
<select class="form-control" name="campus">
      
<option value="">All campuses</option>
      
<option value="Pekan" <?php if ($campus == "Pekan") echo "selected"; ?>>Pekan</option>
      
<option value="Gambang" <?php if ($campus == "Gambang") echo "selected"; ?>>Gambang</option>
    
</select>
  
</div>
  
<div class="col-md-3 mb-2">
    
<button type="submit" class="btn btn-success">Search</button>
    
<a class="btn btn-outline-secondary" href="index.php">Reset</a>
  
</div>
</form>
<?php
if (mysqli_num_rows($rs) == 0)
{
    
echo "<div class='alert alert-info'>No events found.</div>";
}
while ($row = mysqli_fetch_array($rs))
{
    
echo "<div class='card card-body mb-3'>";
    
echo "<h2 class='h5'>" . e($row["title"]) . "</h2>";
    
echo "<p>Date: " . e($row["drive_date"]) . "</p>";
    
echo "<p>Place: " . e($row["name"]) . ", " . e($row["campus"]) . "</p>";
    
echo "<p>" . e($row["description"]) . "</p>";
    
show_weather($row);
    
if (is_admin())
    
{
        
echo "<form method='post' action='delete.php' onsubmit=\"return confirm('Delete this event?');\">";
        
echo "<a class='btn btn-outline-success btn-sm' href='edit.php?id=" . $row["id"] . "'>Edit</a> ";
        
echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
        
echo "<button type='submit' class='btn btn-outline-danger btn-sm'>Delete</button>";
        
echo "</form>";
    
}
    
echo "</div>";
}
echo "<p class='small text-muted'>Weather data by <a href='https://open-meteo.com/'>Open-Meteo.com</a></p>";
require "../includes/footer.php";
mysqli_close($conn);
?>