<?php
session_start();
include 'config.php';

if (isset($_POST['id'], $_POST['new_checkout_time'], $_POST['price'])) {
    $id = $_POST['id'];
    $extend_hours = $_POST['new_checkout_time'];
    $price = $_POST['price'];

    // Get current booking details
    $query = "SELECT * FROM roombook WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $cin = $row['cin'];
        $cot = $row['cot'];
        $totals = $row['Totals'];
        
        // Calculate new checkout time
        $currentCheckout = new DateTime($cin . ' ' . $cot);
        $currentCheckout->modify('+' . $extend_hours . ' hours');
        $newCheckoutDate = $currentCheckout->format('Y-m-d');
        $newCheckoutTime = $currentCheckout->format('H:i');
        
        // Update totals
        $newTotal = $totals + $price;
    } else {
        $_SESSION['error'] = "Failed to fetch booking details.";
        header("Location: checkout.php");
        exit();
    }

    // Get current extend_hours value or set to 0 if not exists
    $current_extend_hours = isset($row['extend_hours']) ? $row['extend_hours'] : 0;
    $total_extend_hours = $current_extend_hours + $extend_hours;

    // Update database
    $sql = "UPDATE roombook 
            SET cout='$newCheckoutDate', 
                cot='$newCheckoutTime',
                Totals='$newTotal',
                extend_hours='$total_extend_hours'
            WHERE id='$id'";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Stay extended by $extend_hours hours. Total extended hours: $total_extend_hours.";
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($conn);
    }
} else {
    $_SESSION['error'] = "Missing required fields.";
}

header("Location: checkout.php");
exit();
