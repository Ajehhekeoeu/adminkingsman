<?php
// fetch_room_availability.php
include 'config.php';

if (isset($_GET['category'])) {
    $category = $_GET['category'];

    // Query to count available rooms for the selected category
    $sql = "SELECT COUNT(*) as available_rooms FROM rooms WHERE category_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    // Return the room count and category name
    echo json_encode([
        'category' => $category,
        'available_rooms' => $row['available_rooms']
    ]);
}
?>
