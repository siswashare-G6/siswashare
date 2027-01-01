<?php
require_once "../includes/db.php";
require_once "../includes/auth.php";
require_once "validate.php";
require_admin();
//which drive to edit
$id = 0;
if (isset($_GET["id"]))
{
    
$id = (int)$_GET["id"];
}
//find the events
$stmt = mysqli_prepare($conn, "SELECT * FROM move_out_drives WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$drive = mysqli_fetch_array(mysqli_stmt_get_result($stmt));
if (!$drive)
{
    
$_SESSION["message"] = "This event was not found.";
    
$_SESSION["message_type"] = "danger";
    
header("Location: index.php");
    
exit;
}
//fill the form with the old values
$errors = array();
$title = $drive["title"];
$point = $drive["collection_point_id"];
$date = $drive["drive_date"];
$description = $drive["description"];
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    
//copy what the user type   
$title = trim($_POST["title"]);
    
$point = $_POST["collection_point_id"];
    
$date = $_POST["drive_date"];
    
$description = trim($_POST["description"]);
    
$errors = check_drive($title, $point, $date, $description);
//check for the same place and date only when the form is correct
if (count($errors) == 0 && is_duplicate($conn, $point, $date, $id))
{
    
$errors[] = "There is already an event at this place on this date.";
}
    
//save only when there is no error    
if (count($errors) == 0)
    
{
        
$strSQL = "UPDATE move_out_drives
                   
SET collection_point_id = ?, title = ?, drive_date = ?, description = ?
                   
WHERE id = ?";
        
$stmt = mysqli_prepare($conn, $strSQL);
        
mysqli_stmt_bind_param($stmt, "isssi", $point, $title, $date, $description, $id);
        
if (mysqli_stmt_execute($stmt))
        
{
            
$_SESSION["message"] = "Collection event updated.";
            
$_SESSION["message_type"] = "success";
            
header("Location: index.php");
            
exit;
        
}
        
$errors[] = "Sorry, the event could not be saved.";
    
}
}
$points = mysqli_query($conn, "SELECT * FROM collection_points ORDER BY name");
$base = "../";
$page_title = "Edit collection event";
require "../includes/header.php";
?>
<h1 class="h3">Edit collection event</h1>
<?php
foreach ($errors as $error)
{
    
echo "<div class='alert alert-danger'>" . e($error) . "</div>";
}
?>
<form method="post" onsubmit="return checkEvent()" novalidate>
  
<div class="form-group">
    
<label for="title">Title</label>
    
<input type="text" class="form-control" id="title" name="title" value="<?php echo e($title); ?>">
<small class="text-danger" id="title_error"></small>
  
</div>
  
<div class="form-group">
    
<label for="collection_point_id">Collection point</label>
    
<select class="form-control" id="collection_point_id" name="collection_point_id">
      
<option value="">Choose a place</option>
      
<?php
      
while ($row = mysqli_fetch_array($points))
      
{
          
$selected = "";
          
if ($row["id"] == $point)
          
{
              
$selected = "selected";
          
}
          
echo "<option value='" . $row["id"] . "' " . $selected . ">" . e($row["name"]) . "</option>";
      
}
      
?>
    
</select>
<small class="text-danger" id="point_error"></small>
  
</div>
  
<div class="form-group">
    
<label for="drive_date">Date</label>
    
<input type="date" class="form-control" id="drive_date" name="drive_date" value="<?php echo e($date); ?>">
<small class="text-danger" id="date_error"></small>
  
</div>
  
<div class="form-group">
    
<label for="description">Description</label>
    
<textarea class="form-control" id="description" name="description"><?php echo e($description); ?></textarea>
<small class="text-danger" id="description_error"></small>
  
</div>
  
<button type="submit" class="btn btn-success">Save</button>
</form>
<script src="../js/event_form.js"></script>
<?php
require "../includes/footer.php";
mysqli_close($conn);
?>