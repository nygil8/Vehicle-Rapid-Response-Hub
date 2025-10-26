<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taxi Booking System</title>
   <style>
    body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
}

.container {
    width: 50%;
    margin: 0 auto;
    background: #fff;
    padding: 20px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

h1 {
    text-align: center;
    color: #333;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

input {
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
}

button {
    padding: 10px;
    background-color: #28a745;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background-color: #218838;
}

#availableTaxis {
    margin-top: 20px;
}
   </style>
</head>

<body>
    <div class="container">
        <h1>Taxi Booking</h1>
        <form id="bookingForm">
            <label for="userLocation">Your Location (Auto-detected):</label>
            <input type="text" id="userLocation" name="userLocation" required readonly>

            <label for="destination">Destination:</label>
            <input type="text" id="destination" name="destination" required>

            <button type="submit">Search Taxis</button>
        </form>

        <div id="availableTaxis"></div>
    </div>

    <script>
        // Use Geolocation API to get user's coordinates
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            alert("Geolocation is not supported by this browser.");
        }

        function showPosition(position) {
            const latitude = position.coords.latitude;
            const longitude = position.coords.longitude;
            reverseGeocode(latitude, longitude);
        }

        function showError(error) {
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    alert("User denied the request for Geolocation.");
                    break;
                case error.POSITION_UNAVAILABLE:
                    alert("Location information is unavailable.");
                    break;
                case error.TIMEOUT:
                    alert("The request to get user location timed out.");
                    break;
                case error.UNKNOWN_ERROR:
                    alert("An unknown error occurred.");
                    break;
            }
        }

        // Reverse Geocoding to convert latitude and longitude into a human-readable address
        function reverseGeocode(latitude, longitude) {
            const apiKey = 'AIzaSyCZL7pP4KNOv6DlcYat7D-Ps1_SOqnsC4A'; // Replace with your Google Maps API Key
            const geocodeUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

            fetch(geocodeUrl)
                .then(response => response.json())
                .then(data => {
                    const locationInput = document.getElementById('userLocation');
                    if (data.status === 'OK') {
                        const userLocation = data.results[0].formatted_address;
                        locationInput.value = userLocation;
                    } else {
                        alert('Failed to get the address.');
                    }
                })
                .catch(error => console.log('Error:', error));
        }

        document.getElementById('bookingForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const userLocation = document.getElementById('userLocation').value;
            const destination = document.getElementById('destination').value;

            // Fetch available taxis near user's location
            fetch('search_taxis.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ userLocation, destination })
            })
            .then(response => response.json())
            .then(data => {
                const availableTaxisDiv = document.getElementById('availableTaxis');
                availableTaxisDiv.innerHTML = '<h3>Available Taxis:</h3>';

                data.forEach(taxi => {
                    availableTaxisDiv.innerHTML += `
                        <p>Taxi: ${taxi.license_plate}, Driver: ${taxi.driver_name}, Rating: ${taxi.rating}</p>
                        <button onclick="callDriver('${taxi.phone}', '${taxi.driver_name}')">Call Driver</button>
                    `;
                });
            });
        });

        function callDriver(phone, driverName) {
            alert(`Calling ${driverName} at: ${phone}`);
            window.location.href = 'tel:' + phone;
        }
    </script>
</body>
</html>
