<?php
session_start();
include 'config.php';

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'archive') {
            $room_id = intval($_POST['room_id']);
            
            // Get room details before archiving
            $room_query = $conn->query("SELECT * FROM room_number WHERE id = $room_id AND status = 'Available'");
            if ($room = $room_query->fetch_assoc()) {
                // Begin transaction
                $conn->begin_transaction();
                
                try {
                    // Insert into archive table
                    $archive_stmt = $conn->prepare("INSERT INTO archive_room_number (roomno, roomtype, status) VALUES (?, ?, ?)");
                    $archive_stmt->bind_param('sss', $room['roomno'], $room['roomtype'], $room['status']);
                    $archive_stmt->execute();
                    
                    // Delete from room_number table
                    $delete_stmt = $conn->prepare("DELETE FROM room_number WHERE id = ?");
                    $delete_stmt->bind_param('i', $room_id);
                    $delete_stmt->execute();
                    
                    // Commit transaction
                    $conn->commit();
                    echo "<script>alert('Room number archived successfully!'); window.location.href='room_no.php';</script>";
                    exit();
                } catch (Exception $e) {
                    // Rollback on error
                    $conn->rollback();
                    echo "<script>alert('Error archiving room number: " . $e->getMessage() . "'); window.location.href='room_no.php';</script>";
                    exit();
                }
            } else {
                echo "<script>alert('Cannot archive unavailable or non-existent room!'); window.location.href='room_no.php';</script>";
                exit();
            }
        } elseif ($_POST['action'] === 'restore') {
            $archive_id = intval($_POST['archive_id']);
            
            // Get archived room details
            $archived_room_query = $conn->query("SELECT * FROM archive_room_number WHERE id = $archive_id");
            if ($archived_room = $archived_room_query->fetch_assoc()) {
                // Begin transaction
                $conn->begin_transaction();
                
                try {
                    // Check if room number already exists
                    $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM room_number WHERE roomno = ?");
                    $check_stmt->bind_param('s', $archived_room['roomno']);
                    $check_stmt->execute();
                    $result = $check_stmt->get_result();
                    $row = $result->fetch_assoc();
                    
                    if ($row['count'] > 0) {
                        throw new Exception("Room number already exists");
                    }
                    
                    // Insert back into room_number table
                    $restore_stmt = $conn->prepare("INSERT INTO room_number (roomno, roomtype, status) VALUES (?, ?, 'Available')");
                    $restore_stmt->bind_param('ss', $archived_room['roomno'], $archived_room['roomtype']);
                    $restore_stmt->execute();
                    
                    // Delete from archive table
                    $delete_archive_stmt = $conn->prepare("DELETE FROM archive_room_number WHERE id = ?");
                    $delete_archive_stmt->bind_param('i', $archive_id);
                    $delete_archive_stmt->execute();
                    
                    // Commit transaction
                    $conn->commit();
                    echo "<script>alert('Room number restored successfully!'); window.location.href='room_no.php';</script>";
                    exit();
                } catch (Exception $e) {
                    // Rollback on error
                    $conn->rollback();
                    echo "<script>alert('Error restoring room number: " . $e->getMessage() . "'); window.location.href='room_no.php';</script>";
                    exit();
                }
            }
        } elseif ($_POST['action'] === 'delete') {
            $room_id = intval($_POST['room_id']);
            
            // Check if room exists and is available
            $room_query = $conn->query("SELECT * FROM room_number WHERE id = $room_id AND status = 'Available'");
            if ($room = $room_query->fetch_assoc()) {
                // Delete the room
                $delete_stmt = $conn->prepare("DELETE FROM room_number WHERE id = ? AND status = 'Available'");
                $delete_stmt->bind_param('i', $room_id);
                
                if ($delete_stmt->execute()) {
                    echo "<script>alert('Room number deleted successfully!'); window.location.href='room_no.php';</script>";
                } else {
                    echo "<script>alert('Error deleting room number!'); window.location.href='room_no.php';</script>";
                }
                $delete_stmt->close();
                exit();
            } else {
                echo "<script>alert('Cannot delete unavailable or non-existent room!'); window.location.href='room_no.php';</script>";
                exit();
            }
        }
    } else {
        // Handle room number addition (no action parameter means it's an add form)
        $category_id = $_POST['category_id'];
        $room_number = $_POST['room_number'];

        // Check for duplicate room number
        $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM room_number WHERE roomno = ?");
        $check_stmt->bind_param('s', $room_number);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $row = $result->fetch_assoc();
        $check_stmt->close();

        // If room number already exists, show alert and stop
        if ($row['count'] > 0) {
            echo "<script>
            alert('Room number already exists. Please use a different room number.');
            window.location.href = 'room_no.php';
            </script>";
            exit();
        }

        // Prepare the SQL statement
        $stmt = $conn->prepare("INSERT INTO room_number (roomno, roomtype, status) VALUES (?, ?, 'Available')");
        $stmt->bind_param('ss', $room_number, $category_id);

        // Execute and check for success
        if ($stmt->execute()) {
            $_SESSION['message'] = "Room number added successfully!";
            echo "<script>
            alert('Room number added successfully!');
            window.location.href = 'room_no.php';
          </script>";
        } else {
            $_SESSION['error'] = "Failed to add room number.";
            echo "<script>
            alert('Failed to add room number.');
            window.location.href = 'room_no.php';
          </script>";
        } 

        // Close the statement
        $stmt->close();
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Numbers - Admin</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
     <!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="./css/admin.css">
    <link rel="stylesheet" href="../css/flash.css">
<style>
    a.text-decoration-none:hover {
    color: #007bff;
    text-decoration: underline;
}

.bluebirdlogo {
    transition: transform 0.3s ease-in-out;
}

.bluebirdlogo:hover {
    transform: scale(1.1);
}
    .scrollable-table {
        max-height: 400px; /* Adjust the height as needed */
        overflow-y: auto;
    }
   </style>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-light bg-body-tertiary">
 
 <div class="container-fluid">
     <!-- Menu Button to trigger offcanvas -->
     <button class="btn btn-lg ms-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
         <i class="bi bi-list" style="font-size: 1.5rem;"></i> Menu
     </button>

     
     <!-- Centered Title -->
     <div class="ms-3">
         <strong class="fs-4">KINGSMAN HOTEL</strong>
     </div>

     <!-- Profile and Logout Button -->
     <div class="d-flex align-items-center ms-auto">
         <a href="logout.php" class="btn btn-warning btn-lg">Logout</a>
     </div>
 </div>
</nav>

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
<div class="offcanvas-header">
<h5 class="offcanvas-title" id="offcanvasExampleLabel">Menu</h5>
<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body">
<div>
<div class="text-center my-4">
<!-- Centered Logo -->
<img class="bluebirdlogo mx-auto d-block" src="image/k.jpg" 
 style="border-radius: 50%; width: 100px; height: 100px;" 
 alt="logo">
<h3 class="mt-2">KINGSMAN HOTEL</h3>
</div>

<!-- Navigation Menu -->
<ul class="list-unstyled px-3">
<li class="mb-3">
 <a href="./dashboard.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-speedometer2 me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Dashboard</span>
 </a>
</li>
<li class="mb-3">
 <a href="./user.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-people me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Users</span>
 </a>
</li>
<li class="mb-3">
 <a href="./roombook.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-calendar2-check me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Reservation</span>
 </a>
</li>
<li class="mb-3">
 <a href="./checkin.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-door-open me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Check In List</span>
 </a>
</li>
<li class="mb-3">
 <a href="./checkout.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-door-closed me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Check Out List</span>
 </a>
</li>
<li class="mb-3">
 <a href="./payment.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-wallet2 me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Payment</span>
 </a>
</li>
<li class="mb-3">
 <a href="./room.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-building me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Room Type</span>
 </a>
</li>
<li class="mb-3">
 <a href="./room_no.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-hash me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Room Number</span>
 </a>
</li>
<li class="mb-3">
 <a href="./complited.php" class="text-decoration-none d-flex align-items-center">
     <i class="bi bi-check-circle me-3" style="font-size: 1.5rem;"></i>
     <span style="font-size: 1.5rem;">Completed Table</span>
 </a>
</li>
</ul>

</div>
</div>
</div>
</div>
    <div class="container my-5">
        <!-- Header -->
        <h1 class="text-center mb-4">Room Numbers</h1>

        <!-- Button to Open the Modal -->
        <div class="text-left mb-3">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomNumberModal">
                ADD ROOM NUMBER
            </button>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="addRoomNumberModal" tabindex="-1" aria-labelledby="addRoomNumberModalLabel" aria-hidden="true">
            <form id="roomNumberForm" action="" method="POST">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addRoomNumberModalLabel">Add Room Number</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="roomCategory" class="form-label">Room Category</label>
                                <select class="form-select" id="roomCategory" name="category_id" required>
                                    <option value="" disabled selected>Select Category</option>
                                    <?php
                                    $categories = $conn->query("SELECT id, category_name FROM room_categoriess ORDER BY category_name ASC");
                                    while ($cat = $categories->fetch_assoc()):
                                    ?>
                                        <option value="<?php echo $cat['category_name']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="roomNumber" class="form-label">Room Number</label>
                                <input type="text" class="form-control" id="roomNumber" name="room_number" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
            <div class="container" style="overflow: scroll; max-height: 500px; ">
                <div class="row">
                <?php
                $i = 1;
                $rooms = $conn->query("SELECT * FROM room_number ORDER BY id ASC");
                while ($room = $rooms->fetch_assoc()):
                ?>
 <?php 
                                $status = htmlspecialchars($room['status']);
                                $statusClass = '';
                                switch($status) {
                                    case 'Available':
                                        $statusClass = 'text-success';
                                        $color = 'white';
                                        break;
                                    case 'Occupied':
                                        $statusClass = 'text-danger';
                                        $color = 'white';
                                        break;
                                    case 'Reserved':
                                        $statusClass = 'text-warning';
                                        $color = 'white';
                                        break;
                                    default:
                                        $statusClass = 'text-secondary';
                                        $color = 'white';
                                }
                            ?>
                <div class="col-md-4 mb-3" >
                    <div class="card border" style="background-color:<?php echo $color;  ?>;">
                        <div class="card-body">
                            <h5 class="card-title">Room Number: <?php echo htmlspecialchars($room['roomno']); ?></h5>
                            <p class="card-text">Room Type: <?php echo htmlspecialchars($room['roomtype']); ?></p>
                            <p class="card-text fw-bold <?php echo $statusClass; ?>">
                                Status: <?php echo $status; ?>
                            </p>
                            <?php if ($status === 'Available'): ?>
                            <form action="" method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this room number?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php endwhile; ?>

                </div>
            </div>
      

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#roomNumbersTable').DataTable();
        });
    </script>
       
</body>
</html>