<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Form</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&display=swap');

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #121212;
            color: #e0e0e0;
            margin: 0;
            padding: 0;
        }

        .container_box {
            max-width: 700px;
            margin: 50px auto;
            padding: 20px;
            background-color: #1e1e1e;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h2 {
            font-family: 'Times New Roman', Times, serif;
            color: #ff9800;
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: calc(50% - 10px);
            padding: 10px;
            font-size: 16px;
            margin-bottom: 10px;
            border: 1px solid #333;
            border-radius: 4px;
            box-sizing: border-box;
            background-color: #2c2c2c;
            color: #e0e0e0;
        }

        input::placeholder,
        select::placeholder {
            color: #ff9800;
        }

        button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            cursor: pointer;
            background-color: #ff9800;
            color: white;
            border: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #fb8c00;
        }

        button:focus {
            outline: none;
        }

        .get-location-btn {
            background-color: #03a9f4;
            margin-bottom: 10px;
        }

        .get-location-btn:hover {
            background-color: #039be5;
        }

        .hidden {
            display: none;
        }

        .error {
            color: #f44336;
            margin-top: -10px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .location-info {
            margin-top: 20px;
            color: #ff9800;
        }
    </style>
</head>

<body>
    <?php include('nav.php'); ?>
    <div class="container_box">
        <center>
            <h2>Request Form</h2>
        </center>

        <form id="requestForm" action="submit.php" method="post" novalidate>
            <div class="form-group">
                <input type="text" id="name" name="name" placeholder="Name" required pattern="[A-Za-z\s]{2,50}"
                    title="Name should contain only letters and spaces, between 2 and 50 characters.">
                <span class="error hidden" id="nameError">Please enter a valid name (2-50 characters, letters and spaces only).</span>
            </div>
            <div class="form-group">
                <input type="text" id="mob" name="mob" placeholder="Mobile No" required pattern="\d{10}"
                    title="Mobile number should be 10 digits.">
                <span class="error hidden" id="mobError">Please enter a valid mobile number (10 digits).</span>
            </div>
            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Email" required>
                <span class="error hidden" id="emailError">Please enter a valid email address.</span>
            </div>
            <div class="form-group">
                <select id="locality" name="locality" required>
                    <option value="" disabled selected>Select Locality</option>
                    <option value="kattappana">Kattappana</option>
                    <option value="nedumkandam">Nedumkandam</option>
                    <option value="erattayar">Erattayar</option>
                    <option value="vettikuzhakavala">Vettikuzhakavala</option>
                    <option value="thookkupalam">Thookkupalam</option>
                </select>
            </div>
            <div class="form-group">
                <select id="service" name="service" required onchange="handleServiceChange()">
                    <option value="" disabled selected>Select Service</option>
                    <option value="ba">Breakdown Assistance</option>
                    <option value="ft">Flat Tyres</option>
                    <option value="del">Fuel Delivery</option>
                    <option value="tr">Tow Trucking</option>
                </select>
            </div>
            <div class="form-group hidden" id="vehicleTypeGroup">
                <select id="vehicleType" name="vehicleType" required onchange="handleVehicleChange()">
                    <option value="" disabled selected>Select Vehicle Type</option>
                    <option value="two">Two-wheeler</option>
                    <option value="three">Three-wheeler</option>
                    <option value="four">Four-wheeler</option>
                </select>
            </div>
            <div class="form-group hidden" id="fuelTypeGroup">
                <select id="fuelType" name="fuelType" required>
                    <option value="" disabled selected>Select Fuel Type</option>
                    <option value="petrol">Petrol</option>
                    <option value="diesel">Diesel</option>
                    <option value="power_petrol">Power Petrol</option>
                </select>
            </div>
            <div class="form-group hidden" id="numberPlateGroup">
                <select id="numberPlate" name="numberPlate" required>
                    <option value="" disabled selected>Enter vehicle number plate</option>
                </select>
            </div>
            <div class="form-group hidden" id="tyreSizeGroup">
                <select id="tyreSize" name="tyreSize" required>
                    <option value="" disabled selected>Select Tyre Size</option>
                </select>
            </div>
            <div class="form-group hidden" id="tyreTypeGroup">
                <select id="tyreType" name="tyreType" required>
                    <option value="" disabled selected>Select Tyre Type</option>
                </select>
            </div>
            <div class="form-group hidden" id="spareTyreGroup">
                <select id="spareTyre" name="spareTyre" required>
                    <option value="" disabled selected>Select Option for spare tyre</option>
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            <div class="form-group">
                <select id="shopType" name="shopType" required>
                    <option value="" disabled selected>Select Shop Type</option>
                    <option value="authorized">Authorized</option>
                    <option value="unauthorized">Unauthorized</option>
                </select>
            </div>
            <div class="form-group">
                <input type="text" id="des" name="des" placeholder="Description">
            </div>
            <div class="form-group">
                <input type="text" id="latitude" name="latitude" placeholder="Latitude" readonly>
                <input type="text" id="longitude" name="longitude" placeholder="Longitude" readonly>
            </div>
            <button type="button" class="get-location-btn" onclick="getLocation()">Get Live Location</button>
            <button type="submit" name="submit">Submit</button>
        </form>

        <script>
            const shops = [{
                    type: 'authorized',
                    name: 'Authorized Shop 1',
                    services: ['ba', 'ft'],
                    vehicles: ['two', 'four'],
                    locality: 'kattappana'
                },
                {
                    type: 'authorized',
                    name: 'Authorized Shop 2',
                    services: ['del'],
                    vehicles: ['three'],
                    locality: 'nedumkandam'
                },
                {
                    type: 'unauthorized',
                    name: 'Unauthorized Shop 1',
                    services: ['ba', 'tr'],
                    vehicles: ['two', 'three'],
                    locality: 'erattayar'
                },
                {
                    type: 'unauthorized',
                    name: 'Unauthorized Shop 2',
                    services: ['ba', 'tr'],
                    vehicles: ['two', 'three'],
                    locality: 'vettikuzhakavala'
                },
                {
                    type: 'unauthorized',
                    name: 'Unauthorized Shop 3',
                    services: ['ba', 'tr'],
                    vehicles: ['two', 'three'],
                    locality: 'thookkupalam'
                },
            ];

            function getLocation() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(showPosition, showError);
                } else {
                    alert("Geolocation is not supported by this browser.");
                }
            }

            function showPosition(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
            }

            function showError(error) {
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        alert("You must allow the request for geolocation to fill out the form");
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

            function handleServiceChange() {
                const service = document.getElementById('service').value;
                const vehicleTypeGroup = document.getElementById('vehicleTypeGroup');
                const fuelTypeGroup = document.getElementById('fuelTypeGroup');
                const tyreTypeGroup = document.getElementById('tyreTypeGroup');
                const spareTyreGroup = document.getElementById('spareTyreGroup');
                const tyreSizeGroup = document.getElementById('tyreSizeGroup');
                const numberPlateGroup = document.getElementById('numberPlateGroup');

                vehicleTypeGroup.classList.add('hidden');
                fuelTypeGroup.classList.add('hidden');
                tyreTypeGroup.classList.add('hidden');
                spareTyreGroup.classList.add('hidden');
                tyreSizeGroup.classList.add('hidden');
                numberPlateGroup.classList.add('hidden');

                if (service === 'ft' || service === 'ba' || service === 'tr') {
                    vehicleTypeGroup.classList.remove('hidden');
                }
                if (service === 'ft') {
                    tyreTypeGroup.classList.remove('hidden');
                    spareTyreGroup.classList.remove('hidden');
                    tyreSizeGroup.classList.remove('hidden');
                }
                if (service === 'del') {
                    fuelTypeGroup.classList.remove('hidden');
                }
                if (service === 'tr') {
                    numberPlateGroup.classlist.remove('hidden');
                }
                populateShops();
            }

            function handleVehicleChange() {
                const vehicleType = document.getElementById('vehicleType').value;
                const tyreSizeSelect = document.getElementById('tyreSize');
                const tyreTypeSelect = document.getElementById('tyreType');

                document.getElementById('tyreSizeGroup').classList.remove('hidden');
                document.getElementById('tyreTypeGroup').classList.remove('hidden');

                tyreSizeSelect.innerHTML = '<option value="" disabled selected>Select Tyre Size</option>';
                tyreTypeSelect.innerHTML = '<option value="" disabled selected>Select Tyre Type</option>';

                let tyreSizes = [];
                let tyreTypes = [];

                if (vehicleType === 'two') {
                    tyreSizes = ['100/90-10', '90/100-10', '120/70-12'];
                    tyreTypes = ['Tube', 'Tubeless'];
                } else if (vehicleType === 'three') {
                    tyreSizes = ['4.00-8', '5.00-8', '6.00-9'];
                    tyreTypes = ['Tube', 'Tubeless'];
                } else if (vehicleType === 'four') {
                    tyreSizes = ['155/65 R13', '185/65 R15', '205/55 R16'];
                    tyreTypes = ['Radial', 'Bias-Ply'];
                }

                tyreSizes.forEach(size => {
                    const option = document.createElement('option');
                    option.value = size;
                    option.textContent = size;
                    tyreSizeSelect.appendChild(option);
                });

                tyreTypes.forEach(type => {
                    const option = document.createElement('option');
                    option.value = type;
                    option.textContent = type;
                    tyreTypeSelect.appendChild(option);
                });
            }

            function populateShops() {
                const service = document.getElementById('service').value;
                const vehicleType = document.getElementById('vehicleType').value;
                const locality = document.getElementById('locality').value;
                const shopType = document.getElementById('shopType').value;
                const shopTypeSelect = document.getElementById('shopType');

                const filteredShops = shops.filter(shop => {
                    return shop.services.includes(service) &&
                        (vehicleType === '' || shop.vehicles.includes(vehicleType)) &&
                        shop.locality.toLowerCase() === locality.toLowerCase() &&
                        shop.type === shopType;
                });

                shopTypeSelect.innerHTML = '<option value="" disabled selected>Select a shop</option>';

                filteredShops.forEach(shop => {
                    const option = document.createElement('option');
                    option.value = shop.name;
                    option.textContent = `${shop.type.charAt(0).toUpperCase() + shop.type.slice(1)} - ${shop.name}`;
                    shopTypeSelect.appendChild(option);
                });
            }

            document.getElementById('requestForm').addEventListener('submit', function(event) {
                let valid = true;

                const name = document.getElementById('name');
                const nameError = document.getElementById('nameError');
                if (!name.checkValidity()) {
                    nameError.classList.remove('hidden');
                    valid = false;
                } else {
                    nameError.classList.add('hidden');
                }

                const mob = document.getElementById('mob');
                const mobError = document.getElementById('mobError');
                if (!mob.checkValidity()) {
                    mobError.classList.remove('hidden');
                    valid = false;
                } else {
                    mobError.classList.add('hidden');
                }

                const email = document.getElementById('email');
                const emailError = document.getElementById('emailError');
                if (!email.checkValidity()) {
                    emailError.classList.remove('hidden');
                    valid = false;
                } else {
                    emailError.classList.add('hidden');
                }

                if (!valid) {
                    event.preventDefault();
                }
            });

            document.addEventListener('DOMContentLoaded', () => {
                populateShops();
            });
        </script>
    </div>
    <?php
    $conn = new mysqli("localhost","root","","vrrh");

    $sql = " INSERT INTO REQUEST VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?)"
    ?>
</body>

</html>