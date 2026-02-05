<?php
include 'config.php';

if (isset($_POST['btnsave'])) {
    // Get POST data
    $category_name = $_POST['category_name'];
    $txtthree = $_POST['txtthree'];
    $txttwelve = $_POST['txttwelve'];
    $txtonenight = $_POST['txtonenight'];
    $txthead = $_POST['txthead'];
   


    // Check if an image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        // Get the image file and its contents
        $image = $_FILES['image']['tmp_name']; // Temporary file path
        $image = addslashes(file_get_contents($image)); // Get binary data if image is uploaded

        // Sanitize and prepare the data before inserting into the database
        $category_name = mysqli_real_escape_string($conn, $category_name);
        $txtthree = mysqli_real_escape_string($conn, $txtthree);
        $txttwelve = mysqli_real_escape_string($conn, $txttwelve);
        $txtonenight = mysqli_real_escape_string($conn, $txtonenight);
        $txthead = mysqli_real_escape_string($conn, $txthead);

        $insert = "INSERT INTO room_categoriess (category_name, 3hrs, 12hrs, 24hrs, extra, image)
VALUES ('$category_name','$txtthree','$txttwelve','$txtonenight','$txthead','$image')";
    $result = mysqli_query($conn, $insert);
    if ($result) {
        echo "<script>window.alert('Room Added Successfully');</script>";
        echo "<script>window.location='room.php';</script>";
    } else {
        echo "<script>window.alert('Field is Empty!');</script>";
        echo "<script>window.location='room.php';</script>";
    }
    } else {
        echo "<script>alert('No image uploaded or file error.');</script>";
    }
}
?>
