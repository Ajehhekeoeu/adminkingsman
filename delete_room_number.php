<?php
session_start();
include 'config.php';

// Check if the id is set in the POST request
if (isset($_POST['id'])) {
    $room_id = $_POST['id'];

    // Prepare SQL query to delete the room
    $stmt = $conn->prepare("DELETE FROM room_number WHERE id = ?");
    $stmt->bind_param('i', $room_id);

    // Execute the query
    if ($stmt->execute()) {
        $_SESSION['message'] = "Room number deleted successfully!";
        echo "<script>
        alert('Room number deleted successfully!');
        window.location.href = 'room_no.php'; // Redirect to the room numbers page
        </script>";
    } else {
        $_SESSION['error'] = "Failed to delete room number.";
        echo "<script>
        alert('Failed to delete room number!');
        window.location.href = 'room_no.php'; // Redirect to the room numbers page
        </script>";
    }

    // Close the prepared statement
    $stmt->close();
} else {
    // If no room id is passed, redirect back
    header('Location: room_no.php');
    exit();
}

// Close the database connection
$conn->close();
?>
