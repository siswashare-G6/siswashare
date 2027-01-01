<?php
//malaysian time so (today) is correct on any server
date_default_timezone_set("Asia/Kuala_Lumpur");
function show_weather($drive)
{
    
$today = date("Y-m-d");
    
//open meteo bagi 16 days which is today and the next 15 days
    
$last_day = date("Y-m-d", strtotime("+15 days"));
    
if ($drive["drive_date"] < $today)
    
{
        
echo "<p class='small text-muted mb-2'>This event has finished.</p>";
    
}
    
elseif ($drive["drive_date"] > $last_day)
    
{
        
$from = date("j M Y", strtotime($drive["drive_date"] . " -15 days"));
        
echo "<p class='small text-muted mb-2'>Weather forecast available from " . $from . ".</p>";
    
}
    
else
    
{
        
$box = "weather" . $drive["id"];
        
echo "<p class='small alert alert-light border p-2 mb-2' id='" . $box . "'>Loading weather forecast...</p>";
        
echo "<script>loadWeather('" . $box . "', " . $drive["latitude"] . ", " . $drive["longitude"] . ", '" . $drive["drive_date"] . "');</script>";
    
}
}