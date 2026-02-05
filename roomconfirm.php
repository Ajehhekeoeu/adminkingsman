<?php

include 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['submit'])) {
    $id = $_POST['id'];

    $sql = "SELECT * FROM roombook WHERE id = '$id'";
    $re = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_array($re)) {
        $Fname = $row['Fname'];
        $Email = $row['Email'];
        $Phone = $row['Phone'];
        $RoomType = $row['RoomType'];
        $NoofRoom = $row['NoofRoom'];
        $Meal = $row['Meal'];
        $cin = $row['cin'];
        $cit = $row['cit'];
        $cout = $row['cout'];
        $cot = $row['cot'];
        $noofday = $row['nodays'];
        $stat = $row['stat'];
        $timeDuration = $row['timeDuration'];
    }

    if ($stat == "") {
        $st = "Confirmed";

        $sql = "UPDATE roombook SET stat = '$st' WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            require 'vendor/autoload.php';
            require 'PHPMailer-master/src/PHPMailer.php';
            require 'PHPMailer-master/src/SMTP.php';
            

           
                $mail = new PHPMailer(true);

                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'jbinaraorobero@gmail.com';
                    $mail->Password = 'avtn gtwc pxux xita'; // Use app password if 2FA is enabled
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;

                    $mail->setFrom('jbinaraorobero@gmail.com', 'Kingsman Hotel');
                    $mail->addAddress($Email);

                    // Email content
                    $mail->isHTML(true);
                    $mail->Subject = 'Kingsman Hotel Booking Confirmation';
                    $mail->Body = "
                    <html>
                    <head>
                        <title>Kingsman Hotel</title>
                    </head>
                    <body>
                        <p>Dear $Fname,</p>
                        <p>We are pleased to inform you that your booking at Kingsman Hotel has been confirmed!</p>
                        <h2 style='color: #4CAF50;'>Booking Details:</h2>
                        <ul>
                            <li><strong>Room Type:</strong> $RoomType</li>
                            <li><strong>Check-in Date:</strong> $cin</li>
                            <li><strong>Check-out Date:</strong> $cout</li>
                            <li><strong>Number of Days:</strong> $noofday</li>
                        </ul>
                        <p>We look forward to hosting you. If you have any questions or special requests, feel free to contact us.</p>
                        <p>Thank you for choosing Kingsman Hotel!</p>
                        <p>Best regards,<br>Kingsman Hotel Team</p>
                    </body>
                    </html>
                    ";

                    // Send the email
                    if ($mail->send()) {
                        return true;
                        header('location: checkin.php');
                        exit;
                    } else {
                        return false;
                    }
                } catch (Exception $e) {
                    return false;
                }
                
            }
           
        }
       
    } 

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $total = $_POST['total'];
    $sql = "SELECT * FROM roombook WHERE id = '$id'";
    $re = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_array($re)) {
        $Fname = $row['Fname'];
        $Email = $row['Email'];
        $Phone = $row['Phone'];
        $RoomType = $row['RoomType'];
        $NoofRoom = $row['NoofRoom'];
        $Meal = $row['Meal'];
        $cin = $row['cin'];
        $cit = $row['cit'];
        $cout = $row['cout'];
        $cot = $row['cot'];
        $noofday = $row['nodays'];
        $stat = $row['stat'];
        $balance = $row['Balance'];

        $update = $balance - $total;
    }

    $sql = "UPDATE roombook SET Balance = '$update', is_update = 1 WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);
    if ($result) {

        require 'vendor/autoload.php';
        require 'PHPMailer-master/src/PHPMailer.php';
        require 'PHPMailer-master/src/SMTP.php';
        

            $mail = new PHPMailer(true);

            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'jbinaraorobero@gmail.com';
                $mail->Password = 'avtn gtwc pxux xita'; // Use app password if 2FA is enabled
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('jbinaraorobero@gmail.com', 'Kingsman Hotel');
                $mail->addAddress($Email);

                // Email content
                $mail->isHTML(true);
                $mail->Subject = 'Kingsman Hotel Booking Balance Update';
                $mail->Body = "
                    <html>
                    <head>
                        <title>Kingsman Hotel</title>
                    </head>
                    <body>
                        <p>Dear $Fname,</p>
                        <p>We are writing to inform you that the balance of payment for your booking at Kingsman Hotel has been updated.</p>
                        <h2 style='color: #4CAF50;'>Updated Booking Details:</h2>
                        <ul>
                            <li><strong>Room Type:</strong> $RoomType</li>
                            <li><strong>Check-in Date:</strong> $cin</li>
                            <li><strong>Check-out Date:</strong> $cout</li>
                            <li><strong>Number of Days:</strong> $noofday</li>
                            <li><strong>Updated Balance:</strong> ₱" . number_format($update, 2) . "</li>
                        </ul>
                        <p>If you have any questions or require assistance, please do not hesitate to contact us.</p>
                        <p>Thank you for choosing Kingsman Hotel!</p>
                        <p>Best regards,<br>Kingsman Hotel Team</p>
                    </body>
                    </html>
                    ";

                // Send the email
                if ($mail->send()) {
                    return true;
                    header("Location: roombook.php");
                } else {
                    return false;
                }
            } catch (Exception $e) {
                return false;
            }
        }
    }
?>
