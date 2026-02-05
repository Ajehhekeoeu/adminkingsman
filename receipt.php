<?php
session_start();
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM roombook WHERE id = $id";
    $result = $conn->query($sql);
    $booking = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt - Kingsman Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .receipt-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .hotel-logo {
            max-width: 150px;
            margin-bottom: 20px;
        }
        .receipt-header {
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
            padding-bottom: 20px;
        }
        .receipt-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                padding: 0;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="receipt-header text-center">
            <img src="image/k.jpg" alt="Kingsman Hotel Logo" class="hotel-logo" style="border-radius: 50%;">
            <h2>KINGSMAN HOTEL</h2>
            <p>Official Payment Receipt</p>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <h5>Receipt Details</h5>
                <p>Receipt No: RCP-<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></p>
                <p>Date: <?php echo date("F j, Y"); ?></p>
                <p>Time: <?php echo date("h:i A"); ?></p>
            </div>
            <div class="col-6">
                <h5>Guest Information</h5>
                <p>Name: <?php echo $booking['Fname']; ?></p>
                <p>Email: <?php echo $booking['Email']; ?></p>
                <p>Phone: <?php echo $booking['Phone']; ?></p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <h5>Booking Details</h5>
                <table class="table">
                    <tr>
                        <td>Room Type:</td>
                        <td><?php echo $booking['RoomType']; ?></td>
                    </tr>
                    <tr>
                        <td>Check-in Date:</td>
                        <td><?php echo date("F j, Y", strtotime($booking['Date_Book'])); ?></td>
                    </tr>
                    <tr>
                        <td>Extra Head:</td>
                        <td><?php echo $booking['extra']; ?></td>
                    </tr>
                    <tr>
                        <td>Duration:</td>
                        <td><?php echo $booking['nodays']; ?> day(s)</td>
                    </tr>
                    <tr>
                        <td>Extend Hours:</td>
                        <td><?php echo isset($booking['extend_hours']) ? $booking['extend_hours'] . ' hour(s)' : '0 hour(s)'; ?></td>
                    </tr>
                    <tr>
                        <td>Room Rate:</td>
                        <td>₱<?php echo number_format($booking['nodays'] > 0 ? ($booking['Totals'] / $booking['nodays']) : $booking['Totals'], 2); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <h5>Payment Summary</h5>
                <table class="table">
                    <tr>
                        <td>Total Amount:</td>
                        <td>₱<?php echo number_format($booking['Totals'], 2); ?></td>
                    </tr>
                    <tr>
                        <td>Amount Paid:</td>
                        <td>₱<?php echo number_format($booking['Totals'] - $booking['Balance'], 2); ?></td>
                    </tr>
                    <tr>
                        <td>Remaining Balance:</td>
                        <td>₱<?php echo number_format($booking['Balance'], 2); ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="receipt-footer text-center">
            <p>Thank you for choosing Kingsman Hotel!</p>
            <p>For inquiries, please contact us at: support@kingsmanhotel.com</p>
        </div>

        <div class="text-center mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
            <a href="payment.php" class="btn btn-secondary">Back to Payments</a>
        </div>
    </div>
</body>
</html>
