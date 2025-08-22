<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saral Yatri - Journey & Comfort</title>
    <style>
        /* Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(rgba(182, 16, 166, 0.3), rgba(41, 27, 62, 0.3)),
                url('images/signup-bg.png');
            color: white;
            line-height: 1.6;
        }
        
        .hidden {
            display: none;
        }
        
        .page {
            padding: 20px;
            max-width: 500px;
            margin: 0 auto;
            min-height: 100vh;
        }

        /* Header Styles */
        header {
            background: #10043c;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        /* Form Elements */
        input,
        select,
        button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            color: #333;
        }

        button {
            background: #10043c;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #1a0569;
        }

        button.secondary {
            background: #6c757d;
        }

        button.secondary:hover {
            background: #5a6268;
        }

        /* Menu Styles */
        #menu {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100%;
            background: white;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            transition: left 0.3s;
            z-index: 1000;
            padding-top: 60px;
            overflow-y: auto;
        }

        #menu.active {
            left: 0;
        }

        #menu ul {
            list-style: none;
        }

        #menu li {
            padding: 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            color: #333;
        }

        #menu li:hover {
            background: #f5f5f5;
        }

        /* Map Container */
        #map {
            height: 300px;
            margin: 20px 0;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #ddd;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #666;
        }

        /* Popup Styles */
        .popup {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #0d0b1c;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            z-index: 1001;
            animation: slideUp 0.5s ease-out;
            max-width: 90%;
        }

        .popup.error {
            background: #dc3545;
        }

        .popup.success {
            background: rgb(35, 6, 69);
        }
        
        #passenger-content {
            color: white;
            background-color: rgba(0, 0, 0, 0.4);
            padding: 20px;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            margin-top: 10px;
        }

        /* Animation */
        @keyframes slideUp {
            from {
                bottom: -100px;
                opacity: 0;
            }
            to {
                bottom: 20px;
                opacity: 1;
            }
        }

        /* Card Styles */
        .driver-card, .ride-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            color: #333;
        }

        /* Ride Status */
        .ride-status {
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            text-align: center;
            font-weight: bold;
        }

        .status-requested {
            background-color: #ffc107;
            color: #333;
        }

        .status-accepted {
            background-color: #17a2b8;
            color: white;
        }

        .status-ongoing {
            background-color: #007bff;
            color: white;
        }

        .status-completed {
            background-color: #28a745;
            color: white;
        }

        .status-cancelled {
            background-color: #dc3545;
            color: white;
        }

        /* Driver Details */
        .driver-info {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .driver-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #ddd;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #333;
        }

        /* Loading Spinner */
        .spinner {
            border: 4px solid rgba(0, 0, 0, 0.1);
            border-radius: 50%;
            border-top: 4px solid #10043c;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Pickup Options */
        .pickup-options {
            display: flex;
            gap: 10px;
            margin: 10px 0;
        }

        .pickup-options button {
            flex: 1;
        }

        /* Fare Details */
        .fare-details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            color: #000;
        }

        .fare-details h4 {
            margin-bottom: 10px;
            color: #10043c;
        }

        .fare-details p {
            margin: 5px 0;
        }

        .fare-details p:last-child {
            font-weight: bold;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 10px;
        }

        /* Payment Options */
        .payment-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 15px 0;
        }

        .payment-options button {
            flex: 1 0 45%;
            min-width: 120px;
        }

        /* Profile Styles */
        .profile-form {
            color: white;
        }

        .profile-form p {
            margin: 15px 0;
        }

        .profile-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /* Help Content */
        .help-content {
            color: white;
        }

        .help-content h3, 
        .help-content h4 {
            color: white;
            margin: 15px 0 10px 0;
        }

        .faq-item {
            margin-bottom: 15px;
            cursor: pointer;
        }

        .faq-item p {
            color: white;
            margin-top: 5px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            body {
                font-size: 14px;
            }
            header h2 {
                font-size: 18px;
            }
            button {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <!-- Passenger Main App -->
    <section id="passenger-app" class="page">
        <header>
            <h2>Saral Yatri</h2>
            <button id="menu-button" onclick="toggleMenu()">☰</button>
        </header>
        
        <nav id="menu">
            <ul>
                <li onclick="openPassengerProfile()">Profile</li>
                <li onclick="openRideHistory()">My Rides</li>
                <li onclick="openPayments()">Payments</li>
                <li onclick="openSafety()">Safety</li>
                <li onclick="openHelp()">Help</li>
                <li onclick="openReferEarn()">Refer & Earn</li>
                <li onclick="openRewards()">My Rewards</li>
                <li onclick="openNotifications()">Notifications</li>
                <li onclick="openClaims()">Claims</li>
                <li onclick="openSettings()">Settings</li>
                <li onclick="logout()">Logout</li>
            </ul>
        </nav>

        <div id="passenger-content">
            <h3>Book a Ride</h3>
            <input type="text" id="pickup" placeholder="Pickup Location" value="Current Location">
            <input type="text" id="drop" placeholder="Drop Location">

            <div class="pickup-options">
                <button onclick="setPickupNow()">Pick Me Up Now</button>
                <button class="secondary" onclick="setPickupLater()">Pick Me Up Later</button>
            </div>

            <div id="pickup-time-container" class="hidden">
                <label for="pickup-time">Select Pickup Time:</label>
                <input type="datetime-local" id="pickup-time">
            </div>

            <select id="vehicle-preference">
                <option value="any">Any Vehicle</option>
                <option value="bike">Bike</option>
                <option value="auto">Auto</option>
                <option value="car">Car</option>
                <option value="premium">Premium Car</option>
            </select>
            
            <div id="fare-estimate-container" class="hidden">
                <div class="fare-details">
                    <h4>Fare Estimate</h4>
                    <p id="fare-base">Base Fare: ₹--</p>
                    <p id="fare-distance">Distance: -- km</p>
                    <p id="fare-total">Total Fare: ₹--</p>
                </div>
                <button onclick="showPaymentOptions()">Proceed to Payment</button>
            </div>

            <div id="payment-container" class="hidden">
                <h4>Select Payment Method</h4>
                <div class="payment-options">
                    <button onclick="window.open('https://pay.google.com')">Google Pay</button>
                    <button onclick="window.open('https://www.phonepe.com')">PhonePe</button>
                    <button onclick="window.open('https://paytm.com')">Paytm</button>
                    <button onclick="makePayment('card')">Credit/Debit Card</button>
                    <button onclick="makePayment('netbanking')">Net Banking</button>
                    <button onclick="makePayment('upi')">UPI</button>
                </div>
                <button class="secondary" onclick="cancelPayment()">Cancel</button>
            </div>

            <div id="available-drivers" class="hidden">
                <h4>Available Drivers</h4>
                <div id="drivers-list"></div>
            </div>

            <div id="ride-in-progress" class="hidden">
                <div id="ride-status" class="ride-status status-requested">Looking for drivers...</div>
                <div id="driver-details" class="driver-card hidden">
                    <div class="driver-info">
                        <div class="driver-avatar" id="driver-avatar">D</div>
                        <div>
                            <h4 id="driver-name">Driver Name</h4>
                            <p id="driver-vehicle">Vehicle: Car (MH01 AB 1234)</p>
                            <p id="driver-rating">Rating: 4.8 ★</p>
                        </div>
                    </div>
                    <div class="fare-details">
                        <h4>Fare Details</h4>
                        <p id="fare-breakdown">Base Fare: ₹50</p>
                        <p id="distance-fare">Distance (5 km): ₹50</p>
                        <p id="total-fare">Total Fare: ₹100</p>
                    </div>
                    <div id="map">Map will appear here</div>
                    <button id="book-ride-btn" class="hidden" onclick="bookSelectedDriver()">Book Ride</button>
                    <button onclick="cancelRide()">Cancel Ride</button>
                    <button class="secondary" onclick="contactDriver()">Contact Driver</button>
                </div>
                <div id="ride-completed" class="hidden">
                    <h4>Ride Completed</h4>
                    <p>Thank you for riding with Saral Yatri!</p>
                    <button onclick="rateDriver()">Rate Your Driver</button>
                    <button class="secondary" onclick="bookAnotherRide()">Book Another Ride</button>
                </div>
            </div>
        </div>

        <div id="popup" class="popup hidden"></div>
    </section>

    <!-- Passenger Profile Page -->
    <section id="passenger-profile" class="page hidden">
        <header>
            <button onclick="showPage('passenger-app')">← Back</button>
            <h2>My Profile</h2>
            <div></div>
        </header>
        <div class="profile-form">
            <h3>Profile</h3>
            <p>
                <label>Name:</label>
                <input type="text" id="profile-name-input" value="${currentUser.name}">
            </p>
            <p>
                <label>Phone:</label>
                <input type="text" id="profile-phone-input" value="${currentUser.phone}">
            </p>
            <p>
                <label>Email:</label>
                <input type="email" id="profile-email-input" value="${currentUser.email}">
            </p>
            <p>
                <label>Gender:</label>
                <select id="profile-gender">
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </p>
            <p>
                <label>Date of Birth:</label>
                <input type="date" id="profile-dob" value="1990-01-01">
            </p>
            <p>
                <label>Emergency Contact:</label>
                <input type="text" id="profile-emergency" value="9988776655">
            </p>
            <button onclick="saveProfile()">Save Changes</button>
            <button class="secondary" onclick="showPage('passenger-app')">Back to Home</button>
        </div>
    </section>

    <!-- Ride History Page -->
    <section id="ride-history" class="page hidden">
        <header>
            <button onclick="showPage('passenger-app')">← Back</button>
            <h2>My Ride History</h2>
            <div></div>
        </header>
        
        <div id="rides-list">
            <!-- Rides will be added dynamically -->
        </div>
        <button class="secondary" onclick="showPage('passenger-app')" style="margin-top: 20px;">Back to Home</button>
    </section>

    <!-- Help Page -->
    <section id="help-page" class="page hidden">
        <header>
            <button onclick="showPage('passenger-app')">← Back</button>
            <h2>Help Center</h2>
            <div></div>
        </header>
        
        <div class="help-content">
            <h3>Frequently Asked Questions</h3>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <h4>How do I book a ride?</h4>
                <p class="hidden">Enter your pickup and drop locations, select vehicle type, and tap 'Find Drivers'.</p>
            </div>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <h4>How is fare calculated?</h4>
                <p class="hidden">Fare includes base fare + distance charges + any surge pricing during peak hours.</p>
            </div>
            <div class="faq-item" onclick="toggleFAQ(this)">
                <h4>How do I pay for my ride?</h4>
                <p class="hidden">You can pay via cash or digital payment methods after ride completion.</p>
            </div>
            
            <h3 style="margin-top: 20px;">Contact Support</h3>
            <button onclick="callSupport()">Emergency Support (24/7)</button>
            <button class="secondary" onclick="window.location.href='mailto:support@saralyatri.com'">Email Support</button>
        </div>
    </section>

    <script>
        // Global variables
        let currentUser = {
            name: "John Doe",
            phone: "9876543210",
            email: "john.doe@example.com",
            rides: [
                {
                    id: 1,
                    pickup: "Home",
                    drop: "Office",
                    date: "2023-05-15T09:30:00",
                    fare: 150,
                    status: "completed",
                    driver: {
                        name: "Raj Driver",
                        vehicle: "Car (MH01 AB 1234)",
                        rating: 4.8
                    }
                },
                {
                    id: 2,
                    pickup: "Mall",
                    drop: "Airport",
                    date: "2023-05-20T14:15:00",
                    fare: 250,
                    status: "completed",
                    driver: {
                        name: "Singh Driver",
                        vehicle: "Auto (MH01 CD 5678)",
                        rating: 4.5
                    }
                }
            ],
            rating: 4.5
        };

        let availableDrivers = [
            {
                id: 1,
                name: "Raj Driver",
                phone: "9876543211",
                vehicle: "Car",
                vehicleNumber: "MH01 AB 1234",
                rating: 4.8,
                available: true,
                location: "Nearby"
            },
            {
                id: 2,
                name: "Mohan Auto",
                phone: "9876543212",
                vehicle: "Auto",
                vehicleNumber: "MH01 CD 5678",
                rating: 4.5,
                available: true,
                location: "1 km away"
            },
            {
                id: 3,
                name: "Suresh Bike",
                phone: "9876543213",
                vehicle: "Bike",
                vehicleNumber: "MH01 EF 9012",
                rating: 4.7,
                available: true,
                location: "500 m away"
            }
        ];

        let currentRide = null;
        let pickupTime = "now";
        let rideStatus = "requested";
        let selectedDriver = null;
        let fareDetails = null;
        let paymentCompleted = false;
        let paymentMethod = null;

        // DOM Elements
        const popupElement = document.getElementById("popup");

        // Initialize app
        window.onload = function() {
            updateProfileInfo();
        };

        // Page Navigation
        function showPage(pageId) {
            document.querySelectorAll(".page").forEach(page => {
                page.classList.add("hidden");
            });
            document.getElementById(pageId).classList.remove("hidden");
            
            if (pageId === "passenger-profile") {
                updateProfileInfo();
            } else if (pageId === "ride-history") {
                updateRideHistory();
            }
            
            document.getElementById("menu").classList.remove("active");
        }

        function showPopup(message, type = "success") {
            popupElement.textContent = message;
            popupElement.className = "popup";
            popupElement.classList.add(type);
            popupElement.classList.remove("hidden");

            setTimeout(() => {
                popupElement.classList.add("hidden");
            }, 3000);
        }

        // Menu Toggle
        function toggleMenu() {
            document.getElementById("menu").classList.toggle("active");
        }

        // Pickup Time Functions
        function setPickupNow() {
            pickupTime = "now";
            document.getElementById("pickup-time-container").classList.add("hidden");
            showPopup("Ride will be booked for now");
            calculateFareEstimate();
        }

        function setPickupLater() {
            pickupTime = "later";
            document.getElementById("pickup-time-container").classList.remove("hidden");
            showPopup("Please select pickup time");
            calculateFareEstimate();
        }

        // Calculate fare estimate
        function calculateFareEstimate() {
            const pickup = document.getElementById("pickup").value;
            const drop = document.getElementById("drop").value;
            const vehicleType = document.getElementById("vehicle-preference").value;
            
            if (!pickup || !drop) {
                document.getElementById("fare-estimate-container").classList.add("hidden");
                return;
            }
            
            fareDetails = calculateFare(vehicleType);
            
            document.getElementById("fare-base").textContent = `Base Fare: ₹${fareDetails.baseFare}`;
            document.getElementById("fare-distance").textContent = `Distance: ${fareDetails.distance} km`;
            document.getElementById("fare-total").textContent = `Total Fare: ₹${fareDetails.totalFare}`;
            
            document.getElementById("fare-estimate-container").classList.remove("hidden");
        }

        // Show payment options
        function showPaymentOptions() {
            document.getElementById("fare-estimate-container").classList.add("hidden");
            document.getElementById("payment-container").classList.remove("hidden");
        }

        // Cancel payment
        function cancelPayment() {
            document.getElementById("payment-container").classList.add("hidden");
            document.getElementById("fare-estimate-container").classList.remove("hidden");
        }

        // Make payment
        function makePayment(method) {
            paymentMethod = method;
            showPopup(`Processing ${method} payment...`);
            
            setTimeout(() => {
                paymentCompleted = true;
                document.getElementById("payment-container").classList.add("hidden");
                findDrivers();
            }, 1500);
        }

        // Ride Functions
        function findDrivers() {
            const pickup = document.getElementById("pickup").value;
            const drop = document.getElementById("drop").value;
            const vehicleType = document.getElementById("vehicle-preference").value;
            
            if (!pickup || !drop) {
                showPopup("Please enter pickup and drop locations", "error");
                return;
            }
            
            if (!paymentCompleted) {
                showPopup("Please complete payment first", "error");
                return;
            }
            
            if (pickupTime === "later") {
                const timeInput = document.getElementById("pickup-time").value;
                if (!timeInput) {
                    showPopup("Please select pickup time", "error");
                    return;
                }
            }
            
            document.getElementById("available-drivers").classList.remove("hidden");
            document.getElementById("drivers-list").innerHTML = '<div class="spinner"></div>';
            
            setTimeout(() => {
                let filteredDrivers = availableDrivers;
                if (vehicleType !== "any") {
                    filteredDrivers = availableDrivers.filter(driver => 
                        driver.vehicle.toLowerCase() === vehicleType.toLowerCase()
                    );
                }
                
                displayAvailableDrivers(filteredDrivers);
                
                document.getElementById("ride-in-progress").classList.remove("hidden");
                document.getElementById("ride-status").textContent = "Looking for drivers...";
                document.getElementById("ride-status").className = "ride-status status-requested";
                document.getElementById("driver-details").classList.add("hidden");
                
                setTimeout(simulateDriverAcceptance, 2000);
            }, 1500);
        }

        function displayAvailableDrivers(drivers) {
            const driversList = document.getElementById("drivers-list");
            driversList.innerHTML = "";
            
            if (drivers.length === 0) {
                driversList.innerHTML = "<p>No drivers available at the moment. Please try again later.</p>";
                return;
            }
            
            drivers.forEach(driver => {
                const driverCard = document.createElement("div");
                driverCard.className = "driver-card";
                driverCard.innerHTML = `
                    <div class="driver-info">
                        <div class="driver-avatar">${driver.name.charAt(0)}</div>
                        <div>
                            <h4>${driver.name}</h4>
                            <p>Vehicle: ${driver.vehicle} (${driver.vehicleNumber})</p>
                            <p>Rating: ${driver.rating} ★</p>
                            <p>Location: ${driver.location}</p>
                        </div>
                    </div>
                    <div class="fare-details">
                        <h4>Fare Details</h4>
                        <p>Base Fare: ₹${fareDetails.baseFare}</p>
                        <p>Distance (${fareDetails.distance} km): ₹${fareDetails.distanceFare}</p>
                        <p>Total Fare: ₹${fareDetails.totalFare}</p>
                    </div>
                    <button onclick="selectDriver(${driver.id})">Select This Driver</button>
                `;
                driversList.appendChild(driverCard);
            });
        }

        function selectDriver(driverId) {
            const driver = availableDrivers.find(d => d.id === driverId);
            if (!driver) return;
            
            selectedDriver = driver;
            document.getElementById("available-drivers").classList.add("hidden");
            document.getElementById("driver-details").classList.remove("hidden");
            document.getElementById("book-ride-btn").classList.remove("hidden");
            
            document.getElementById("driver-name").textContent = driver.name;
            document.getElementById("driver-vehicle").textContent = `Vehicle: ${driver.vehicle} (${driver.vehicleNumber})`;
            document.getElementById("driver-rating").textContent = `Rating: ${driver.rating} ★`;
            document.getElementById("driver-avatar").textContent = driver.name.charAt(0);
            
            document.getElementById("fare-breakdown").textContent = `Base Fare: ₹${fareDetails.baseFare}`;
            document.getElementById("distance-fare").textContent = `Distance (${fareDetails.distance} km): ₹${fareDetails.distanceFare}`;
            document.getElementById("total-fare").textContent = `Total Fare: ₹${fareDetails.totalFare}`;
        }

        function bookSelectedDriver() {
            if (!selectedDriver) return;
            
            rideStatus = "accepted";
            updateRideStatus();
            document.getElementById("book-ride-btn").classList.add("hidden");
            
            currentRide = {
                id: currentUser.rides.length + 1,
                pickup: document.getElementById("pickup").value,
                drop: document.getElementById("drop").value,
                date: new Date().toISOString(),
                fare: fareDetails.totalFare,
                status: "accepted",
                driver: {
                    name: selectedDriver.name,
                    vehicle: `${selectedDriver.vehicle} (${selectedDriver.vehicleNumber})`,
                    rating: selectedDriver.rating
                },
                pickupTime: pickupTime === "now" ? "Immediately" : document.getElementById("pickup-time").value
            };
            
            setTimeout(() => {
                rideStatus = "ongoing";
                updateRideStatus();
                currentRide.status = "ongoing";
                
                setTimeout(() => {
                    rideStatus = "completed";
                    updateRideStatus();
                    currentRide.status = "completed";
                    completeRide();
                }, 5000);
            }, 3000);
        }

        function calculateFare(vehicleType) {
            const baseFares = {
                bike: 30,
                auto: 50,
                car: 80,
                premium: 120,
                any: 60
            };
            
            const perKmRates = {
                bike: 8,
                auto: 12,
                car: 18,
                premium: 25,
                any: 15
            };
            
            const distance = Math.floor(Math.random() * 10) + 3;
            const baseFare = baseFares[vehicleType.toLowerCase()] || baseFares.any;
            const distanceFare = distance * (perKmRates[vehicleType.toLowerCase()] || perKmRates.any);
            const peakSurcharge = pickupTime === "now" && new Date().getHours() >= 17 && new Date().getHours() <= 20 ? 20 : 0;
            const totalFare = baseFare + distanceFare + peakSurcharge;
            
            return {
                baseFare,
                distance,
                distanceFare,
                peakSurcharge,
                totalFare
            };
        }

        function simulateDriverAcceptance() {
            if (rideStatus !== "requested") return;
            
            if (availableDrivers.length > 0 && !selectedDriver) {
                selectDriver(availableDrivers[0].id);
            }
        }

        function updateRideStatus() {
            const statusElement = document.getElementById("ride-status");
            
            switch (rideStatus) {
                case "requested":
                    statusElement.textContent = "Looking for drivers...";
                    statusElement.className = "ride-status status-requested";
                    break;
                case "accepted":
                    statusElement.textContent = "Driver on the way";
                    statusElement.className = "ride-status status-accepted";
                    break;
                case "ongoing":
                    statusElement.textContent = "Ride in progress";
                    statusElement.className = "ride-status status-ongoing";
                    break;
                case "completed":
                    statusElement.textContent = "Ride completed";
                    statusElement.className = "ride-status status-completed";
                    break;
                case "cancelled":
                    statusElement.textContent = "Ride cancelled";
                    statusElement.className = "ride-status status-cancelled";
                    break;
            }
        }

        function cancelRide() {
            if (confirm("Are you sure you want to cancel this ride?")) {
                rideStatus = "cancelled";
                updateRideStatus();
                
                if (currentRide) {
                    currentRide.status = "cancelled";
                    currentUser.rides.push(currentRide);
                    currentRide = null;
                }
                
                document.getElementById("driver-details").classList.add("hidden");
                showPopup("Ride cancelled successfully");
                
                setTimeout(() => {
                    document.getElementById("ride-in-progress").classList.add("hidden");
                    rideStatus = "requested";
                    paymentCompleted = false;
                    selectedDriver = null;
                }, 2000);
            }
        }

        function completeRide() {
            document.getElementById("driver-details").classList.add("hidden");
            document.getElementById("ride-completed").classList.remove("hidden");
            
            document.getElementById("ride-completed").innerHTML += `
                <div class="payment-summary">
                    <h4>Payment Summary</h4>
                    <p>Total Fare: ₹${currentRide.fare}</p>
                    <p>Payment Method: Prepaid (${paymentMethod || 'Digital Payment'})</p>
                    <p>Status: Paid</p>
                </div>
            `;
            
            if (currentRide) {
                currentUser.rides.push(currentRide);
                currentRide = null;
            }
        }

        function bookAnotherRide() {
            document.getElementById("ride-in-progress").classList.add("hidden");
            document.getElementById("ride-completed").classList.add("hidden");
            document.getElementById("available-drivers").classList.add("hidden");
            rideStatus = "requested";
            paymentCompleted = false;
            selectedDriver = null;
        }

        function rateDriver() {
            const rating = prompt("Rate your driver (1-5 stars):");
            if (rating && rating >= 1 && rating <= 5) {
                showPopup(`Thank you for rating ${rating} stars!`);
            }
            bookAnotherRide();
        }

        function contactDriver() {
            showPopup("Calling driver...");
        }

        function selectOnMap() {
            showPopup("Map selection would open here in a real app");
        }

        function updateProfileInfo() {
            document.getElementById("profile-name-input").value = currentUser.name;
            document.getElementById("profile-phone-input").value = currentUser.phone;
            document.getElementById("profile-email-input").value = currentUser.email;
        }

        function saveProfile() {
            currentUser.name = document.getElementById("profile-name-input").value;
            currentUser.phone = document.getElementById("profile-phone-input").value;
            currentUser.email = document.getElementById("profile-email-input").value;
            showPopup("Profile updated successfully");
        }

        // Ride History Functions
        function updateRideHistory() {
            const ridesList = document.getElementById("rides-list");
            ridesList.innerHTML = "";
            
            if (currentUser.rides.length === 0) {
                ridesList.innerHTML = "<p>No ride history yet</p>";
                return;
            }
            
            currentUser.rides.forEach(ride => {
                const rideCard = document.createElement("div");
                rideCard.className = "ride-card";
                
                const statusClass = `status-${ride.status}`;
                const statusText = ride.status.charAt(0).toUpperCase() + ride.status.slice(1);
                
                rideCard.innerHTML = `
                    <h4>Ride #${ride.id}</h4>
                    <p>From: ${ride.pickup}</p>
                    <p>To: ${ride.drop}</p>
                    <p>Date: ${new Date(ride.date).toLocaleString()}</p>
                    <p>Fare: ₹${ride.fare}</p>
                    <p class="ride-status ${statusClass}">${statusText}</p>
                    ${ride.driver ? `<p>Driver: ${ride.driver.name} (${ride.driver.vehicle})</p>` : ""}
                `;
                ridesList.appendChild(rideCard);
            });
        }

        // Menu Navigation Functions
        function openPassengerProfile() {
            showPage("passenger-profile");
        }

        function openRideHistory() {
            showPage("ride-history");
        }

        function openPayments() {
            document.getElementById('passenger-content').innerHTML = `
                <h3>Payment Options</h3>
                <div class="payment-options">
                    <button onclick="window.open('https://pay.google.com')">Google Pay</button>
                    <button onclick="window.open('https://www.phonepe.com')">PhonePe</button>
                    <button onclick="window.open('https://paytm.com')">Paytm</button>
                    <button onclick="makePayment('upi')">UPI</button>
                </div>
                
            `;
        }

        function openSafety() {
            document.getElementById('passenger-content').innerHTML = `
                <h3>Safety Settings</h3>
                <button onclick="addTrustedContact()">Add Trusted Contact</button>
                <p>Emergency Contact: <input type="text" value="9988776655"></p>
                <button onclick="enableLiveLocation()">Enable Live ⬤</button>
              
            `;
        }
        
        function addTrustedContact() {
            showPopup('Trusted contact added successfully!');
        }

        function enableLiveLocation() {
            showPopup('Live location enabled!');
        }

        function openHelp() {
            showPage("help-page");
        }

        function toggleFAQ(element) {
            const answer = element.querySelector('p');
            answer.classList.toggle('hidden');
        }

        function callSupport() {
            window.location.href = "tel:112";
        }

        function openReferEarn() {
            document.getElementById('passenger-content').innerHTML = `
                <h3>Refer & Earn</h3>
                <p>Get ₹100 credit for each friend who signs up with your code</p>
                <p>Your referral code: <strong>SARAL${currentUser.phone.slice(-4)}</strong></p>
                <button onclick="window.open('https://wa.me/?text=Join%20Saral%20Yatri!%20Use%20my%20code%20SARAL${currentUser.phone.slice(-4)}%20for%20₹100%20credit')">Share on WhatsApp</button>
               
            `;
        }

        function openRewards() {
            document.getElementById('passenger-content').innerHTML = `
                <h3>My Rewards</h3>
                <p>Coins: 150</p>
                <p>Vouchers: ₹50 off on next ride</p>
                <button onclick="showPopup('Redeeming voucher...')">Redeem Voucher</button>
               
            `;
        }

        function openNotifications() {
            document.getElementById('passenger-content').innerHTML = `
                <h3>Notifications</h3>
                <div class="notification">
                    <p><strong>Welcome Bonus!</strong> Get 20% off your first ride</p>
                    <small>2 days ago</small>
                </div>
                <div class="notification">
                    <p>Your ride with Raj Driver has been completed</p>
                    <small>1 week ago</small>
                </div>
               
            `;
        }
        
        function openClaims() {
            document.getElementById('passenger-content').innerHTML = `
                <h3>Claims</h3>
                <p>Insurance Active</p>
                <p>Policy ID: SY2025001</p>
                <p><strong>Legal Claim Procedure:</strong> Visit our claim portal or call 1800-XXX-XXX</p>
                <button onclick="showPopup('Opening claims portal...')">File a Claim</button>
              
            `;
        }

        function openSettings() {
            document.getElementById('passenger-content').innerHTML = `
                <h3>Settings</h3>
                <button onclick="openPassengerProfile()">Edit Profile</button>
                <button onclick="alert('Location Saved')">Save Favorite Location</button>
                <button onclick="selectOnMap()">Set Location on Map</button>
                <button onclick="alert('Search other city option coming soon')">Search in Another City</button>
                <button onclick="showPopup('Language changed to English')">Change Language</button>
              
            `;
        }
function logout() {
    // Clear any session-related storage if using sessionStorage or localStorage
    sessionStorage.clear();  // or localStorage.clear();

    // Optionally, clear cookies (if used for sessions)
    document.cookie = "session=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";

    // Show a popup or message
    showPopup("Logged out successfully");

    // Redirect to login page
    setTimeout(() => {
        window.location.href = 'intro.php';  // Replace with your actual login page URL
    }, 2000);  // 2 seconds delay before redirecting
}const email = "test@example.com"; // ❌ bad


        // Event listeners for dynamic fare calculation
        document.getElementById("pickup").addEventListener("input", calculateFareEstimate);
        document.getElementById("drop").addEventListener("input", calculateFareEstimate);
        document.getElementById("vehicle-preference").addEventListener("change", calculateFareEstimate);
        document.getElementById("pickup-time").addEventListener("change", calculateFareEstimate);
    </script>
</body>
</html>