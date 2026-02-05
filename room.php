<?php
session_start();
include 'config.php';

// Handle room number form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['room_number']) && isset($_POST['category_id'])) {
    $room_number = $_POST['room_number'];
    $category = $_POST['category_id'];
    
   
}
?> 

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <style>
        .cimg {
            max-height: 100px;
            max-width: 100px;
            object-fit: cover;
        }
    </style>
    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
    </style>
</head>

<body style="overflow-y: auto; overflow-x:hidden;">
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
                    <img class="bluebirdlogo mx-auto d-block" src="image/k.jpg" style="border-radius: 50%; width: 100px; height: 100px;" alt="logo">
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
    <div class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-11">
            <!-- Button to Open the Modal -->
            <div class="text-left mb-3">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRoomModal">
                    ADD ROOM TYPE
                </button>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomModalLabel" aria-hidden="true">
                <form id="roomCategoryForm" action="save_category.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addRoomModalLabel">Add Room Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="categorySelect" class="form-label">Room Type</label>
                                    <input type="text" class="form-control" id="categogy_name" name="category_name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">3hrs Rate</label>
                                    <input type="number" class="form-control" id="price" name="txtthree" required>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">12hrs Rate</label>
                                    <input type="number" class="form-control" id="price" name="txttwelve" required>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">24hrs Rate</label>
                                    <input type="number" class="form-control" id="price" name="txtonenight" required>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Extra Head</label>
                                    <input type="number" class="form-control" id="price" name="txthead" required>
                                </div>
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                                </div>
                                <div class="mb-3">
                                    <img src="" alt="" id="cimg" class="cimg" style="display:none;">
                                </div>
                                <input type="submit" class="btn btn-primary" name="btnsave" value="save">
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="card" style="min-width: 1200px; max-height: 600px; padding-top: 5px;">
                <div class="card-body" style="overflow-y: auto; max-height: 580px;">
                    <table class="table table-bordered table-hover table-striped" id="roomTable">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th class="text-center">Room</th>
                                <th class="text-center">Room Type</th>
                                <th class="text-center">3hrs Rate</th>
                                <th class="text-center">12hrs Rate</th>
                                <th class="text-center">24hrs Rate</th>
                                <th class="text-center">Extra Head</th>
                                <th class="text-center">Available</th>
                                <th class="text-center">Action</th>

                                <!-- Full-Size Image Modal -->
                                <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel">Room Image</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img id="modalImage" src="" alt="Full-size Image" class="img-fluid" style="max-height: 70vh; object-fit: contain;">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- JavaScript to Load Full-Size Image into Modal -->
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const images = document.querySelectorAll('.cimg');
                                        const modalImage = document.getElementById('modalImage');

                                        images.forEach(img => {
                                            img.addEventListener('click', function() {
                                                modalImage.src = this.src;
                                                modalImage.alt = this.alt || 'Room Image';
                                            });
                                        });

                                        // Fallback for image loading errors
                                        modalImage.addEventListener('error', function() {
                                            this.src = 'placeholder.jpg';
                                            this.alt = 'Image not available';
                                        });
                                    });
                                </script>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $sql = $conn->query("SELECT * FROM room_categoriess ORDER BY id ASC");
                            while ($row = $sql->fetch_assoc()):
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i++ ?></td>
                                    <td class="text-center">
                                        <img src="data:image/jpeg;base64,<?php echo !empty($row['image']) ? base64_encode($row['image']) : 'placeholder.jpg'; ?>" 
                                            alt="Room Image" 
                                            class="cimg img-thumbnail" 
                                            style="width: 150px; height: 100px; object-fit: cover; cursor: pointer;"
                                            onerror="this.src='placeholder.jpg'; this.alt='Image not available';"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#imageModal">
                                    </td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo htmlspecialchars($row['category_name']) ?></b></td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo number_format($row['3hrs'], 2) ?></b></td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo number_format($row['12hrs'], 2) ?></b></td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo number_format($row['24hrs'], 2) ?></b></td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo number_format($row['extra'], 2) ?></b></td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                        <?php
                                                   $room = $row['category_name'];
                                                    $rooms = $conn->query("SELECT * FROM room_number where roomtype = '$room' and status = 'Available'  ORDER BY id ASC");
                                                    $count = 0;
                                                    while ($room = $rooms->fetch_assoc()):
                                                        
                                                            $count++;
                                                        
                                                    endwhile;
                                                    ?>
                                                    
                                                    
                                            <button class="btn btn-info btn-sm dropdown-toggle" type="button" id="dropdownMenuButton<?php echo $row['id']; ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-eye"></i> Available <?php echo $count; ?>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-scroll" aria-labelledby="dropdownMenuButton" style=" overflow: auto; max-height: 200px;">
                                            <?php
                                                   $room = $row['category_name'];
                                                    $rooms = $conn->query("SELECT * FROM room_number where roomtype = '$room' and status = 'Available'  ORDER BY id ASC");
                                                    while ($room = $rooms->fetch_assoc()):
                                                        $count = 0;
                                                    ?>
                                                    <li><a class="dropdown-item" href="#"><?php echo $room['roomno']; ?></a></li>
                                                    <?php endwhile; ?>
                                            </ul>
                                        </div> 
                                    </td>
                                    <td class="text-center">
                                        <form method="POST" action="delete_category.php" onsubmit="return confirm(' Burahin na ba ang ideya na darating siya sa buhay mo, o magpapakatanga ka pa rin?');">
                                            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                                            <button type="submit" class="btn btn-danger">Archive</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
                <div style="height: 30px;"></div>
                        <!-- Table -->
                <h1>Archived Table</h1>
            <div class="card" style="min-width: 1200px; max-height: 600px; padding-top: 5px;">
                <div class="card-body" style="overflow-y: auto; max-height: 580px;">
                    <table class="table table-bordered table-hover table-striped" id="archiveRoomTable">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th class="text-center">Room</th>
                                <th class="text-center">Room Type</th>
                                <th class="text-center">3hrs Rate</th>
                                <th class="text-center">12hrs Rate</th>
                                <th class="text-center">24hrs Rate</th>
                                <th class="text-center">Extra Head</th>
                                <th class="text-center">Action</th>

                                <!-- Full-Size Image Modal -->
                                <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="imageModalLabel">Room Image</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <img id="modalImage" src="" alt="Full-size Image" class="img-fluid" style="max-height: 70vh; object-fit: contain;">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- JavaScript to Load Full-Size Image into Modal -->
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const images = document.querySelectorAll('.cimg');
                                        const modalImage = document.getElementById('modalImage');

                                        images.forEach(img => {
                                            img.addEventListener('click', function() {
                                                modalImage.src = this.src;
                                                modalImage.alt = this.alt || 'Room Image';
                                            });
                                        });

                                        // Fallback for image loading errors
                                        modalImage.addEventListener('error', function() {
                                            this.src = 'placeholder.jpg';
                                            this.alt = 'Image not available';
                                        });
                                    });
                                </script>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $i = 1;
                            $sql = $conn->query("SELECT * FROM archiveRoom ORDER BY id ASC");
                            while ($row = $sql->fetch_assoc()):
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $i++ ?></td>
                                    <td class="text-center">
                                        <img src="data:image/jpeg;base64,<?php echo !empty($row['image']) ? base64_encode($row['image']) : 'placeholder.jpg'; ?>" 
                                            alt="Room Image" 
                                            class="cimg img-thumbnail" 
                                            style="width: 150px; height: 100px; object-fit: cover; cursor: pointer;"
                                            onerror="this.src='placeholder.jpg'; this.alt='Image not available';"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#imageModal">
                                    </td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo htmlspecialchars($row['category_name']) ?></b></td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo number_format($row['3hrs'], 2) ?></b></td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo number_format($row['12hrs'], 2) ?></b></td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo number_format($row['24hrs'], 2) ?></b></td>
                                    <td class="text-center" style="font-size: 20px;"><b><?php echo number_format($row['extra'], 2) ?></b></td>
                                    <td class="text-center">
                                          <!-- Delete Form -->
                                        <form method="POST" action="delete_archive.php" onsubmit="return confirm('Are you sure you want to delete this archived record?');" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>

                                        <!-- Restore Form -->
                                        <form method="POST" action="restore_archive.php" onsubmit="return confirm('Are you sure you want to restore this record?');" style="display: inline;">
                                            <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                                            <button type="submit" class="btn btn-success">Restore</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
  

   
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#roomTable').DataTable();

            $('#image').on('change', function() {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#cimg').attr('src', e.target.result).show();
                };
                reader.readAsDataURL(this.files[0]);
            });

        });
    </script>
</body>
</html>
