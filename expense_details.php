<?php
// Database connection details
$host = 'localhost';
$username = 'root';
$password = ''; // Replace with your database password
$database = 'travel'; // Replace with your database name

// Establish a database connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to create the "Expense Details" table

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $expenseDate = $_POST['expense_date'];
    $chargesFor = $_POST['charges_for'];
    $amount = $_POST['amount'];

    // Insert form data into the "Expense Details" table
    $insertSQL = "INSERT INTO Expense_Details (expense_date, total_amount) VALUES (?, ?)";

    $stmt = $conn->prepare($insertSQL);
    $stmt->bind_param('sd', $expenseDate, $amount);

    if ($stmt->execute()) {
        echo "<p>Expense details submitted successfully.</p>";
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

// Fetch data from the "Expense Details" table
$fetchSQL = "SELECT * FROM Expense_Details";
$result = $conn->query($fetchSQL);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Submission</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    

    <h2>Expense Details</h2>
    <table>
        <thead>
            <tr>
                <th>S. No</th>
                <th>Expense Date</th>
                <th>Total Amount</th>
                <th>Reimbursement Status</th>
                <th>Approval Status</th>
                <th>Approver</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['s_no']; ?></td>
                        <td><?php echo $row['expense_date']; ?></td>
                        <td><?php echo $row['total_amount']; ?></td>
                        <td><?php echo $row['reimbursement_status']; ?></td>
                        <td><?php echo $row['approval_status']; ?></td>
                        <td><?php echo $row['approver']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
