function checkEvent()
{
//read what user type
var title = document.getElementById("title").value.trim();
  
var point = document.getElementById("collection_point_id").value;
  
var date = document.getElementById("drive_date").value;
  
var description = document.getElementById("description").value.trim();
  
var valid = true;
  
//clear the old messages  
document.getElementById("title_error").innerHTML = "";
  
document.getElementById("point_error").innerHTML = "";
  
document.getElementById("date_error").innerHTML = "";
  
document.getElementById("description_error").innerHTML = "";
  
//compare with the chosen date  
var today = new Date();
  
today.setHours(0, 0, 0, 0);
  
if (title.length < 3 || title.length > 100)
  
{
    
document.getElementById("title_error").innerHTML = "Title must be 3 to 100 characters.";
    
valid = false;
  
}
  
if (point == "")
  
{
    
document.getElementById("point_error").innerHTML = "Choose a collection point.";
    
valid = false;
  
}
  
if (date == "")
  
{
    
document.getElementById("date_error").innerHTML = "Choose a date.";
    
valid = false;
  
}
  
else if (new Date(date + "T00:00:00") < today)
  
{
    
document.getElementById("date_error").innerHTML = "The date cannot be in the past.";
    
valid = false;
  
}
  
if (description.length < 5 || description.length > 500)
  
{
    
document.getElementById("description_error").innerHTML = "Description must be 5 to 500 characters.";
    
valid = false;
  
}
  
//false stops the form from being sent  
return valid;
}