//weather forecast from open meteo no need api key
function weatherText(code)
{
  
if (code == 0) { return "Clear sky"; }
  
if (code <= 2) { return "Partly cloudy"; }
  
if (code == 3) { return "Cloudy"; }
  
if (code == 45 || code == 48) { return "Fog"; }
  
if (code >= 51 && code <= 57) { return "Drizzle"; }
  
if (code >= 61 && code <= 67) { return "Rain"; }
  
if (code >= 80 && code <= 82) { return "Rain showers"; }
  
if (code >= 95) { return "Thunderstorm"; }
  
return "Forecast";
}

function loadWeather(box, latitude, longitude, date)
{
  
var url = "https://api.open-meteo.com/v1/forecast"
    + 
"?latitude=" + latitude
    + 
"&longitude=" + longitude
    + 
"&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max"
    + 
"&timezone=auto"
    + 
"&start_date=" + date
    + 
"&end_date=" + date;
  
fetch(url)
    
.then(function(response) { return response.json(); })
    
.then(function(data) { showWeather(box, data); })
    
.catch(function() { weatherFailed(box); });
}
function showWeather(box, data)
{
  
var day = data.daily;
  
var code = day.weather_code[0];
  
var low = day.temperature_2m_min[0];
  
var high = day.temperature_2m_max[0];
  
var rain = day.precipitation_probability_max[0];
  
if (code == null || low == null || high == null || rain == null)
  
{
    
weatherFailed(box);
  
}
  
else
  
{
    
var text = weatherText(code) + ", " + low + "–" + high + "°C, " + rain + "% chance of rain.";
    
if (rain >= 60)
    
{
      
text = text + " Bring an umbrella and cover your items.";
    
}
    
document.getElementById(box).innerHTML = text;
  
}
}
//message when the weather cannot be shown
function weatherFailed(box)
{
  
document.getElementById(box).innerHTML = "The weather forecast is not available now. The event details are still correct.";
}