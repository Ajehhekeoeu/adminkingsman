<?php
session_start();
include 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Handle Check-In action
if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $checkin_date = date('Y-m-d H:i:s');

    $sql = "SELECT * FROM roombook WHERE id = '$id'";
    $re = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($re);
    $Fname = $row['Fname'];
    $Email = $row['Email'];
    $Phone = $row['Phone'];
    $RoomType = $row['RoomType'];
    $NoofRoom = $row['NoofRoom'];
    $Meal = $row['Meal'];
    $cin = $row['cin'];
    $cit = $row['cit'];
    $cout = $row['cout'];
    $cot = $row['cot'];
    $noofday = $row['nodays'];
    $timeDuration = $row['timeDuration'];
    require 'vendor/autoload.php';
    require 'PHPMailer-master/src/PHPMailer.php';
    require 'PHPMailer-master/src/SMTP.php';
    
    // Define the email function
    function sendConfirmation($Email, $Fname, $RoomType, $cin, $cout, $noofday) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'jbinaraorobero@gmail.com';
            $mail->Password = 'avtn gtwc pxux xita'; // Use app password if 2FA is enabled
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('jbinaraorobero@gmail.com', 'Kingsman Hotel');
            $mail->addAddress($Email);

            $mail->isHTML(true);
            $mail->Subject = 'Kingsman Hotel Booking Confirmation';
            $mail->Body = "
                    <html>
                    <head>
                        <title>Kingsman Hotel</title>
                    </head>
                    <body>
                        <p>Dear $Fname,</p>
                        <p>We are pleased to inform you that your booking at Kingsman Hotel has been successfully checked in!</p>
                        <h2 style='color: #4CAF50;'>Booking Details:</h2>
                        <ul>
                            <li><strong>Room Type:</strong> $RoomType</li>
                            <li><strong>Check-in Date:</strong> $cin</li>
                            <li><strong>Check-out Date:</strong> $cout</li>
                            <li><strong>Number of Days:</strong> $noofday</li>
                        </ul>
                        <p>We hope you enjoy your stay. If you have any questions or special requests, feel free to contact us.</p>
                        <p>Thank you for choosing Kingsman Hotel!</p>
                        <p>Best regards,<br>Kingsman Hotel Team</p>
                    </body>
                    </html>
                ";

            if ($mail->send()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            return false;
        }
    }

    // Update check-in status in the database
    $sql_update = "UPDATE roombook SET cin='$checkin_date', stat='Checked-In' WHERE id='$id'";
    
    if (mysqli_query($conn, $sql_update)) {
        // Send the confirmation email if the update is successful
        if (sendConfirmation($Email, $Fname, $RoomType, $cin, $cout, $noofday)) {
            $_SESSION['success'] = "Guest checked in successfully and email confirmation sent!";
        } else {
            $_SESSION['error'] = "Error: Failed to send confirmation email.";
        }
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($conn);
    }

    // Redirect back to the check-in page
    header('Location: checkin.php');
    exit();
}
?>

<?php
// Initialize filter variables
$filterType = isset($_GET['filter_type']) ? $_GET['filter_type'] : 'all';
$whereClause = "WHERE stat='Checked-Out'";

// Build the WHERE clause based on filter type
if ($filterType == 'daily' && isset($_GET['date_book']) && !empty($_GET['date_book'])) {
    $dateFilter = $_GET['date_book'];
    $whereClause .= " AND DATE(cout) = '$dateFilter'";
} elseif ($filterType == 'weekly' && isset($_GET['week_book']) && !empty($_GET['week_book'])) {
    // Week format: 2025-W01
    $weekFilter = $_GET['week_book'];
    list($year, $week) = explode('-W', $weekFilter);
    $whereClause .= " AND YEAR(cout) = '$year' AND WEEK(cout, 1) = '$week'";
} elseif ($filterType == 'monthly' && isset($_GET['month_book']) && !empty($_GET['month_book'])) {
    // Month format: 2025-01
    $monthFilter = $_GET['month_book'];
    list($year, $month) = explode('-', $monthFilter);
    $whereClause .= " AND YEAR(cout) = '$year' AND MONTH(cout) = '$month'";
} elseif ($filterType == 'yearly' && isset($_GET['year_book']) && !empty($_GET['year_book'])) {
    $yearFilter = $_GET['year_book'];
    $whereClause .= " AND YEAR(cout) = '$yearFilter'";
} elseif ($filterType == 'custom' && isset($_GET['start_date']) && isset($_GET['end_date']) && !empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $startDate = $_GET['start_date'];
    $endDate = $_GET['end_date'];
    $whereClause .= " AND DATE(cout) BETWEEN '$startDate' AND '$endDate'";
}

// Fetch bookings eligible for check-in
$query = "SELECT * FROM roombook " . $whereClause;
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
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
    <div class="container mt-5" style="overflow: scroll; max-height: 500px; "> 
        <h1>Completed Table</h1>

        <?php if (isset($_SESSION['success'])) { ?>
            <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
        <?php unset($_SESSION['success']); } ?>

        <?php if (isset($_SESSION['error'])) { ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; ?></div>
        <?php unset($_SESSION['error']); } ?>

        <!-- Date Filter Form -->
        <form method="GET" action="" class="mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="filter_type" class="form-label">Filter Type:</label>
                    <select name="filter_type" id="filter_type" class="form-select" onchange="toggleDateInputs()">
                        <option value="all" <?php echo (!isset($_GET['filter_type']) || $_GET['filter_type'] == 'all') ? 'selected' : ''; ?>>All Records</option>
                        <option value="daily" <?php echo (isset($_GET['filter_type']) && $_GET['filter_type'] == 'daily') ? 'selected' : ''; ?>>Daily</option>
                        <option value="weekly" <?php echo (isset($_GET['filter_type']) && $_GET['filter_type'] == 'weekly') ? 'selected' : ''; ?>>Weekly</option>
                        <option value="monthly" <?php echo (isset($_GET['filter_type']) && $_GET['filter_type'] == 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                        <option value="yearly" <?php echo (isset($_GET['filter_type']) && $_GET['filter_type'] == 'yearly') ? 'selected' : ''; ?>>Yearly</option>
                        <option value="custom" <?php echo (isset($_GET['filter_type']) && $_GET['filter_type'] == 'custom') ? 'selected' : ''; ?>>Custom Range</option>
                    </select>
                </div>
                <div class="col-md-3" id="date_input_container">
                    <label for="date_book" class="form-label">Select Date:</label>
                    <input type="date" name="date_book" id="date_book" class="form-control" value="<?php echo isset($_GET['date_book']) ? $_GET['date_book'] : ''; ?>">
                </div>
                <div class="col-md-3" id="week_input_container" style="display: none;">
                    <label for="week_book" class="form-label">Select Week:</label>
                    <input type="week" name="week_book" id="week_book" class="form-control" value="<?php echo isset($_GET['week_book']) ? $_GET['week_book'] : ''; ?>">
                </div>
                <div class="col-md-3" id="month_input_container" style="display: none;">
                    <label for="month_book" class="form-label">Select Month:</label>
                    <input type="month" name="month_book" id="month_book" class="form-control" value="<?php echo isset($_GET['month_book']) ? $_GET['month_book'] : ''; ?>">
                </div>
                <div class="col-md-2" id="year_input_container" style="display: none;">
                    <label for="year_book" class="form-label">Select Year:</label>
                    <input type="number" name="year_book" id="year_book" class="form-control" min="2000" max="2100" value="<?php echo isset($_GET['year_book']) ? $_GET['year_book'] : date('Y'); ?>">
                </div>
                <div class="col-md-3" id="start_date_container" style="display: none;">
                    <label for="start_date" class="form-label">Start Date:</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" value="<?php echo isset($_GET['start_date']) ? $_GET['start_date'] : ''; ?>">
                </div>
                <div class="col-md-3" id="end_date_container" style="display: none;">
                    <label for="end_date" class="form-label">End Date:</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" value="<?php echo isset($_GET['end_date']) ? $_GET['end_date'] : ''; ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="complited.php" class="btn btn-secondary w-100">Reset</a>
                </div>
            </div>
        </form>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Room Type</th>
                    <th>Room Number</th>
                    <th>Check In Date</th>
                    <th>Check In Time</th>
                    <th>Check Out Date</th>
                    <th>Check Out Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['Fname']; ?></td>
                        <td><?php echo $row['RoomType']; ?></td>
                        <td><?php echo $row['NoofRoom']; ?></td>
                        <td><?php echo $row['cin']; ?></td>
                        <td><?php echo $row['cit']; ?></td>
                        <td><?php echo $row['cout']; ?></td>
                        <td><?php echo $row['cot']; ?></td>
                        <td><?php echo $row['stat']; ?></td>
                        <td>
                        <span>Completed</span>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        // Toggle date input fields based on filter type
        function toggleDateInputs() {
            const filterType = document.getElementById('filter_type').value;
            
            // Hide all input containers
            document.getElementById('date_input_container').style.display = 'none';
            document.getElementById('week_input_container').style.display = 'none';
            document.getElementById('month_input_container').style.display = 'none';
            document.getElementById('year_input_container').style.display = 'none';
            document.getElementById('start_date_container').style.display = 'none';
            document.getElementById('end_date_container').style.display = 'none';
            
            // Show relevant input based on filter type
            if (filterType === 'daily') {
                document.getElementById('date_input_container').style.display = 'block';
            } else if (filterType === 'weekly') {
                document.getElementById('week_input_container').style.display = 'block';
            } else if (filterType === 'monthly') {
                document.getElementById('month_input_container').style.display = 'block';
            } else if (filterType === 'yearly') {
                document.getElementById('year_input_container').style.display = 'block';
            } else if (filterType === 'custom') {
                document.getElementById('start_date_container').style.display = 'block';
                document.getElementById('end_date_container').style.display = 'block';
            }
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleDateInputs();
        });
    </script>
</body>
</html>
