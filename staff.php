<?php
session_start();
include 'config.php';
?>
 
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlueBird - Admin</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="css/room.css">
    <style>
       /* .roombox {
            background-color: #d1d7ff;
            padding: 10px;
        }*/
        .room-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        
    </style>
</head>

<body>
    <div class="addroomsection">
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="troom">Name :</label>
            <input type="text" name="staffname" class="form-control">

            <label for="bed">Work :</label>
            <select name="staffwork" class="form-control">
                <option value selected></option>
                <option value="Manager">Manager</option>
                <option value="Cook">Cook</option>
                <option value="Helper">Helper</option>
                <option value="Cleaner">Cleaner</option>
                <option value="Weighter">Weighter</option>
            </select>

            <!-- Image upload input -->
            <label for="staffimg">Image :</label>
            <input type="file" name="staffimg" class="form-control">

            <button type="submit" class="btn btn-success" name="addstaff">Add Staff</button>
        </form>

        <?php
        if (isset($_POST['addstaff'])) { // Check if the form is submitted
            $staffname = $_POST['staffname']; // Get staff name from the form
            $staffwork = $_POST['staffwork']; // Get staff work from the form

            if (isset($_FILES['staffimg']) && $_FILES['staffimg']['error'] == 0) {
                $image_name = basename($_FILES['staffimg']['name']);
                $image_tmp = $_FILES['staffimg']['tmp_name'];
                
                // Directory for image uploads
                $target_dir = "image";
            
                // Check if the directory exists, if not, create it
                if (!is_dir($target_dir)) {
                    mkdir($target_dir, 0755, true); // Create the directory with appropriate permissions
                }
            
                // Full path for uploaded file
                $target_file = $target_dir . $image_name;
            
                // Move the uploaded file to the target directory
                if (move_uploaded_file($image_tmp, $target_file)) {
                    // Insert staff data into the database
                    $sql = "INSERT INTO staff(name, work, image) VALUES ('$staffname', '$staffwork', '$target_file')";
                    $result = mysqli_query($conn, $sql);
            
                    if ($result) {
                        header("Location: staff.php"); // Redirect after successful insertion
                        exit(); // Make sure to exit after redirection
                    }
                } else {
                    echo "Sorry, there was an error uploading your file.";
                }
            } else {
                echo "No file was uploaded or there was an error uploading the file.";
            }
        }
        ?>

    </div>

    <!-- Here room add because room.php and staff.php both css is similar -->
    <div class="room">
    <?php
        $sql = "SELECT * FROM staff";
        $re = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_array($re)) {
            echo "<div class='roombox'>
                    <div class='text-center no-boder'>
                        <!-- Display staff image -->
                        <img src='" . $row['image'] . "' alt='Staff Image' class='room-img'>
                        <h5>" . $row['name'] . "</h5>   <!-- Staff Name -->
                        <div class='mb-1'>" . $row['work'] . "</div>   <!-- Staff Work -->
                        <a href='staffdelete.php?id=". $row['id'] ."'><button class='btn btn-danger'>Delete</button></a>
                    </div>
                </div>";
        }
    ?>
    </div>
</body>
</html>
