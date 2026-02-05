<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch the email from the POST request
    $email = $_POST['email'];

    if ($stmt = $conn->prepare("DELETE FROM signup WHERE Email = ?")) {
        $stmt->bind_param("s", $email);

        if ($stmt->execute()) {
            // Redirect back to the user list after deletion
            header("Location: user.php");
            exit;
        } else {
            echo "Error executing query: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
