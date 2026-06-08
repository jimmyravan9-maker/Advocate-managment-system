<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <style type="text/css">
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            color: #010f1c;
            font-family: "Jost", sans-serif;
        }

        body {
            background: #efefef;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
        }

        section {
            max-width: 90%;
            max-height: 90vh;
            width: 600px;
            background: #fff;
            padding: 40px;
            overflow-y: auto;
            border-top: 10px solid #0989ff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .flex {
            display: flex;
            flex-direction: column;
        }

        .flex input {
            border: none;
            outline: none;
            padding: 0 20px;
            height: 30px;
            width: 100%;
            border: 1px solid #e8e8e8;
            border-radius: 5px;
            transition: border-color 0.3s;
            margin-top: 10px;
        }

        .m10 {
            margin-top: 30px;
        }

        .m20 {
            margin-top: 20px;
        }

        button {
            width: 95%;
            max-width: 200px;
            border: none;
            outline: none;
            cursor: pointer;
            height: 50px;
            background: #0989ff;
            color: #fff;
            padding: 0 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        input:focus {
            border: 1px solid #0989ff;
        }

        button:hover {
            background: #0870d0;
        }

        .get_qr {
            height: 200px;
            width: 200px;
            border: 1px solid #999;
            background: #efefef;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .qr_code {
            width: 100%;
            height: 100%;
            display: none;
        }

        p {
            color: #7a7a7a;
            font-size: 16px;
            line-height: 24px;
        }

        .im {
            max-width: 100%;
            width: 300px;
            border-radius: 5px;
        }

        /* Hide referral code input initially */
        .referral-field {
            display: none;
        }

        @media (max-width: 600px) {
            section {
                padding: 20px;
            }

            button {
                width: 100%;
            }

            .flex input {
                height: 45px;
            }

            .get_qr {
                height: 150px;
                width: 150px;
            }

            .im {
                width: 100%;
            }
        }

    </style>
    <script type="text/javascript">
        $(document).ready(function() {
    // Toggle UPI ID field based on user selection
    $("input[name='payment-method']").change(function() {
        if ($("#pay-upi").is(":checked")) {
            $(".upi-id-field").show();  // Show UPI ID input if user chooses to pay via UPI ID
        } else {
            $(".upi-id-field").hide();  // Hide UPI ID input if user chooses to pay via QR code
        }
    });

    // QR Code generation and payment link setup
    $(".generate_qr").click(function() {
        var upiId;
        var num = $(".number").val();  // Get the phone number

        if ($("#pay-qr").is(":checked")) {
            // Default UPI ID for QR code payment
            upiId = "8669219239@sbi";
        } else {
            // Manually entered UPI ID
            upiId = $(".upi-id").val();
            if (!upiId) {
                alert("Please enter a valid UPI ID.");
                return;
            }
        }

        if (!num) {
            alert("Please enter a valid number.");
            return;
        }

        // Generate UPI payment link
        var link = "upi://pay?pa=" + encodeURIComponent(upiId) + "&am=1500&tn=" + encodeURIComponent(num);

        // Generate QR code using external API
        var qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" + encodeURIComponent(link);
        $(".get_qr").attr("src", qrCodeUrl);  // Set QR code image source

        // Show the QR code and hide the form
        $(".qr_code").show();
        $(".form").hide();
    });
        });
   
    
    </script>
</head>
<body>
<section>
    <h1>Case Payment</h1>

    <!-- Payment Option: QR Code or UPI ID -->
    <div class="form">
    <form id="payment-form" method="POST" action="bill.php">
    <div class="flex m20">
        <label>Choose Payment Option*</label>
        <div class="m10">
            <input type="radio" name="payment-method" id="pay-qr" value="qr" checked>
            <label for="pay-qr">Pay with QR Code</label>
            
            <input type="radio" name="payment-method" id="pay-upi" value="upi">
            <label for="pay-upi">Pay using UPI ID</label>
        </div>
    </div>
    
    <div class="flex m20">
            <label for="name">Full Name*</label>
            <input type="text" name="name" id="name" placeholder="Full Name" class="m10 name" required>
        </div>
        
        <div class="flex m20">
            <label for="phone">Phone Number (With ISD)*</label>
            <input type="text" name="phone" id="phone" placeholder="Ex- +xxxxxxxx" class="m10 number" required>
        </div>
        
        <div class="flex m20">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" placeholder="Email" class="m10 email" required>
        </div>
        
        <!-- UPI ID field (hidden initially) -->
        <div class="flex m20 upi-id-field" style="display: none;">
            <label for="upi-id">Enter UPI ID*</label>
            <input type="text" name="upi-id" id="upi-id" placeholder="Your UPI ID" class="m10 upi-id">
        </div>
        
        <div class="flex m20">
            <button class="generate_qr">NEXT</button>
        </div>
    </div>
    
    <!-- Referral Code Field (Hidden initially, shown after Next button is clicked) -->
    <div class="flex m20 referral-field" style="display: none;">
        <label for="ref-code">Referral Code</label>
        <input type="text" name="ref-code" id="ref-code" placeholder="Enter Referral Code" class="m10 ref-code">
        <button class="download_now" style="margin-top:5px">Done Payment</button>
    </div>
    
    <!-- QR Code and Payment Section -->
    <div class="qr_code m20" style="display: none;">
        <p>Scan the QR Code with any UPI App and pay the amount</p>
        <center><img src="" alt="QR CODE" class="get_qr m10"></center>
        <center><img src="1.png" class="im m10" alt="Product Image"></center>
        
        <div class="flex m20">
            <label for="transaction-id">UTR/REFERENCE/TRANSACTION ID**</label>
            <input type="number" name="id" id="transaction-id" placeholder="UTR/REFERENCE/TRANSACTION ID**" class="m10 id" required>
        </div>
        
        <div class="flex m20">
            <button class="download_now">Done Payment</button>
        </div>
    </form>    
    </div>
</section>

</body>
</html>
