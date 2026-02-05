
<?php 
session_start();

 
    include 'config.php';

    // roombook
    $roombooksql ="Select * from roombook";
    $roombookre = mysqli_query($conn, $roombooksql);
    $roombookrow = mysqli_num_rows($roombookre);

    // staff
    $staffsql ="Select * from staff";
    $staffre = mysqli_query($conn, $staffsql);
    $staffrow = mysqli_num_rows($staffre);

    // room
    $roomsql ="Select * from room";
    $roomre = mysqli_query($conn, $roomsql);
    $roomrow = mysqli_num_rows($roomre);

    //roombook roomtype
    $chartroom1 = "SELECT * FROM roombook WHERE RoomType='Budget Room'";
    $chartroom1re = mysqli_query($conn, $chartroom1);
    $chartroom1row = mysqli_num_rows($chartroom1re);

    $chartroom2 = "SELECT * FROM roombook WHERE RoomType='Smart Room'";
    $chartroom2re = mysqli_query($conn, $chartroom2);
    $chartroom2row = mysqli_num_rows($chartroom2re);

    $chartroom3 = "SELECT * FROM roombook WHERE RoomType='Junior Suite'";
    $chartroom3re = mysqli_query($conn, $chartroom3);
    $chartroom3row = mysqli_num_rows($chartroom3re);

    $chartroom4 = "SELECT * FROM roombook WHERE RoomType='Single Room'";
    $chartroom4re = mysqli_query($conn, $chartroom4);
    $chartroom4row = mysqli_num_rows($chartroom4re);
?>
<!-- moriss profit -->
<?php 	
					$query = "SELECT * FROM payment";
          $result = mysqli_query($conn, $query);
          $chart_data = '';
          $tot = 0;
          
          while ($row = mysqli_fetch_array($result)) {
              $profit = $row["finaltotal"]; // Calculate 10% of finaltotal
              $chart_data .= "{ date:'" . $row["cout"] . "', profit:" . $profit . "}, ";
              $tot += $profit;
          }
          
          $chart_data = substr($chart_data, 0, -2);
          
				
?>
<?php
// Assuming you have a database connection in $conn

// For "Smart Room"
$roomQuery = "SELECT COUNT(*) AS total FROM roombook WHERE RoomType='Smart Room' AND stat IN ('confirmed', 'Checked-In')";
$result = mysqli_query($conn, $roomQuery);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $roombookrow = $row['total']; // This will give you the count of "Smart Room" bookings
} else {
    // Handle query error
    $roombookrow = 0; // or other appropriate default value
}

$roomrow = 13; // Total room limit

// For "Budget Room"
$roomQuery = "SELECT COUNT(*) AS total FROM roombook WHERE RoomType='Budget Room' AND stat IN ('confirmed', 'Checked-In')";
$result = mysqli_query($conn, $roomQuery);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $budgetRoomCount = $row['total']; // This will give you the count of "Budget Room" bookings
} else {
    // Handle query error
    $budgetRoomCount = 0; // or other appropriate default value
}

$roomrow = 13; // Total room limit

// For "Junior Suite"
$roomQuery = "SELECT COUNT(*) AS total FROM roombook WHERE RoomType='Junior Suite' AND stat IN ('confirmed', 'Checked-In')";
$result = mysqli_query($conn, $roomQuery);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $juniorSuiteCount = $row['total']; // This will give you the count of "Junior Suite" bookings
} else {
    // Handle query error
    $juniorSuiteCount = 0; // or other appropriate default value
}

$roomrow = 13; // Total room limit
?>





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

    <title>Kingsman - Admin </title>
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
            <span style="font-size: 1.5rem;">Rooms</span>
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
  <!-- Offcanvas Sidebar -->
<div class="container-fluid">
    <!-- Data Box for Room Bookings -->
    <div class="row gy-3">
        <!-- Budget Room -->
        <div class="col-12 col-md-4">
            <div class="box roombookbox text-center p-3 border rounded bg-light">
                <h2>Budget Room</h2>
                <h1><?php echo $budgetRoomCount ?> / <?php echo $roomrow ?></h1>
            </div>
        </div>
        <!-- Smart Room -->
        <div class="col-12 col-md-4">
            <div class="box roombookbox text-center p-3 border rounded bg-light">
                <h2>Smart Room</h2>
                <h1><?php echo $roombookrow . ' / ' . $roomrow; ?></h1>
            </div>
        </div>
        <!-- Junior Suite -->
        <div class="col-12 col-md-4">
            <div class="box roombookbox text-center p-3 border rounded bg-light">
                <h2>Junior Suite</h2>
                <h1><?php echo $juniorSuiteCount . ' / ' . $roomrow; ?></h1>
            </div>
        </div>
    </div>

    <!-- Data Box for Profit -->
    <div class="row gy-3 mt-4">
        <!-- Profit -->
        <div class="col-12 col-md-6">
            <div class="box profitbox text-center p-3 border rounded bg-light">
                <h2>Profit</h2>
                <h1><span>&#8369</span><?php  $sql = "SELECT * FROM roombook";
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
        <!-- Profit Chart -->
        <div class="col-12 col-md-6 d-flex justify-content-center">
            <div class="profitchart border rounded bg-light p-3">
                <div id="profitchart" class="w-100 h-100"></div>
                <h3 class="text-center mt-3">Profit</h3>
            </div>
        </div>
    </div>
</div>

</body>



<script>
        const labels = [
          'Budget Room',
          'Smart Room',
          'Junior Suite',
        ];
      
        const data = {
          labels: labels,
          datasets: [{
            label: 'My First dataset',
            backgroundColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(153, 102, 255, 1)',
            ],
            borderColor: 'black',
            data: [<?php echo $chartroom1row ?>,<?php echo $chartroom2row ?>,<?php echo $chartroom3row ?>,<?php echo $chartroom4row ?>],
          }]
        };
  
        const doughnutchart = {
          type: 'doughnut',
          data: data,
          options: {}
        };
        
      const myChart = new Chart(
      document.getElementById('bookroomchart'),
      doughnutchart);
</script>

<script>
Morris.Bar({
 element : 'profitchart',
 data:[<?php echo $chart_data;?>],
 xkey:'date',
 ykeys:['profit'],
 labels:['Profit'],
 hideHover:'auto',
 stacked:true,
 barColors:[
  'rgba(153, 102, 255, 1)',
 ]
});
</script>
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
<script src="./javascript/script.js"></script>

</html>
