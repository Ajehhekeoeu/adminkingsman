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
    <title>Kingsman</title>
    <!-- boot -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <!-- css for table and search bar -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
    <!-- DataTables Buttons CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="css/roombook.css">
   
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

<div class="roombooktable table-responsive-xl" style="overflow: scroll; max-height: 10px;">
<form method="GET" action="" class="mb-3">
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
            <a href="payment.php" class="btn btn-secondary w-100">Reset</a>
        </div>
    </div>
</form>
<table class="table table-bordered" id="table-data" style="width: 100%;">
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Room Type</th>
            <th>Hours Rate</th>
            <th>No of Days</th>
            <th>Date</th>
            <th>Remaining Balance</th>
            <th>Total Bill</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
    // Initialize filter variables
    $filterType = isset($_GET['filter_type']) ? $_GET['filter_type'] : 'all';
    $whereClause = '';

    // Build the WHERE clause based on filter type
    if ($filterType == 'daily' && isset($_GET['date_book']) && !empty($_GET['date_book'])) {
        $dateFilter = $_GET['date_book'];
        $whereClause = " WHERE DATE(Date_Book) = '$dateFilter'";
    } elseif ($filterType == 'weekly' && isset($_GET['week_book']) && !empty($_GET['week_book'])) {
        // Week format: 2025-W01
        $weekFilter = $_GET['week_book'];
        list($year, $week) = explode('-W', $weekFilter);
        $whereClause = " WHERE YEAR(Date_Book) = '$year' AND WEEK(Date_Book, 1) = '$week'";
    } elseif ($filterType == 'monthly' && isset($_GET['month_book']) && !empty($_GET['month_book'])) {
        // Month format: 2025-01
        $monthFilter = $_GET['month_book'];
        list($year, $month) = explode('-', $monthFilter);
        $whereClause = " WHERE YEAR(Date_Book) = '$year' AND MONTH(Date_Book) = '$month'";
    } elseif ($filterType == 'yearly' && isset($_GET['year_book']) && !empty($_GET['year_book'])) {
        $yearFilter = $_GET['year_book'];
        $whereClause = " WHERE YEAR(Date_Book) = '$yearFilter'";
    } elseif ($filterType == 'custom' && isset($_GET['start_date']) && isset($_GET['end_date']) && !empty($_GET['start_date']) && !empty($_GET['end_date'])) {
        $startDate = $_GET['start_date'];
        $endDate = $_GET['end_date'];
        $whereClause = " WHERE DATE(Date_Book) BETWEEN '$startDate' AND '$endDate'";
    }

    // Construct the SQL query
    $sql = "SELECT * FROM roombook" . $whereClause;
    
    $result = $conn->query($sql);
    $totalBill = 0;  // Variable to store the total bill

    while ($res = $result->fetch_assoc()) {
        // Add each row's total to the $totalBill variable
        $totalBill += $res['Totals'];
    ?>
        <tr>
            <td><?php echo $res['id']; ?></td>
            <td><?php echo $res['Fname']; ?></td>
            <td><?php echo $res['RoomType']; ?></td>
            <td><?php echo $res['Totals']; ?></td>
            <td><?php echo $res['nodays']; ?></td>
            <td><?php echo date("F j, Y", strtotime($res['Date_Book'])); ?></td>
            <td><?php echo number_format($res['Balance'], 2); ?></td>
            <td><?php echo number_format($res['Totals'], 2); ?></td>
            <td>
                <a href="receipt.php?id=<?php echo $res['id']; ?>" class="btn btn-sm btn-primary" target="">
                    <i class="bi bi-receipt"></i> Receipt
                </a>
            </td>
        </tr>
    <?php
    }
    ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="7" class="text-right"><strong>Total:</strong></td>
            <td><strong><?php echo number_format($totalBill, 2); ?></strong></td>
            <td></td>
        </tr>
    </tfoot>
</table>
    </div>
</body>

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

    // Search bar logic using JS
    const searchFun = () => {
        let filter = document.getElementById('search_bar').value.toUpperCase();
        let myTable = document.getElementById("table-data");
        let tr = myTable.getElementsByTagName('tr');

        for (var i = 0; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName('td')[1];
            if (td) {
                let textvalue = td.textContent || td.innerHTML;

                if (textvalue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
</script>

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script>
    $(document).ready(function() {
        $('#table-data').DataTable({
            "paging": true,
            "searching": true,
            "order": [[ 0, "desc" ]], // Sort by ID column
            "dom": 'Bfrtip', // Define the placement of buttons
            "buttons": [
                'excel', 'pdf', 'print' // Buttons to add
            ]
        });
    });
</script>

</html>
