<?php
include('config.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    // Begin a transaction
    $conn->begin_transaction();

    try {
        // Insert the data into archiveRoom
        $archiveStmt = $conn->prepare("INSERT INTO archiveRoom (id, category_name, `3hrs`, `12hrs`, `24hrs`, extra, image, timeDuration)
                                       SELECT id, category_name, `3hrs`, `12hrs`, `24hrs`, extra, image, timeDuration
                                       FROM room_categoriess WHERE id = ?");
        $archiveStmt->bind_param("i", $id);

        if (!$archiveStmt->execute()) {
            throw new Exception("Error archiving data: " . $archiveStmt->error);
        }

        // Delete the data from room_categoriess
        $deleteStmt = $conn->prepare("DELETE FROM room_categoriess WHERE id = ?");
        $deleteStmt->bind_param("i", $id);

        if (!$deleteStmt->execute()) {
            throw new Exception("Error deleting data: " . $deleteStmt->error);
        }

        // Commit the transaction
        $conn->commit();

        // Redirect on success
        header("Location: room.php");
        exit;
    } catch (Exception $e) {
        // Roll back the transaction on error
        $conn->rollback();
        echo $e->getMessage();
    }

    // Close the prepared statements
    $archiveStmt->close();
    $deleteStmt->close();

    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
