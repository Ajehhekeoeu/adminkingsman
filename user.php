<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users</title>
    <!-- Include DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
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
    <!-- Navbar -->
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
<div class="container mx-auto mt-5">
    <h2 class="text-center text-2xl font-bold">Registered Users</h2>
    <table id="usersTable" class="min-w-full bg-white display">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="w-1/5 px-4 py-2">First Name</th>
                <th class="w-1/5 px-4 py-2">Middle Name</th>
                <th class="w-1/5 px-4 py-2">Last Name</th>
                <th class="w-1/5 px-4 py-2">Email</th>
                <th class="w-1/5 px-4 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Fetching data from the database
        $result = $conn->query("SELECT Fname, mname, lname, Email, status FROM signup");

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td class='border px-4 py-2'>" . htmlspecialchars($row["Fname"]) . "</td>";
                echo "<td class='border px-4 py-2'>" . htmlspecialchars($row["mname"]) . "</td>";
                echo "<td class='border px-4 py-2'>" . htmlspecialchars($row["lname"]) . "</td>";
                echo "<td class='border px-4 py-2'>" . htmlspecialchars($row["Email"]) . "</td>";
                echo "<td class='border px-4 py-2'>";
                
                // Block/Unblock Button Logic
                if ($row["status"] == 0) {
                    // If user is unblocked, show Block button
                    echo "<form method='POST' action='block_unblock_user.php'>";
                    echo "<input type='hidden' name='email' value='" . htmlspecialchars($row["Email"]) . "'>";
                    echo "<button type='submit' name='action' value='block' class='bg-red-500 text-white px-4 py-2 rounded'>Block</button>";
                    echo "</form>";
                } else {
                    // If user is blocked, show Unblock button
                    echo "<form method='POST' action='block_unblock_user.php'>";
                    echo "<input type='hidden' name='email' value='" . htmlspecialchars($row["Email"]) . "'>";
                    echo "<button type='submit' name='action' value='unblock' class='bg-green-500 text-white px-4 py-2 rounded'>Unblock</button>";
                    echo "</form>";
                }

                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='text-center py-4'>No registered users</td></tr>";
        }
        $conn->close();
        ?>
        </tbody>
    </table>
</div>

<!-- Include jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<style>
    /* Back to top button */
    #backToTop {
        display: none;
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 99;
        border: none;
        outline: none;
        background-color: #4a5568;
        color: white;
        cursor: pointer;
        padding: 12px 15px;
        border-radius: 50%;
        font-size: 18px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }

    #backToTop:hover {
        background-color: #2d3748;
        transform: translateY(-3px);
    }

    /* Smooth scrolling for anchor links */
    html {
        scroll-behavior: smooth;
    }
</style>
<script>
    // Initialize DataTables
    $(document).ready(function() {
        $('#usersTable').DataTable({
            "scrollX": true,
            "scrollY": "60vh",
            "scrollCollapse": true,
            "paging": true
        });

        // Back to top button
        var backToTopButton = $('<button id="backToTop" title="Go to top">↑</button>');
        $('body').append(backToTopButton);

        // Show/hide button based on scroll position
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                backToTopButton.fadeIn();
            } else {
                backToTopButton.fadeOut();
            }
        });

        // Scroll to top when button is clicked
        backToTopButton.click(function() {
            $('html, body').animate({scrollTop: 0}, 800);
            return false;
        });

        // Smooth scroll for anchor links
        $('a[href^="#"]').on('click', function(e) {
            var target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 20
                }, 800);
            }
        });
    });
</script>
</body>
</html>
