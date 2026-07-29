<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Database Connection
$conn = new mysqli("localhost", "root", "your_mysql_password", "event_management");

// Check Connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert Data
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $event = $_POST['event'];

    $sql = "INSERT INTO registrations (name,email,event_name)
            VALUES ('$name','$email','$event')";

    if ($conn->query($sql) === TRUE) {

        $mail = new PHPMailer(true);

        try {

            // ================================
            // Configure your Gmail SMTP here
            // Replace with your own credentials
            // ================================

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            $mail->Username = 'your_email@gmail.com';
            $mail->Password = 'your_app_password';

            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // Sender & Receiver
            $mail->setFrom('your_email@gmail.com', 'EventHub');
            $mail->addAddress($email, $name);

            // Email Content
            $mail->isHTML(true);
            $mail->Subject = 'Event Registration Confirmation';

            $mail->Body = "
                <h2>Hello $name,</h2>
                <p>You have successfully registered for <b>$event</b>.</p>
                <p>Thank you for choosing EventHub.</p>
            ";

            $mail->send();

            echo "<script>alert('Registered Successfully! Confirmation Email Sent.');</script>";

        } catch (Exception $e) {
            echo "<script>alert('Registration successful, but email could not be sent. Configure SMTP credentials.');</script>";
        }

    } else {
        echo "Database Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Registration</title>

    <style>

        body{
            font-family:Arial;
            background:linear-gradient(to right,#667eea,#764ba2);
            color:white;
            text-align:center;
        }

        h2{
            margin-top:50px;
        }

        form{
            background:white;
            color:black;
            width:40%;
            margin:auto;
            padding:30px;
            border-radius:10px;
        }

        input,select{
            width:90%;
            padding:10px;
            margin:10px 0;
        }

        button{
            padding:10px 20px;
            background:#333;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover{
            background:#007bff;
        }

    </style>

</head>

<body>

<h2>Event Registration</h2>

<form method="POST">

    <input type="text"
           name="name"
           placeholder="Enter Your Name"
           required>

    <input type="email"
           name="email"
           placeholder="Enter Your Email"
           required>

    <select name="event" required>

        <option value="">Select Event</option>

        <option>Tech Conference 2026</option>

        <option>AI Workshop</option>

        <option>Hackathon 2026</option>

        <option>Startup Meetup</option>

    </select>

    <button type="submit" name="submit">
        Register
    </button>

</form>

</body>
</html>

<?php
$conn->close();
?>