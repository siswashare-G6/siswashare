<?php
require_once "includes/db.php";
require_once "includes/auth.php";
require_once "drives/weather.php";
$today = date("Y-m-d");
$strSQL = "SELECT d.id, d.title, d.drive_date, c.name, c.campus, c.latitude, c.longitude
           
FROM move_out_drives d
           
INNER JOIN collection_points c ON d.collection_point_id = c.id
           
WHERE d.drive_date >= ?
           
ORDER BY d.drive_date
           
LIMIT 3";
$stmt = mysqli_prepare($conn, $strSQL);
mysqli_stmt_bind_param($stmt, "s", $today);
mysqli_stmt_execute($stmt);
$rs = mysqli_stmt_get_result($stmt);
$base = "";
$page_title = "Home";
require "includes/header.php";
?>
<div class="card card-body mb-4">
  
<h1 class="h2">Give your hostel items a second life</h1>
  
<p class="lead">SiswaShare helps UMPSA students pass on items they no longer need   
so less is thrown away at move-out time.</p>
  
<p class="mb-0">
    
<a class="btn btn-success" href="drives/index.php">See collection events</a>
    
<a class="btn btn-outline-success" href="items/index.php">Browse items</a>
  
</p>
</div>
<h2 class="h4">How it works</h2>
<div class="row">
  
<div class="col-md-4 mb-4">
    
<div class="card card-body h-100">
      
<h3 class="h5">1. Find a place</h3>
      
<p>See the collection points on the campus map.</p>
      
<a href="collection_points/index.php">Collection points</a>
    
</div>
  
</div>
  
<div class="col-md-4 mb-4">
    
<div class="card card-body h-100">
      
<h3 class="h5">2. Bring your items</h3>
      
<p>Join a collection event and check the weather before you go.</p>
      
<a href="drives/index.php">Collection events</a>
    
</div>
  
</div>
  
<div class="col-md-4 mb-4">
    
<div class="card card-body h-100">
      
<h3 class="h5">3. Get what you need</h3>
      
<p>Find an item from another student for free.</p>
      
<a href="items/index.php">Item listings</a>
    
</div>
  
</div>
</div>
<h2 class="h4">Next collection events</h2>
<script src="js/weather.js"></script>
<?php
if (mysqli_num_rows($rs) == 0)
{
    
echo "<div class='alert alert-info'>There are no upcoming events yet.</div>";
}
echo "<div class='row'>";
while ($row = mysqli_fetch_array($rs))
{
    
echo "<div class='col-md-4 mb-4'>";
    
echo "<div class='card card-body h-100'>";
    
echo "<h3 class='h5'>" . e($row["title"]) . "</h3>";
    
echo "<p>Date: " . e($row["drive_date"]) . "</p>";
    
echo "<p>Place: " . e($row["name"]) . ", " . e($row["campus"]) . "</p>";
    
show_weather($row);
    
echo "</div>";
    
echo "</div>";
}
echo "</div>";
echo "<p class='small text-muted'>Weather data by <a href='https://open-meteo.com/'>Open-Meteo.com</a></p>";
?>
<div class="card card-body">
  
<h2 class="h5">Why it matters: SDG 12</h2>
  
<p class="mb-0">SDG 12 is about responsible consumption and production.   
Every kettle, book or hanger that is used again is one less thing in the bin.</p>
</div>
<?php
require "includes/footer.php";
mysqli_close($conn);
?>