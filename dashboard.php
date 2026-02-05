<?php
session_start();
if (isset($_SESSION['id']) && isset($_SESSION['fname'])) {
    include 'config.php';
   
?>
<?php }else {
	header("Location: index.php");
	exit;
} ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/dashboard.css">
    <!-- chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- morish bar -->
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>
    <link rel="stylesheet" href="./css/admin.css">
    <link rel="stylesheet" href="../css/flash.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            position: relative;
            height: 60vh;
            width: 100%;
        }
   </style>

    <title> Kingsman - Admin </title>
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
 <!-- Navbar -->
 <nav class="navbar navbar-expand-lg navbar-light bg-body-tertiary">
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
 
    <!-- Data Box for Profit -->
    <div class="row gy-3 mt-4">
        <!-- Profit -->
        <div class="col-12 col-md-12">
            <div class="box profitbox text-center p-3 border rounded bg-light">
                <h2>Profit</h2>
                <h1><span>&#8369</span>
                <?php  $sql = "SELECT * FROM roombook";
    $result = $conn->query($sql);
    $totalBill = 0;  // Variable to store the total bill

    while ($res = $result->fetch_assoc()) {
        // Add each row's total to the $totalBill variable
        $totalBill += $res['Totals'];
    }

    echo number_format($totalBill, 2);
    ?></h1>
            </div>
        </div>
       
    </div>
</div>
<?php
// Assuming you have a database connection in $conn

// Initialize an array to store room counts and limits
$roomCounts = array();

// Query all room types from `room_number`
$categoryQuery = "SELECT DISTINCT roomtype FROM room_number ORDER BY roomtype ASC";
$categoryResult = mysqli_query($conn, $categoryQuery);

if ($categoryResult) {
    while ($category = mysqli_fetch_assoc($categoryResult)) {
        $roomType = $category['roomtype'];
        
        // Count rooms of this type from `room_number`
        $roomCountQuery = "SELECT COUNT(*) AS room_count FROM room_number WHERE roomtype = '$roomType'";
        $roomCountResult = mysqli_query($conn, $roomCountQuery);
        $roomCountRow = mysqli_fetch_assoc($roomCountResult);
        $roomCount = $roomCountRow ? $roomCountRow['room_count'] : 0;
        
       // Count occupied rooms of this type from `room_number`
        $occupiedRoomCountQuery = "SELECT COUNT(*) AS occupied_room_count FROM room_number WHERE roomtype = '$roomType' AND status = 'Occupied'";
        $occupiedRoomCountResult = mysqli_query($conn, $occupiedRoomCountQuery);
        $occupiedRoomCountRow = mysqli_fetch_assoc($occupiedRoomCountResult);
        $occupiedRoomCount = $occupiedRoomCountRow ? $occupiedRoomCountRow['occupied_room_count'] : 0;

        // Store the data in the array
        $roomCounts[$roomType] = array(
            'room_count' => $roomCount,
            'occupied_room_count' => $occupiedRoomCount
        );
    }
}
?>

<div class="container" style="margin-top:20px; overflow: auto; max-height:400px;" >
    <div class="row">
        <?php foreach ($roomCounts as $roomType => $counts): ?>
            <div class="col-md-4 mb-3">
                <div class="card border">
                    <div class="card-body">
                        <h5 class="card-title">Room Type: <?php echo htmlspecialchars($roomType); ?></h5>
                        <p class="card-text">Total Rooms: <?php echo $counts['room_count']; ?></p>
                        <p class="card-text text-danger">Occupied Rooms: <?php echo $counts['occupied_room_count']; ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$sql = "SELECT * FROM roombook";
$result = $conn->query($sql);

// Initialize data for the chart
$salesData = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $date = date('Y-m-d', strtotime($row['Date_Book'])); // Group by check-in date
        $amount = $row['Totals']; // Assuming 'amount' holds the booking price

        if (isset($salesData[$date])) {
            $salesData[$date] += $amount;
        } else {
            $salesData[$date] = $amount;
        }
    }
}

// Prepare data for the chart
$labels = json_encode(array_keys($salesData));
$data = json_encode(array_values($salesData));
?>


    

    <div class="container">
        <h2 class="text-center">Total Sales of Bookings</h2>
        <div class="chart-container">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line', // Change to 'bar' if you prefer a bar chart
            data: {
                labels: <?php echo $labels; ?>,
                datasets: [{
                    label: 'Total Sales',
                    data: <?php echo $data; ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        beginAtZero: true
                    },
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>




<script>
        // Function to toggle the offcanvas visibility
        function toggleOffcanvas() {
            const offcanvas = document.querySelector('.offcanvas');
            const mainscreen = document.querySelector('.mainscreen');
            offcanvas.classList.toggle('active');
            mainscreen.classList.toggle('open');
        }
    </script>
</html>
