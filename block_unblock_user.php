<?php
include 'config.php';

if (isset($_POST['email']) && isset($_POST['action'])) {
    $email = $_POST['email'];
    $action = $_POST['action'];
    
    if ($action == 'block') {
        $status = 1; // Blocked
    } elseif ($action == 'unblock') {
        $status = 0; // Unblocked
    }

    // Update the user's status in the database
    $stmt = $conn->prepare("UPDATE signup SET status = ? WHERE Email = ?");
    $stmt->bind_param("is", $status, $email);
    $stmt->execute();
    
    // Redirect back to the users page
    header("Location: user.php");
}
?>
