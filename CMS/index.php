<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Court DBMS</title>
    <link rel="stylesheet" href="public/css/carousel.css">
    <link rel="stylesheet" href="public/css/style.css">
    <script src="https://kit.fontawesome.com/2f7569df82.js" crossorigin="anonymous"></script>
    <link rel="icon" href="public/images/statue.jpg" type="image/x-icon">
</head>

<body>

    <!--Vertical Left in-page Nav Bar-->
    <div>
        <ul>
            <li class="navbar" title="Home" onclick="location.href = '#home' ">
                <i class="fab fa-jira fa-2x" id="home-btn"></i>
            </li>
            <li class="navbar" title="Login/Signup" onclick="location.href = '#login' ">
                <i class="fab fa-jira fa-2x" id="login-btn"></i>
            </li>
            <li class="navbar" title="FAQ" onclick="location.href = '#faq' ">
                <i class="fab fa-jira fa-2x" id="faq-btn"></i>
            </li>
            <li class="navbar" title="Contact" onclick="location.href = '#contact' ">
                <i class="fab fa-jira fa-2x" id="contact-btn"></i> 
            </li>
        </ul>
    </div>
    <!-- left nav ends-->

    <div id="home">
        <div class="title-bar">
            <div id="item1">
                <i class="fas fa-gavel fa-3x"></i>
                <h1>Advocate Office Managment</h1>
            </div>
            <div id="item2">
                <button class="sm" id="home-login-btn" onclick="location.href='#login'">Login</button>
            </div>
        </div>
        <div class="index">
            <div class="left">
                <p class="quote">"No one is above the law and no one is below the law. Justice has got to be blind. The
                    more powerful shall not pick on the less powerful."
                    <br><br>
                    <span id="quote1">
                        ~ Josh Earnest
                    </span>
                </p>
            </div>

            <div class="right">
                <img src="public/images/statue.jpg" alt="statue" class="justice">
            </div>
        </div>
    </div>
    <!-- home section ends -->

    <div id="login">
        <div class="carousel-wrapper">
            <div class="carousel__button carousel__button--prev hide">
                <i class="fas fa-chevron-left fa-4x"></i>
            </div>
            <div class="carousel__track-container">
                <ul class="carousel__track">
                    <li class="carousel__slide current-slide">
                        <img class="carousel__image" src="public/images/quote1.jpg" alt="">
                        <button class="sm" id="client-btn" onclick="window.location.href='client_login.php'">
                            Log in as Client
                        </button>
                    </li>
                    <li class="carousel__slide">
                        <img class="carousel__image" src="public/images/quote2.jpg" alt="">
                        <button class="sm" id="lawyer-btn" onclick="window.location.href='lawyer_login.php'">
                            Log in as Lawyer
                        </button>
                    </li>
                    <li class="carousel__slide">
                        <img class="carousel__image" src="public/images/admin-banner.jpg" alt="">
                        <button class="sm" id="admin-btn" onclick="window.location.href='admin_login.php'">
                            Log in as Admin
                        </button>
                    </li>
                </ul>
            </div>
            <div class="carousel__button carousel__button--next">
                <i class="fas fa-chevron-right fa-4x"></i>
            </div>
        </div>
        <div class="carousel__nav">
            <button class="carousel__indicator current-slide"></button>
            <button class="carousel__indicator"></button>
            <button class="carousel__indicator"></button>
        </div>
    </div>
    <!-- login carousel ends -->

    <div id="faq">
        <div class="faq-content">
            <h3>Frequently asked Questions</h3>

            <button class="accordion">Is this website, a legit government website ?</button>
            <div class="panel">
                <p>Yes, this website is in control of the Indian government and is a legit one.</p>
            </div>

            <button class="accordion">Is this website secure and safe?</button>
            <div class="panel">
                <p>This website take the users data and keeps it safe and secure. We assure you that your private data
                    will only be used for necessary transaction purposes. </p>
            </div>

            <button class="accordion">What payment methods are accepted here?</button>
            <div class="panel">
                <p>You can pay for transaction using Credit , Debit Cards also the service of E- Challan or Net -
                    Banking is made available for the users</p>
            </div>

            <button class="accordion">How to find the best suited lawyer for our case?</button>
            <div class="panel">
                <p>There are filters in the website that sorts various lawyers as per their field of
                    specialization,ratings, win-ratio and cost,So that you can find the best suited lawyer for your case
                </p>
            </div>
        </div>
    </div>
    <!-- faq section ends -->

    <!-- Contact form start -->
    <div id="contact">
    <form action="" method="POST">
        <label for="fname">User Name :</label>
        <input type="text" id="fname" name="uname" placeholder="Your name.." required>

        <label for="lname">Case id :</label>
        <input type="text" id="lname" name="id" placeholder="Your case ID.." required>

        <label for="comments">Message :</label>
        <textarea id="comments" name="comments" placeholder="Write something.." style="height:200px" minlength="5" maxlength="250"></textarea>

        <div class="contact-submit">
            <button type="submit" class="submit-btn" name="contact_submit">Submit</button>
        </div>
    </form>
</div>
<!-- Contact form ends -->
<?php
function generateFeedbackId() {
    return 'FB-' . strtoupper(uniqid()); 
}
if (isset($_POST['contact_submit'])) {
    // Capture form data
    $uname = $_POST['uname'];
    $caseid = $_POST['id'];
    $message = $_POST['comments'];
    $feedback_id = generateFeedbackId();
    if (!empty($uname) && !empty($caseid) && !empty($message)) {
        $sql = "INSERT INTO feedbacks (feedback_id,feedback_content, user_name, Case_id) VALUES (?,?, ?, ?)";

        if ($stmt = $con->prepare($sql)) {
            $stmt->bind_param("ssss", $feedback_id, $message, $uname, $caseid);


            if ($stmt->execute()) {
                echo "Feedback submitted successfully!";
            } else {
                echo "Error: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
    } else {
        echo "All fields are required.";
    }
}
?>

    <script src="public/js/app.js"> </script>
    

    <script src="public/js/app.js"> </script>

</body>

</html>