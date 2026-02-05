<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

$response = ["success" => false, "message" => ""];

if (isset($_POST['category_name'], $_POST['price']) && isset($_FILES['image'])) {
    $category_name = $_POST['category_name'];
    $price = $_POST['price'];
    $image = $_FILES['image'];

    $targetDir = "image";
    $fileName = basename($image['name']);
    $targetFilePath = $targetDir . $fileName;

    if (move_uploaded_file($image['tmp_name'], $targetFilePath)) {
        $stmt = $conn->prepare("INSERT INTO room_categoriess (category_name, price, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $category_name, $price, $fileName);

        if ($stmt->execute()) {
            $response["success"] = true;

            // Fetch the updated table rows
            $tableRows = "";
            $sql = $conn->query("SELECT * FROM room_categoriess ORDER BY id ASC");
            while ($row = $sql->fetch_assoc()) {
                $tableRows .= "<tr>
                    <td class='text-center'>{$row['id']}</td>
                    <td class='text-center'><img src='image/{$row['image']}' alt='Image' class='cimg'></td>
                    <td class='text-center'><b>{$row['category_name']}</b></td>
                    <td class='text-center'><p><b>" . number_format($row['price'], 2) . "</b></p></td>
                    <td class='text-center'>
                        <form method='POST' action='delete_category.php' onsubmit=\"return confirm('Are you sure you want to delete this category?');\">
                            <input type='hidden' name='id' value='{$row['id']}'>
                            <button type='submit' class='btn btn-danger'>Delete</button>
                        </form>
                    </td>
                </tr>";
            }

            $response["tableRows"] = $tableRows;
        } else {
            $response["message"] = "Database insertion failed.";
        }
    } else {
        $response["message"] = "Image upload failed.";
    }
} else {
    $response["message"] = "Invalid input.";
}

echo json_encode($response);
?>
