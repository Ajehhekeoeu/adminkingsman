<?php
session_start();
include 'config.php';

if (!isset($_POST['id'])) {
    $_SESSION['error'] = "Invalid access.";
    header("Location: checkout.php");
    exit();
}

$id = $_POST['id'];

$sql = "SELECT * FROM roombook WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    $_SESSION['error'] = "Booking not found.";
    header("Location: checkout.php");
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Extend Stay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            width: 50;
            padding: 10px;
           margin: 0px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        .form-label {
            font-weight: 500;
        }
        .form-control{
            width: 100%;
        }
        .container{
            justify-items: center;
            border: 5px solid black;
            padding: 10px;
            width: 30%;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Extend Stay for <?php echo htmlspecialchars($row['Fname']); ?></h2>
    <form method="POST" action="extend_save.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="hidden" name="room_type" value="<?php echo $row['RoomType']; ?>">
    <input type="hidden" name="cin" value="<?php echo $row['cin']; ?>">
    <input type="hidden" name="cout" value="<?php echo $row['cout']; ?>">
    <input type="hidden" name="cot" value="<?php echo $row['cot']; ?>">
    <input type="hidden" name="totals" value="<?php echo $row['Totals']; ?>">

    <div class="mb-3">
        <label for="new_checkout_time" class="form-label">Extend Hours (Max: 3)</label>
        <input type="number" class="form-control" id="new_checkout_time" name="new_checkout_time" min="1" max="3" required>
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Total Price</label>
        <input type="text" class="form-control" id="price" name="price" readonly>
    </div>

    <script>
        const extendInput = document.getElementById('new_checkout_time');
        const priceInput = document.getElementById('price');
        const roomType = '<?php echo $row['RoomType']; ?>';

        // Hourly rates based on room type
        const ratePerHour = {
            'Budget Room': 100,
            'Smart Room': 100,
            'Junior Suite': 100,
            'single room': 100,
            'VIP Room': 100,
            'Gues Room': 100
        };

        extendInput.addEventListener('input', () => {
            let hours = parseInt(extendInput.value) || 0;
            if (hours > 3) hours = 3;
            if (hours < 1) hours = 0;

            const rate = ratePerHour[roomType] || 0;
            const totalPrice = rate * hours;

            priceInput.value = totalPrice;
        });
    </script>
    <button type="submit" class="btn btn-success">Extend Stay</button>
    <a href="checkout.php" class="btn btn-secondary">Cancel</a>
</form>
<?php
?>
</div>
</body>
</html>
