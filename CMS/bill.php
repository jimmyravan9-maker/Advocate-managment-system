<?php
// Include your database connection (using MySQLi)
include 'includes/db.php'; // Assuming $con is your MySQLi connection variable
include 'includes/sessions.php';

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize input data
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $upi_id = isset($_POST['upi-id']) ? htmlspecialchars(trim($_POST['upi-id'])) : '';
    $transaction_id = isset($_POST['id']) ? htmlspecialchars(trim($_POST['id'])) : '';
    $referral_code = isset($_POST['ref-code']) ? htmlspecialchars(trim($_POST['ref-code'])) : '';

    // Assuming you have the client_id stored in session or retrieved from somewhere
    $client_id = isset($_SESSION['client_id']) ? $_SESSION['client_id'] : 7;

    // Validate the input (simple validation)
    if (empty($name) || empty($phone) || empty($email)) {
        echo "Error: All fields are required.";
        exit;
    }

    // Validate phone number (example: 10-15 digits, with optional country code)
    if (!preg_match('/^\+\d{10,15}$/', $phone)) {
        echo "Error: Invalid phone number format.";
        exit;
    }

    // Validate email address
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Error: Invalid email format.";
        exit;
    }

    // Validate UPI ID (Basic structure check)
    if (!empty($upi_id) && !preg_match('/^[\w.\-_]{2,256}@[a-zA-Z]{2,64}$/', $upi_id)) {
        echo "Error: Invalid UPI ID format.";
        exit;
    }

    // Check if client_id exists in the client table
    if (empty($client_id)) {
        echo "Error: Client ID is required and must exist in the client table.";
        exit;
    }

    // Check if client_id exists in the database
    $stmt = $con->prepare("SELECT COUNT(*) FROM client WHERE client_id = ?");
    $stmt->bind_param("i", $client_id);
    $stmt->execute();
    $stmt->bind_result($client_exists);
    $stmt->fetch();
    if ($client_exists == 0) {
        echo "Error: Client ID does not exist.";
        exit;
    }
    $stmt->close();

    // Fetch the total amount from the invoice table for the given lawyer_id
    $amount = 2000; // Default to 0 in case no value is found
    $stmt = $con->prepare("SELECT retainer FROM invoice WHERE lawyer_id = ?");
    $stmt->bind_param("i",$_SESSION['layer_id']); // Assuming lawyer_id corresponds to client_id, adjust as needed
    $stmt->execute();
    $stmt->bind_result($amount);
    $stmt->fetch();
    $stmt->close();

    // Insert data into the payment table
    try {
        $sql = "INSERT INTO payment (name, phone, email, upi_id, transaction_id, referral_code, client_id, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

        // Prepare and bind the parameters
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ssssssi", $name, $phone, $email, $upi_id, $transaction_id, $referral_code, $client_id);
        
        // Execute the query
        $stmt->execute();
        $last_id = $con->insert_id; // Get the last inserted ID (optional)
        $stmt->close();
    } catch (Exception $e) {
        echo "Error: Could not insert data. " . $e->getMessage();
        exit;
    }

    // Start generating the receipt HTML
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Payment Receipt</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;
                margin: 0;
                padding: 20px;
            }
            .receipt {
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                padding: 20px;
                max-width: 600px;
                margin: auto;
            }
            h1 {
                text-align: center;
                color: #333;
            }
            p {
                font-size: 16px;
                line-height: 1.5;
                color: #555;
            }
            .highlight {
                color: #007BFF;
                font-weight: bold;
            }
            .footer {
                text-align: center;
                margin-top: 20px;
                font-size: 14px;
                color: #777;
            }
        </style>
    </head>
    <body>
        <div class="receipt">
            <h1>Payment Receipt</h1>
            <p><strong>Name:</strong> <span class="highlight">' . htmlspecialchars($name) . '</span></p>
            <p><strong>Phone:</strong> <span class="highlight">' . htmlspecialchars($phone) . '</span></p>
            <p><strong>Email:</strong> <span class="highlight">' . htmlspecialchars($email) . '</span></p>
            <p><strong>UPI ID:</strong> <span class="highlight">' . htmlspecialchars($upi_id) . '</span></p>';
    
    // Display total amount, ensuring it is formatted correctly
    echo '<p><strong>Total Amount:</strong> <span class="highlight">₹' . number_format($amount, 2) . '</span></p>';
    
    // Conditionally display the transaction ID if it is set
    if (!empty($transaction_id)) {
        echo '<p><strong>Transaction ID:</strong> <span class="highlight">' . htmlspecialchars($transaction_id) . '</span></p>';
    }
    
    if (!empty($referral_code)) {
        echo '<p><strong>Referral code:</strong> <span class="highlight">' . htmlspecialchars($referral_code) . '</span></p>';
    }

    echo '<p>Thank you for your payment!</p>
        </div>
        <div class="footer">
            &copy; ' . date("Y") . ' Your Company Name. All rights reserved.
        </div>
    </body>
    </html>';
}
?>
