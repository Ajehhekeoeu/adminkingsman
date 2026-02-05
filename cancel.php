<?php
include 'config.php'; // Ensure you have a database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    // Update the booking status to "Cancelled"
    $cancelQuery = "UPDATE roombook SET stat='Cancelled' WHERE id='$id'";
    if (mysqli_query($conn, $cancelQuery)) {
        // Redirect back to the bookings page with a success message
        header("Location: roombook.php?message=Booking cancelled successfully");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
