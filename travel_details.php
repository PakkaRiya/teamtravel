<?php
// Database connection details
$host = 'localhost';
$username = 'root';
$password = ''; // Add your database password here
$database = 'travel'; // Replace with your database name

// Establish a database connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from Travel_Request table
$travelRequests = $conn->query("SELECT * FROM Travel_Request");

// Fetch data from Hotel_Request table
$hotelRequests = $conn->query("SELECT * FROM Hotel_Request");

// Fetch data from Visa_Request table
$visaRequests = $conn->query("SELECT * FROM Visa_Request");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Tables</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Travel Request Table</h1>
        <table>
            <tr>
                <th>S.No</th>
                <th>Travel Location</th>
                <th>Travel Date</th>
                <th>Return Date</th>
                <th>Status</th>
                <th>Approver</th>
            </tr>
            <?php if ($travelRequests->num_rows > 0): ?>
                <?php while ($row = $travelRequests->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['travel_location']; ?></td>
                        <td><?php echo $row['travel_date']; ?></td>
                        <td><?php echo $row['return_date']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td><?php echo $row['approver']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No data found</td></tr>
            <?php endif; ?>
        </table>

        <h1>Hotel Request Table</h1>
        <table>
            <tr>
                <th>S.No</th>
                <th>Location</th>
                <th>City</th>
                <th>Check-in Date and Time</th>
                <th>Check-out Date and Time</th>
                <th>Status</th>
                <th>Approver</th>
            </tr>
            <?php if ($hotelRequests->num_rows > 0): ?>
                <?php while ($row = $hotelRequests->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['location']; ?></td>
                        <td><?php echo $row['city']; ?></td>
                        <td><?php echo $row['check_in_date_time']; ?></td>
                        <td><?php echo $row['check_out_date_time']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td><?php echo $row['approver']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No data found</td></tr>
            <?php endif; ?>
        </table>

        <h1>Visa Request Table</h1>
        <table>
            <tr>
                <th>S.No</th>
                <th>Name of Visiting Country</th>
                <th>Book Visa Slot</th>
                <th>Travel Date</th>
                <th>Visa Appointment and Interview</th>
                <th>Status</th>
                <th>Approver</th>
            </tr>
            <?php if ($visaRequests->num_rows > 0): ?>
                <?php while ($row = $visaRequests->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['visiting_country']; ?></td>
                        <td><?php echo $row['visa_slot']; ?></td>
                        <td><?php echo $row['travel_date']; ?></td>
                        <td><?php echo $row['visa_interview']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td><?php echo $row['approver']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7">No data found</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
<?php
// Close the connection
$conn->close();
?>
