<?php
require_once "includes/sessions.php";
require 'includes/db.php'; 

$message = ''; // To hold feedback messages

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $new_password =$_POST['new_password'];

    // Check if email and phone number exist together in the database
    $stmt = $con->prepare("SELECT * FROM lawyer_login WHERE lawyer_email = ?   AND lawyer_phone_no = ?");
    $stmt->bind_param('ss', $email, $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // User exists, update the password
        $stmt = $con->prepare("UPDATE lawyer_login SET lawyer_password = ? WHERE lawyer_email = ? AND lawyer_phone_no = ?");
        $stmt->bind_param('sss', $new_password, $email, $phone);
        
        if ($stmt->execute()) {
            $message = "Password updated successfully.";
        } else {
            $message = "Error updating password.";
        }
    } else {
        
        $message = "Verification failed: The email and phone number do not match our records.";
    }

    $stmt->close();
}

$con->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Update Form For lawyer_login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        form {
               background-color: rgba(255,255,255, 0.5);
               padding: 20px;
               border-radius: 10px;
               box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
               max-width: 450px;
               width: 100%;
            }
        form input[type="email"],
        form input[type="tel"],
        form input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        form input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        form input[type="submit"]:hover {
            background-color: #45a049;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .message {
            text-align: center;
            color: red; 
        }
    </style>
</head>
<body background="public/images/lock.jpg">

    <form method="POST" action="">
        <h2>Update Password for Lawyers</h2>
        <input type="email" name="email" placeholder="Enter your email" required>
        
        <input type="tel" name="phone" placeholder="Enter your phone number" 
               pattern="[0-9]{10}" title="Enter a valid 10-digit phone number" required>
        
        <input type="password" name="new_password" placeholder="Enter new password" 
               minlength="8" maxlength="20" required>
        
        <input type="submit" name="submit" value="Verify and Update Password">
    </form>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    
</body>
</html>
