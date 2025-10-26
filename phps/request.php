<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("location: ../index.php");
    exit();
}
if (!isset($_SESSION['user_logged_in'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Form</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            padding: 0;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background-color: #ffffff;
            color: #333;
            text-align: center;
            padding: 20px;
            font-size: 28px;
            font-weight: bold;
            text-transform: uppercase;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .container_box {
            width: 700px;
            margin: 50px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease;
        }

        .container_box:hover {
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        h1 {
            color: #007bff;
            text-align: center;
            font-size: 26px;
            margin-bottom: 30px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .form-group {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-control {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .form-control input,
        .form-control select {
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #fff;
            color: #333;
            transition: all 0.3s ease;
            width: 80%;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .form-control input:focus,
        .form-control select:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
            background-color: #fafafa;
        }

        .form-control input::placeholder {
            color: #999;
            font-size: 14px;
        }

        button {
            width: 50%;
            padding: 14px;
            font-size: 16px;
            cursor: pointer;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #0056b3;
            transform: translateY(-3px);
        }

        button:active {
            transform: translateY(1px);
        }

        button:focus {
            outline: none;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.3);
        }

        .hidden {
            display: none;
        }

        .visible {
            display: block;
        }

        #searchResults {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }

        .shop-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            width: 250px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .shop-card h3 {
            margin-top: 0;
        }

        .shop-card button {
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .shop-card button:hover {
            background-color: #0056b3;
        }

        .hidden-field input {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #fff;
            color: #333;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        .hidden-field input:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
            background-color: #fafafa;
        }
    </style>
</head>

<body>
    <header>
        Request Form
    </header>

    <div class="container_box">
        <form id="requestForm" action="../phps/request_conn.php" method="POST" enctype="multipart/form-data" onsubmit="validateForm(event)">
            <div class="form-group">
                <div class="form-control">
                    <input type="text" id="name" name="name" placeholder="Name" required pattern="[A-Za-z\s]{2,50}">
                </div>
                <div class="form-control">
                    <input type="text" id="mob" name="mob" placeholder="Mobile No" required pattern="\d{10}">
                </div>
            </div>

            <div class="form-group">
                <div class="form-control">
                    <input type="email" id="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-control">
                    <select id="locality" name="locality" required>
                        <option value="" disabled selected>Select Locality</option>
                        <option value="nedumkandam">Nedumkandam</option>
                        <option value="kallar">Kallar</option>
                        <option value="kattappana">Kattappana</option>
                        <option value="erattayar">Erattayar</option>
                        <option value="Thookkupalam">Thookkupalam</option>
                        <option value="vettikuzhakavala">Vettikuzhakavala</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="form-control">
                    <select id="service" name="service" required onchange="handleServiceChange()">
                        <option value="" disabled selected>Select Service</option>
                        <option value="Breakdown Assistance">Breakdown Assistance</option>
                        <option value="Flat Tyres">Flat Tyres</option>
                        <option value="Fuel Delivery">Fuel Delivery</option>
                        <option value="Tow Trucking">Tow Trucking</option>
                    </select>
                </div>
                <div class="form-control">
                    <select id="shopType" name="shopType" required>
                        <option value="" disabled selected>Select Shop Type</option>
                        <option value="authorized">Authorized</option>
                        <option value="unauthorized">Unauthorized</option>
                    </select>
                </div>
            </div>

            <!-- Additional Fields -->
            <div class="form-group hidden" id="vehicleTypeGroup">
                <select id="vehicleType" name="vehicleType" required tabindex="0">
                    <option value="">Select Vehicle Type</option>
                    <option value="two_wheeler">Two Wheeler</option>
                    <option value="three_wheeler">Three Wheeler</option>
                    <option value="four_wheeler">Four Wheeler</option>
                </select>
            </div>

            <div class="form-group hidden" id="spareTyreGroup">
                <select id="spareTyre" name="spareTyre" required tabindex="0">
                    <option value="" disabled selected>Select Option for Spare Tyre</option>
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>

            <div class="form-group hidden" id="tyreImageGroup">
                <input type="file" id="tyreImage" name="tyreImage" accept="image/*">
            </div>

            <div class="form-group hidden" id="numberPlateGroup">
                <input type="text" id="numberPlate" name="numberPlate" placeholder="Enter vehicle number plate" required tabindex="0">
                <input type="text" id="vehicleRegNumber" name="vehicleRegNumber" placeholder="Enter vehicle registration number" required tabindex="0">
                <select name="postAccident" id="postAccident">
                    <option value="" disabled selected>Select situation for tow trucking</option>
                    <option value="postAccident">Post Accident</option>
                    <option value="breakdown">Break down</option>
                </select>
            </div>

            <div class="form-group hidden" id="fuelTypeGroup">
                <select id="fuelType" name="fuelType" required tabindex="0">
                    <option value="" disabled selected>Select Fuel Type</option>
                    <option value="petrol">Petrol</option>
                    <option value="diesel">Diesel</option>
                    <option value="engine_oil">Engine Oil</option>
                </select>
            </div>
            <div class="form-group hidden" id="engineOilGroup">
                <div class="form-control">
                    <select id="OilType" name="OilType" required tabindex="0">
                        <option value="" disabled selected>Select Oil Type</option>
                        <option value="synthetic">Synthetic</option>
                        <option value="conventional">Conventional</option>
                        <option value="semi-synthetic">Semi-Synthetic</option>
                        <option value="diesel">Diesel Engine Oil</option>
                        <option value="motorcycle">Motorcycle Engine Oil</option>
                        <option value="transmission">Transmission Fluid</option>
                    </select>
                </div>
                <div class="form-control">
                    <label for="stroke">Select Stroke Type</label>
                    <select id="stroke" name="stroke" required tabindex="0">
                        <option value="" disabled selected>Select Stroke Type</option>
                        <option value="2_stroke">2 Stroke</option>
                        <option value="4_stroke">4 Stroke</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <button type="button" id="searchShops" onclick="searchShops()">Search Shops</button>
            </div>

            <div id="searchResults"></div>

            <input type="hidden" id="selectedShopId" name="selectedShopId">
            <div class="form-group">
                <div class="form-control">
                    <input type="des" id="des" name="des" placeholder="Enter a Description" required>
                </div>
                <button type="submit">Submit Request</button>
            </div>
            <input type="hidden" id="shopId" />
            <input type="hidden" id="shopPhoneNumber" />

            <!-- Send to WhatsApp Button -->
            <div class="form-group">
                <button type="button" onclick="sendToWhatsApp()">Send to WhatsApp</button>
            </div>
        </form>

        <script>
            let isWhatsAppSent = false;

            function sendToWhatsApp() {
                // Logic for sending to WhatsApp can be added here
                // For now, we just update the flag
                isWhatsAppSent = true;
                alert("Sent to WhatsApp!");
            }

            function validateForm(event) {
                // Check if the WhatsApp button was clicked
                if (!isWhatsAppSent) {
                    event.preventDefault(); // Prevent form submission
                    alert("You must send to WhatsApp before submitting!");
                }
            }
        </script>


    </div>

    <script>
        function handleServiceChange() {
            const service = document.getElementById("service").value;

            // Hide all optional groups by default
            const vehicleTypeGroup = document.getElementById("vehicleTypeGroup");
            const spareTyreGroup = document.getElementById("spareTyreGroup");
            const numberPlateGroup = document.getElementById("numberPlateGroup");
            const fuelTypeGroup = document.getElementById("fuelTypeGroup");
            const engineOilGroup = document.getElementById("engineOilGroup");

            // Hide all groups and remove required attributes
            hideAndDisableField(vehicleTypeGroup, "vehicleType");
            hideAndDisableField(spareTyreGroup, "spareTyre");
            hideAndDisableField(numberPlateGroup, "numberPlate");
            hideAndDisableField(numberPlateGroup, "vehicleRegNumber");
            hideAndDisableField(fuelTypeGroup, "fuelType");
            hideAndDisableField(engineOilGroup, "OilType");
            hideAndDisableField(engineOilGroup, "stroke");

            // Show relevant fields based on the selected service
            if (service === "Flat Tyres") {
                showAndEnableField(vehicleTypeGroup, "vehicleType");
                showAndEnableField(spareTyreGroup, "spareTyre");
            } else if (service === "Fuel Delivery") {
                showAndEnableField(fuelTypeGroup, "fuelType");
            } else if (service === "Tow Trucking") {
                showAndEnableField(numberPlateGroup, "numberPlate");
                showAndEnableField(numberPlateGroup, "vehicleRegNumber");
            }else{
                showAndEnableField(vehicleTypeGroup, "vehicleType");
            }

           
            const fuelType = document.getElementById("fuelType").value;
            if (service === "Fuel Delivery" && fuelType === "engine_oil") {
                showAndEnableField(engineOilGroup, "OilType");
                showAndEnableField(engineOilGroup, "stroke");
            }
        }

        // Helper function to hide a field and disable required attributes
        function hideAndDisableField(groupElement, fieldName) {
            groupElement.classList.add("hidden");
            document.getElementById(fieldName).removeAttribute("required");
        }

        // Helper function to show a field and enable required attributes
        function showAndEnableField(groupElement, fieldName) {
            groupElement.classList.remove("hidden");
            document.getElementById(fieldName).setAttribute("required", "required");
        }

        function checkSpareTyre() {
            const spareTyre = document.getElementById("spareTyre").value;
            const tyreImageGroup = document.getElementById("tyreImageGroup");

            if (spareTyre === "yes") {
                tyreImageGroup.classList.remove("hidden");
            } else {
                tyreImageGroup.classList.add("hidden");
            }
        }

        document.getElementById("spareTyre").addEventListener("change", checkSpareTyre);
        document.getElementById("service").addEventListener("change", handleServiceChange);
        document.getElementById("fuelType").addEventListener("change", function() {
            const fuelType = this.value;
            const engineOilGroup = document.getElementById("engineOilGroup");

            if (fuelType === "engine_oil") {
                engineOilGroup.classList.remove("hidden");
            } else {
                engineOilGroup.classList.add("hidden");
            }
        });


        // Function to search shops
        function searchShops() {
            const shopType = document.getElementById("shopType").value;
            const locality = document.getElementById("locality").value;
            const serviceType = document.getElementById("service").value;
            const vehicleType = document.getElementById("vehicleType") ? document.getElementById("vehicleType").value : null;

            if (!shopType || !locality || !serviceType) {
                alert("Please fill in all required fields.");
                return;
            }
            let params = `shop_type=${encodeURIComponent(shopType)}&service_type=${encodeURIComponent(serviceType)}&locality=${encodeURIComponent(locality)}`;
            if (vehicleType) {
                params += `&vehicle_type=${encodeURIComponent(vehicleType)}`;
            }
            const xhr = new XMLHttpRequest();

            // Initialize a request
            xhr.open('POST', '../phps/search_shops.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            // Handle the response
            xhr.onload = function() {
                console.log('XHR response status:', this.status);
                console.log('XHR response:', this.responseText);

                if (this.status === 200) {
                    const searchResults = document.getElementById("searchResults");
                    searchResults.innerHTML = this.responseText;


                    if (searchResults.innerHTML.trim() === '') {
                        searchResults.innerHTML = '<p>No shops found for the selected criteria.</p>'; // Handle no results
                    }
                } else {
                    console.error('Error fetching shops:', this.status, this.statusText);
                    alert('Failed to retrieve shops. Please try again later.');
                }
            };

            // Handle network errors
            xhr.onerror = function() {
                console.error('Network error occurred during the AJAX request.');
                alert('Network error occurred. Please check your connection and try again.');
            };

            // Send the request with the parameters
            xhr.send(params);
        }

        // Attach the event listener after DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            const searchButton = document.getElementById('searchShops');
            if (searchButton) {
                searchButton.addEventListener('click', searchShops); // Attach the searchShops function to the button
            } else {
                console.error('Search button not found in the document.');
            }
        });




        function selectShop(shopId, shopName) {
            document.getElementById("selectedShopId").value = shopId;
            alert(`Selected Shop: ${shopName}`);
        }



        function selectShop(shopId, shopName) {
            document.getElementById("selectedShopId").value = shopId;
            alert("Selected Shop: " + shopName);
        }

        function selectShop(shopId, shopName, shopPhoneNumber) {
            document.getElementById("shopId").value = shopId;
            document.getElementById("shopPhoneNumber").value = shopPhoneNumber; // Store the shop's phone number
            alert(`Selected Shop: ${shopName}`);
        }

        function sendToWhatsApp() {
            // Get user details and selected shop ID
            const userName = document.getElementById('name').value;
            const userMobile = document.getElementById('mob').value;
            const shopId = document.getElementById('shopId').value;
            const shopPhoneNumber = document.getElementById('shopPhoneNumber').value;

            // Check if a shop is selected
            if (!shopId) {
                alert("Please select a shop before sending your location.");
                return;
            }

            // Check if shop phone number is valid
            if (!shopPhoneNumber || !/^\+\d{1,15}$/.test(shopPhoneNumber)) {
                alert("The shop's phone number is missing or invalid. Please ensure it has a valid country code.");
                return;
            }

            // Construct the message to be sent via WhatsApp
            const message = `Hi, I am ${userName}, and my contact number is ${userMobile}. 
    I would like to share my location with the selected shop. Shop ID: ${shopId}.`;

            // Create the WhatsApp URL with the pre-filled message
            const whatsappUrl = `https://api.whatsapp.com/send?phone=${shopPhoneNumber}&text=${encodeURIComponent(message)}`;

            // Redirect to WhatsApp
            window.open(whatsappUrl, '_blank');
        }

        // Ensure that the function is attached after the DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            const sendButton = document.querySelector('button[onclick="sendToWhatsApp()"]');
            if (sendButton) {
                sendButton.addEventListener('click', sendToWhatsApp);
            } else {
                console.error('Send button not found in the document.');
            }
        });
    </script>
</body>

</html>