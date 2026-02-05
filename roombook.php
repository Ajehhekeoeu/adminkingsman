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

    <!-- Bootstrap -->

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

   <title>Kingsman</title>

   <style>

    /* Dropdown styling */

    .dropdown {

        position: relative;

        display: inline-block;

    }



    .dropdown-button {

        background-color: #007bff;

        color: white;

        padding: 10px 20px;

        border: none;

        border-radius: 5px;

        cursor: pointer;

        font-size: 1rem;

    }



    .dropdown-button:focus {

        outline: none;

    }



    .dropdown-content {

        display: none;

        position: absolute;

        background-color: #f9f9f9;

        min-width: 250px;

        box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);

        z-index: 1;

        border-radius: 5px;

        overflow: hidden;

    }



   



    .dropdown-content li {

        list-style: none;

        padding: 10px 20px;

        border-bottom: 1px solid #ddd;

    }



    .dropdown-content li:last-child {

        border-bottom: none;

    }



    .dropdown-content li a,

    .dropdown-content li button {

        text-decoration: none;

        color: black;

        display: block;

        width: 100%;

        background: none;

        border: none;

        text-align: left;

        padding: 5px 0;

        font-size: 1rem;

        cursor: pointer;

    }



    .dropdown.show .dropdown-content {

        display: block;

    }

</style>

</style>

    <!-- FontAwesome -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Sweet Alert -->

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <link rel="stylesheet" href="css/roombook.css">

    <!-- DataTables CSS -->

    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">

    <!-- DataTables Buttons CSS -->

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

    <!-- Include Bootstrap CSS and JS -->

    

   <style>

    /* Optionally, scale the SVG itself */

.navbar-toggler .icon svg {

    width: 30px;  /* Make the SVG scale to fill the container */

    height: 30px; /* Make the SVG scale to fill the container */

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

    <div class="roombooktable table-responsive-xl">

    <?php

    $roombooktablesql = "SELECT * FROM roombook WHERE stat = 'Pending'";

    $roombookresult = mysqli_query($conn, $roombooktablesql);

    ?>

    <table class="table table-bordered" id="table-data">

        <thead>

            <tr>

                <th scope="col">Id</th>

                <th scope="col">Receipt</th>

                <th scope="col">Name</th>

                <th scope="col">Email</th>

                <th scope="col">Room Number</th>

                <th scope="col">Room Type</th>

                <th scope="col">Extra Heads</th>

                <th scope="col">Balance</th>

                <th scope="col">Status</th>

                <th scope="col" class="action">Action</th>

            </tr>

        </thead>

        <tbody>

            <?php while ($res = mysqli_fetch_array($roombookresult)) { ?>

                <tr>

                    <td><?php echo $res['id'] ?></td>

                    <td>

                        <img src="data:image/jpeg;base64,<?php echo base64_encode($res['gcashReceipt']); ?>" 

                            alt="Image" class="cimg" 

                            data-bs-toggle="modal" data-bs-target="#imageModal">

                    </td>

                    <td><?php echo $res['Fname'] ?></td>

                    <td><?php echo $res['Email'] ?></td>

                    <td><?php echo $res['NoofRoom'] ?></td>

                    <td><?php echo $res['RoomType'] ?></td>

                    <td><?php echo $res['extra'] ?></td>

                    <td><?php echo $res['Balance'] ?></td>

                    <td style="

                        display: inline-flex; 

                        align-items: center; 

                        justify-content: center; 

                        border-radius: 50px; 

                        text-align: center; 

                        vertical-align: middle; 

                        padding: 6px 12px;

                        font-size: 14px; 

                        font-weight: bold; 

                        height: 30px; /* Optional: control the height */

                        <?php 

                        // Set color coding based on status

                        if ($res['stat'] == 'Confirmed') {

                            echo 'background-color: green; color: white;';

                        } elseif ($res['stat'] == 'Cancelled') {

                            echo 'background-color: red; color: white;';

                        } elseif ($res['stat'] == 'Checked-In') {

                            echo 'background-color: blue; color: white;';

                        } elseif ($res['stat'] == 'Checked-Out') {

                            echo 'background-color: gray; color: white;';

                        } else {

                            echo 'background-color: yellow; color: black;'; // Pending status

                        }

                        ?>

                    ">

                        <?php 

                        echo (!in_array($res['stat'], ['Confirmed', 'Cancelled', 'Checked-In', 'Checked-Out'])) 

                            ? 'Pending' 

                            : $res['stat']; 

                        ?>

                    </td>



                    <td class="action">

                        <!-- Details Dropdown -->

                      

                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#detailsModal">More Details</button>



<!-- Modal Structure -->

<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">

    <div class="modal-dialog">

        <div class="modal-content">

            <!-- Modal Header -->

            <div class="modal-header">

                <h5 class="modal-title" id="detailsModalLabel">Booking Details</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <!-- Modal Body -->

            <div class="modal-body">

                <div><strong>Phone:</strong> <?php echo $res['Phone']; ?></div>

                <div><strong>Check-In Date:</strong> <?php echo $res['cin']; ?></div>

                <div><strong>Check-Out Date:</strong> <?php echo $res['cout']; ?></div>

                <hr>

                <?php if (in_array($res['stat'], ["Confirmed", "Cancelled", "Checked-In", "Checked-Out"])) { ?>

                    <div>

                        <a 

                            class="text-danger" 

                            href="roombookdelete.php?id=<?php echo $res['id']; ?>" 

                            onclick="return confirm('Are you sure you want to delete?');"

                        >

                            Delete

                        </a>

                    </div>

                <?php } else { ?>

                    <div>

                        <form method="POST" action="" onsubmit="return confirm('Update price?');">

                            <label for="total">Update Price</label>

                            <input type="hidden" name="id" value="<?php echo $res['id']; ?>">

                            <input type="number" name="total" class="form-control mb-2" required>

                            <button type="submit" name="update" class="btn btn-primary w-100">Update</button>

                        </form>

                    </div>

                    <div>

                        <form method="POST" action="" onsubmit="return confirm('Confirm booking?');">

                            <input type="hidden" name="id" value="<?php echo $res['id']; ?>">

                            <button type="submit" name="submit" 

                                    class="btn btn-success w-100" 

                                    <?php if ($res['is_update'] == 0) { echo "disabled"; } ?>>

                                Confirm

                            </button>

                        </form>

                    </div>

                   

                    <div>

                        <form method="POST" action="cancel.php" onsubmit="return confirm('Cancel booking?');">

                            <input type="hidden" name="id" value="<?php echo $res['id']; ?>">

                            <button type="submit" class="btn btn-warning w-100">Cancel</button>

                        </form>

                    </div>

                <?php } ?>

            </div>

            <!-- Modal Footer -->

            <div class="modal-footer">

                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

            </div>

        </div>

    </div>

</div>

                    </td>



                </tr>

                              <!-- Modal HTML -->

                            <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">

                                <div class="modal-dialog modal-dialog-centered">

                                    <div class="modal-content">

                                        <div class="modal-header">

                                            <h5 class="modal-title" id="imageModalLabel">Gcash Receipt</h5>

                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                                        </div>

                                        <div class="modal-body text-center">

                                            <!-- The full-size image will be dynamically set using JavaScript -->

                                            <img id="modalImage" src="" alt="Full-size Image" class="img-fluid">

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- JavaScript to Load Full-Size Image into Modal -->

                        <script>

                            document.querySelectorAll('.cimg').forEach(img => {

                                img.addEventListener('click', function () {

                                    const modalImage = document.getElementById('modalImage');

                                    modalImage.src = this.src; // Set the modal image source to the clicked image source

                                });

                            });

                        </script>

            <?php } ?>

        </tbody>

    </table>

</div>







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

                     // Buttons to add

                ]

            });

        });



        function adduseropen() {

            document.getElementById("guestdetailpanel").style.display = "block";

        }



        function adduserclose() {

            document.getElementById("guestdetailpanel").style.display = "none";

        }

    </script>

    <script>

        $(document).ready(function() {

            const loadTableData = () => {

                $.ajax({

                    url: 'fetch_table.php', // Fetch table rows from this endpoint

                    method: 'GET',

                    success: function(response) {

                        $('#table-body').html(response); // Update table body

                    },

                    error: function() {

                        console.error("Failed to load table data");

                    }

                });

            };



            loadTableData(); // Initial load

            setInterval(loadTableData, 5000); // Refresh every 5 seconds

        });

    </script>

   <script>

    function toggleDropdown() {

        const dropdown = document.querySelector('.dropdown');

        dropdown.classList.toggle('show');

    }



    // Close dropdown if clicked outside

    window.onclick = function(event) {

        const dropdown = document.querySelector('.dropdown');

        if (!event.target.matches('.dropdown-button')) {

            dropdown.classList.remove('show');

        }

    };

</script>

</body>





</html>

<?php



use PHPMailer\PHPMailer\PHPMailer;

use PHPMailer\PHPMailer\Exception;





if (isset($_POST['submit'])) {

    $id = $_POST['id'];



    // Fetch the booking details from the database

    $sql = "SELECT * FROM roombook WHERE id = '$id'";

    $re = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_array($re)) {

        $Fname = $row['Fname'];

        $Email = $row['Email'];

        $Phone = $row['Phone'];

        $RoomType = $row['RoomType'];

        $NoofRoom = $row['NoofRoom'];

        $cin = $row['cin'];

        $cit = $row['cit'];

        $cout = $row['cout'];

        $cot = $row['cot'];

        $noofday = $row['nodays'];

        $stat = $row['stat'];

        $timeDuration = $row['timeDuration'];

    }



    // If status is empty, update it to "Confirmed"

    if ($stat == "Pending") {

        $st = "Confirmed";

        $sql = "UPDATE roombook SET stat = '$st' WHERE id = '$id'";

        $result = mysqli_query($conn, $sql);



        if ($result) {

            require 'vendor/autoload.php';




            $mail = new PHPMailer(true);



            try {

                // Server settings

                $mail->isSMTP();

                $mail->Host = 'smtp.gmail.com';

                $mail->SMTPAuth = true;

                $mail->Username = 'jbinaraorobero@gmail.com';

                $mail->Password = 'avtn gtwc pxux xita'; // Use app password if 2FA is enabled

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

                $mail->Port = 587;



                $mail->setFrom('jbinaraorobero@gmail.com', 'Kingsman Hotel');

                $mail->addAddress($Email);



                // Email content

                $mail->isHTML(true);

                $mail->Subject = 'Kingsman Hotel Booking Confirmation';

                $mail->Body = "

                    <html>

                    <head>

                        <title>Kingsman Hotel</title>

                    </head>

                    <body>

                        <p>Dear $Fname,</p>

                        <p>We are pleased to inform you that your booking at Kingsman Hotel has been confirmed!</p>

                        <h2 style='color: #4CAF50;'>Booking Details:</h2>

                        <ul>

                            <li><strong>Room Type:</strong> $RoomType</li>

                            <li><strong>Check-in Date:</strong> $cin</li>

                            <li><strong>Check-out Date:</strong> $cout</li>

                            <li><strong>Number of Days:</strong> $noofday</li>

                        </ul>

                        <p>We look forward to hosting you. If you have any questions or special requests, feel free to contact us.</p>

                        <p>Thank you for choosing Kingsman Hotel!</p>

                        <p>Best regards,<br>Kingsman Hotel Team</p>

                    </body>

                    </html>

                ";



                // Send the email

                if ($mail->send()) {

                    echo "<script>

                            alert('Booking confirmed and email sent successfully.');

                            window.location.href = 'checkin.php'; // Refresh or redirect to the check-in page

                          </script>";

                } else {

                    echo "<script>

                            alert('Failed to send email.');

                            window.location.href = 'roombook.php'; // Redirect back to the booking page

                          </script>";

                }

            } catch (Exception $e) {

                echo "<script>

                        alert('Email sending failed. Please try again later.');

                        window.location.href = 'roombook.php'; // Redirect back to the booking page

                      </script>";

            }

        } else {

            echo "<script>

                    alert('Failed to update booking status.');

                    window.location.href = 'roombook.php'; // Redirect back to the booking page

                  </script>";

        }

    }

}







    if (isset($_POST['update'])) {

        $id = $_POST['id'];

        $total = $_POST['total'];

    

        // Retrieve data from database

        $sql = "SELECT * FROM roombook WHERE id = '$id'";

        $re = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_array($re)) {

            $Fname = $row['Fname'];

            $Email = $row['Email'];

            $Phone = $row['Phone'];

            $RoomType = $row['RoomType'];

            $NoofRoom = $row['NoofRoom'];


            $cin = $row['cin'];

            $cit = $row['cit'];

            $cout = $row['cout'];

            $cot = $row['cot'];

            $noofday = $row['nodays'];

            $stat = $row['stat'];

            $balance = $row['Balance'];

    

            // Calculate updated balance

            $update = $balance - $total;

        }

    

        // Update the database with the new balance

        $sql = "UPDATE roombook SET Balance = '$update', is_update = 1 WHERE id = '$id'";

        $result = mysqli_query($conn, $sql);

    

        if ($result) {

            require 'vendor/autoload.php';

    

            $mail = new PHPMailer(true);

    

            try {

                // Server settings

                $mail->isSMTP();

                $mail->Host = 'smtp.gmail.com';

                $mail->SMTPAuth = true;

                $mail->Username = 'jbinaraorobero@gmail.com';

                $mail->Password = 'avtn gtwc pxux xita'; // Use app password if 2FA is enabled

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

                $mail->Port = 587;

    

                $mail->setFrom('jbinaraorobero@gmail.com', 'Kingsman Hotel');

                $mail->addAddress($Email);

    

                // Email content

                $mail->isHTML(true);

                $mail->Subject = 'Kingsman Hotel Booking Balance Update';

                $mail->Body = "

                    <html>

                    <head>

                        <title>Kingsman Hotel</title>

                    </head>

                    <body>

                        <p>Dear $Fname,</p>

                        <p>We are writing to inform you that the balance of payment for your booking at Kingsman Hotel has been updated.</p>

                        <h2 style='color: #4CAF50;'>Updated Booking Details:</h2>

                        <ul>

                            <li><strong>Room Type:</strong> $RoomType</li>

                            <li><strong>Check-in Date:</strong> $cin</li>

                            <li><strong>Check-out Date:</strong> $cout</li>

                            <li><strong>Number of Days:</strong> $noofday</li>

                            <li><strong>Updated Balance:</strong> ₱" . number_format($update, 2) . "</li>

                        </ul>

                        <p>If you have any questions or require assistance, please do not hesitate to contact us.</p>

                        <p>Thank you for choosing Kingsman Hotel!</p>

                        <p>Best regards,<br>Kingsman Hotel Team</p>

                    </body>

                    </html>

                ";

    

                // Send the email

                if ($mail->send()) {

                    echo "<script>

                        alert('Updated successfully.');

                        window.location.href = 'roombook.php';

                    </script>";

                } else {

                    echo "<script>

                        alert('Update failed.');

                        window.location.href = 'roombook.php';

                    </script>";

                }

            } catch (Exception $e) {

                echo "<script>

                    alert('Update failed.');

                    window.location.href = 'roombook.php';

                </script>";

            }

        } else {

            echo "<script>

                alert('Database update failed.');

                window.location.href = 'roombook.php';

            </script>";

        }

    }

    ?>

    

