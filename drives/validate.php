<?php
date_default_timezone_set("Asia/Kuala_Lumpur");
function check_drive($title, $point, $date, $description)
{
    
$errors = array();
    
if (strlen($title) < 3 || strlen($title) > 100)
    
{
        
$errors[] = "Title must be 3 to 100 characters.";
    
}
    
if ($point == "")
    
{
        
$errors[] = "Choose a collection point.";
    
}
    
if ($date == "")
    
{
        
$errors[] = "Choose a date.";
    
}
    
elseif ($date < date("Y-m-d"))
    
{
        
$errors[] = "The date cannot be in the past.";
    
}
    
if (strlen($description) < 5 || strlen($description) > 500)
    
{
        
$errors[] = "Description must be 5 to 500 characters.";
    
}
    
return $errors;
}
//is there another event at the same place on the same date?
function is_duplicate($conn, $point, $date, $id)
{
    
$stmt = mysqli_prepare($conn, "SELECT id FROM move_out_drives WHERE collection_point_id = ? AND drive_date = ? AND id <> ?");
    
mysqli_stmt_bind_param($stmt, "isi", $point, $date, $id);
    
mysqli_stmt_execute($stmt);
    
$rs = mysqli_stmt_get_result($stmt);
    
return mysqli_num_rows($rs) > 0;
}