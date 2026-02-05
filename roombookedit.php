<?php
include 'config.php';

// Fetch room data
$id = $_GET['id'];

$sql = "SELECT * FROM roombook WHERE id = '$id'";
$re = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_array($re)) {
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
    $stat = $row['stat'];
}

if (isset($_POST['guestdetailedit'])) {
    $EditFname = $_POST['Fname'];
    $EditEmail = $_POST['Email'];
    $EditPhone = $_POST['Phone'];
    $EditRoomType = $_POST['RoomType'];
    $EditNoofRoom = $_POST['NoofRoom'];
    $EditMeal = $_POST['Meal'];
    $Editcin = $_POST['cin'];
    $Editcit = $_POST['cit'];
    $Editcout = $_POST['cout'];
    $Editcot = $_POST['cot'];

    // Update query
    $update_sql = "UPDATE roombook SET 
        Fname = '$EditFname', 
        Email = '$EditEmail', 
        Phone = '$EditPhone', 
        RoomType = '$EditRoomType', 
        NoofRoom = '$EditNoofRoom', 
        Meal = '$EditMeal', 
        cin = '$Editcin',
        cit = '$Editcit', 
        cout = '$Editcout',
        cot = '$Editcot',  
        nodays = DATEDIFF('$Editcout', '$Editcin') 
        WHERE id = '$id'";
    
    // Execute the query
    if (mysqli_query($conn, $update_sql)) {
        echo "<script>
                alert('Reservation updated successfully');
                window.location.href = './roombook.php';
              </script>";
    } else {
        echo "<script>alert('Failed to update reservation');</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- boot -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- fontowesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- sweet alert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="./css/roombook.css">
    <style>
        #editpanel{
            position : fixed;
            z-index: 1000;
            height: 100%;
            width: 100%;
            display: flex;
            justify-content: center;
            /* align-items: center; */
            background-color: #00000079;
        }
        #editpanel .guestdetailpanelform{
            height: 620px;
            width: 1170px;
            background-color: #ccdff4;
            border-radius: 10px;  
            /* temp */
            position: relative;
            top: 20px;
            animation: guestinfoform .3s ease;
        }

    </style>
    <title>Document</title>
</head>
<body>
    <div id="editpanel">
        <form method="POST" class="guestdetailpanelform">
            <div class="head">
                <h3>EDIT RESERVATION</h3>
                <a href="./roombook.php"><i class="fa-solid fa-circle-xmark"></i></a>
            </div>
            <div class="middle">
                <div class="guestinfo">
                    <input type="text" name="Fname" placeholder="Enter Full name" value="<?php echo $Fname ?>">
                    <input type="email" name="Email" placeholder="Enter Email" value="<?php echo $Email ?>">

                    <input type="text" name="Phone" placeholder="Enter Phoneno"  value="<?php echo $Phone ?>">
                    <div class="timesection">
    <span>
        <label for="checkin_time">Check-In Time</label>
        <input name="cit" type="time" style="width: 130px;">
    </span>
    <span>
        <label for="checkout_time">Check-Out Time</label>
        <input name="cot" type="time" style="width: 130px;">
    </span>
</div>
                </div>

                <div class="line"></div>

                <div class="reservationinfo">
                    <select name="RoomType" class="selectinput">
    <option value="" selected>Type Of Room</option>
    <option value="Budget Room">Budget Room</option>
    <option value="Smart Room">Smart Room</option>
    <option value="Junior Suite">Junior Suite</option>
</select>

<select name="NoofRoom" class="selectinput">
    <option value="" selected>Room Number</option>
    <!-- Room numbers will be dynamically populated here -->
</select>

<?php
// Fetch unavailable rooms based on confirmed bookings, grouped by room type
$unavailableRooms = [
    'Budget Room' => [],
    'Smart Room' => [],
    'Junior Suite' => []
];

// Fetch unavailable rooms from the database
$roombooktablesql = "SELECT * FROM roombook WHERE stat = 'Confirm'";
$roombookresult = mysqli_query($conn, $roombooktablesql);

while ($res = mysqli_fetch_array($roombookresult)) {
    $roomType = $res['RoomType'];
    $roomNumber = (int)$res['NoofRoom'];
    if (isset($unavailableRooms[$roomType])) {
        $unavailableRooms[$roomType][] = $roomNumber;
    }
}
?>
                   
                   
                    <select name="Meal" class="selectinput">
						<option value selected >Meal</option>
                        <option value="Room only">Room only</option>
                        <option value="Breakfast">Breakfast</option>
						<option value="Half Board">Half Board</option>
						<option value="Full Board">Full Board</option>
					</select>
                    <div class="datesection">
    <span>
        <label for="cin">Check-In</label>
        <input name="cin" type="date" min="<?= date('Y-m-d'); ?>">
    </span>
    <span>
        <label for="cout">Check-Out</label>
        <input name="cout" type="date" min="<?= date('Y-m-d'); ?>">
    </span>
</div>
                </div>
            </div>
            <div class="footer">
                <button class="btn btn-success" name="guestdetailedit">Edit</button>
            </div>
        </form>
    </div>
</body>
<script>
// Available rooms for each room type
const availableRooms = {
    'Smart Room': [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13],
    'Budget Room': [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13],
    'Junior Suite': [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13]
};

// Fetch unavailable rooms from PHP
const unavailableRooms = <?php echo json_encode($unavailableRooms); ?>;
console.log("Unavailable Rooms by Type:", unavailableRooms);

// Function to update room number dropdown based on selected room type
function updateRoomNumbers(roomType) {
    const roomNumberSelect = document.querySelector('select[name="NoofRoom"]');
    roomNumberSelect.innerHTML = '<option value="" selected>Room Number</option>';

    if (roomType && availableRooms[roomType]) {
        const rooms = availableRooms[roomType];
        const unavailable = unavailableRooms[roomType] || [];

        // Add room numbers dynamically, disabling unavailable rooms
        rooms.forEach(roomNumber => {
            const isUnavailable = unavailable.includes(roomNumber);
            const option = document.createElement('option');
            option.value = roomNumber;
            option.textContent = `Room ${roomNumber}`;
            if (isUnavailable) {
                option.disabled = true; // Disable option if room is unavailable
            }
            roomNumberSelect.appendChild(option);
        });
    }
}

// Event listener for room type selection
document.querySelector('select[name="RoomType"]').addEventListener('change', function() {
    const roomType = this.value;
    updateRoomNumbers(roomType);
});

// Initialize the dropdown when the page loads
document.addEventListener('DOMContentLoaded', function() {
    document.querySelector('select[name="RoomType"]').dispatchEvent(new Event('change'));
});
</script>
</html>