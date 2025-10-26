<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Geolocation</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }
    .location-container {
      margin: 20px 0;
      padding: 10px;
      border: 1px solid #ccc;
      background-color: #f9f9f9;
    }
    #location-output {
      margin-top: 10px;
    }
    .loading {
      color: #007bff;
    }
  </style>
</head>
<body>

<h2>Fetch Your Location</h2>
<button onclick="getLocation()">Get My Location</button>

<div class="location-container">
  <p id="location-output">Click the button to get your location.</p>
</div>

<script>
  function getLocation() {
    const output = document.getElementById("location-output");

    if (navigator.geolocation) {
      output.innerHTML = "<span class='loading'>Fetching location...</span>";

      navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
      output.innerHTML = "Geolocation is not supported by this browser.";
    }
  }

  function showPosition(position) {
    const lat = position.coords.latitude;
    const long = position.coords.longitude;
    document.getElementById("location-output").innerHTML = `Latitude: ${lat} <br> Longitude: ${long}`;
  }

  function showError(error) {
    switch (error.code) {
      case error.PERMISSION_DENIED:
        document.getElementById("location-output").innerHTML = "User denied the request for Geolocation.";
        break;
      case error.POSITION_UNAVAILABLE:
        document.getElementById("location-output").innerHTML = "Location information is unavailable.";
        break;
      case error.TIMEOUT:
        document.getElementById("location-output").innerHTML = "The request to get user location timed out.";
        break;
      case error.UNKNOWN_ERROR:
        document.getElementById("location-output").innerHTML = "An unknown error occurred.";
        break;
    }
  }
</script>

</body>
</html>
