<?php
// Start session to access user data (e.g., after login)
session_start();

// Mock user data (replace with actual user data from your database or authentication system)
$_SESSION['user'] = [
    'traveller_name' => 'John Doe',
    'member_code' => 'A12345',
    'email' => 'johndoe@example.com',
    'sangh' => 'Sangh Name',
    'contact_number' => '9876543210'
];

// Mock team member data (replace with actual data from your database)
$team_members = [
    [
        'name' => 'Jane Smith',
        'code' => 'B67890',
        'sangh' => 'Sangh B',
        'email' => 'janesmith@example.com',
        'contact_number' => '9876543211'
    ],
    [
        'name' => 'Alice Brown',
        'code' => 'C11223',
        'sangh' => 'Sangh C',
        'email' => 'alicebrown@example.com',
        'contact_number' => '9876543212'
    ]
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background-color: #007BFF;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .hidden {
            display: none;
        }
    </style>
    <script>
        function toggleFields() {
            const option = document.querySelector('input[name="booking_for"]:checked').value;
            const selfFields = document.getElementById('self-fields');
            const teamFields = document.getElementById('team-fields');

            if (option === 'self') {
                selfFields.style.display = 'block';
                teamFields.style.display = 'none';
            } else {
                selfFields.style.display = 'none';
                teamFields.style.display = 'block';
            }
        }

        function populateTeamMemberDetails() {
            const teamData = <?php echo json_encode($team_members); ?>;
            const selectedIndex = document.getElementById('team-member-dropdown').selectedIndex - 1;
            const emailField = document.getElementById('team-email');
            const contactField = document.getElementById('team-contact');

            if (selectedIndex >= 0) {
                emailField.value = teamData[selectedIndex].email;
                contactField.value = teamData[selectedIndex].contact_number;
            } else {
                emailField.value = '';
                contactField.value = '';
            }
        }

        function toggleRequestingFields() {
            const requestingFor = document.getElementById('requesting-for').value;
            const ticketFields = document.getElementById('ticket-fields');
            const hotelFields = document.getElementById('hotel-fields');
            const visaFields = document.getElementById('visa-fields');

            if (requestingFor === 'ticket_booking') {
                ticketFields.classList.remove('hidden');
                hotelFields.classList.add('hidden');
                visaFields.classList.add('hidden');
            } else if (requestingFor === 'hotel_booking') {
                hotelFields.classList.remove('hidden');
                ticketFields.classList.add('hidden');
                visaFields.classList.add('hidden');
            } else if (requestingFor === 'visa') {
                visaFields.classList.remove('hidden');
                ticketFields.classList.add('hidden');
                hotelFields.classList.add('hidden');
            } else {
                ticketFields.classList.add('hidden');
                hotelFields.classList.add('hidden');
                visaFields.classList.add('hidden');
            }
        }

        function updateTravelMode() {
            const travelType = document.getElementById('travel-type').value;
            const modeField = document.getElementById('mode-of-travel');
            const domesticOptions = ['Bus', 'Train', 'Flight'];
            const internationalOptions = ['Flight'];

            modeField.innerHTML = '';

            const options = travelType === 'domestic' ? domesticOptions : internationalOptions;
            options.forEach(option => {
                const opt = document.createElement('option');
                opt.value = option.toLowerCase();
                opt.textContent = option;
                modeField.appendChild(opt);
            });
        }

        function updateTripTypeFields() {
            const tripType = document.getElementById('trip-type').value;
            const returnDateField = document.getElementById('return-date-time');
            const multiCityField = document.getElementById('multi-city-options');

            if (tripType === 'one_way') {
                returnDateField.classList.add('hidden');
                multiCityField.classList.add('hidden');
            } else if (tripType === 'round_trip') {
                returnDateField.classList.remove('hidden');
                multiCityField.classList.add('hidden');
            } else {
                returnDateField.classList.remove('hidden');
                multiCityField.classList.remove('hidden');
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Booking Form</h1>
        <form>
            <label>Booking For:</label>
            <input type="radio" name="booking_for" value="self" onclick="toggleFields()" checked> Self
            <input type="radio" name="booking_for" value="team_member" onclick="toggleFields()"> Team Member

            <div id="self-fields">
                <label>Traveller Name:</label>
                <input type="text" value="<?php echo $_SESSION['user']['traveller_name']; ?>" readonly>

                <label>Member Code:</label>
                <input type="text" value="<?php echo $_SESSION['user']['member_code']; ?>" readonly>

                <label>Email:</label>
                <input type="email" value="<?php echo $_SESSION['user']['email']; ?>" readonly>

                <label>Sangh:</label>
                <input type="text" value="<?php echo $_SESSION['user']['sangh']; ?>" readonly>

                <label>Contact Number:</label>
                <input type="text" value="<?php echo $_SESSION['user']['contact_number']; ?>" readonly>
            </div>

            <div id="team-fields" style="display: none;">
                <label>Traveller Name:</label>
                <select id="team-member-dropdown" onchange="populateTeamMemberDetails()">
                    <option value="">Select Team Member</option>
                    <?php foreach ($team_members as $member): ?>
                        <option value="<?php echo $member['code']; ?>"><?php echo $member['name']; ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Member Code:</label>
                <input type="text" id="team-member-code" readonly>

                <label>Email:</label>
                <input type="email" id="team-email" readonly>

                <label>Sangh:</label>
                <input type="text" id="team-sangh" readonly>

                <label>Contact Number:</label>
                <input type="text" id="team-contact" readonly>
            </div>

            <label>Requesting For:</label>
            <select id="requesting-for" onchange="toggleRequestingFields()">
                <option value="" disabled selected>Select an Option</option>
                <option value="hotel_booking">Hotel Booking</option>
                <option value="ticket_booking">Ticket Booking</option>
                <option value="visa">Visa</option>
            </select>

            <div id="ticket-fields" class="hidden">
                <label>Trip Name:</label>
                <input type="text" id="trip-name">

                <label>Travel Type:</label>
                <select id="travel-type" onchange="updateTravelMode()">
                    <option value="domestic">Domestic</option>
                    <option value="international">International</option>
                </select>

                <label>Mode of Travel:</label>
                <select id="mode-of-travel">
                    <option value="bus">Bus</option>
                    <option value="train">Train</option>
                    <option value="flight">Flight</option>
                </select>

                <label>Trip Type:</label>
                <select id="trip-type" onchange="updateTripTypeFields()">
                    <option value="one_way">One Way</option>
                    <option value="round_trip">Round Trip</option>
                    <option value="multi_city">Multi City</option>
                </select>

                <label>Travelling From:</label>
                <input type="text" id="travelling-from">

                <label>Travelling To:</label>
                <input type="text" id="travelling-to">

                <label>Travel Date and Time:</label>
                <input type="datetime-local" id="travel-date-time">

                <div id="return-date-time" class="hidden">
                    <label>Return Date and Time:</label>
                    <input type="datetime-local">
                </div>

                <div id="multi-city-options" class="hidden">
                    <label>Add More Travel Options:</label>
                    <button type="button">Add City</button>
                </div>
            </div>

            <div id="hotel-fields" class="hidden">
                <label>Location:</label>
                <input type="text" id="hotel-location">

                <label>City:</label>
                <input type="text" id="hotel-city">

                <label>Check-in Date and Time:</label>
                <input type="datetime-local" id="check-in-date-time">

                <label>Check-out Date and Time:</label>
                <input type="datetime-local" id="check-out-date-time">
            </div>

            <div id="visa-fields" class="hidden">
                <label>Name of Visiting Country:</label>
                <input type="text" id="visa-country">

                <label>Book Visa Slot:</label>
                <input type="datetime-local" id="visa-slot">

                <label>Travel Date:</label>
                <input type="datetime-local" id="visa-travel-date">

                <label>Visa Appointment and Interview:</label>
                <input type="datetime-local" id="visa-interview">
            </div>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
