<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $new_cout = $_POST['new_cout'];

    // Validate inputs
    if (!empty($id) && !empty($new_cout)) {
        // Update the check-out date in the database
        $query = "UPDATE roombook SET cout = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $new_cout, $id);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Booking time extended successfully!";
            header("Location: admin.php"); // Redirect back to admin page
        } else {
            $_SESSION['error'] = "Failed to extend booking time.";
            header("Location: admin.php");
        }
    } else {
        $_SESSION['error'] = "Invalid input. Please try again.";
        header("Location: admin.php");
    }
} else {
    $_SESSION['error'] = "Invalid request method.";
    header("Location: admin.php");
}
?>
