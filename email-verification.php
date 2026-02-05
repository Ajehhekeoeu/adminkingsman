<?php
include 'config.php';

// Get the email from the query string if it exists
$email = isset($_GET["email"]) ? $_GET["email"] : '';

// Check if the form is submitted
if (isset($_POST["verify_email"])) {
    $email = $_POST["email"];
    $verification_code = $_POST["verification_code"];

    // Connect to the database
    $conn = mysqli_connect("localhost", "root", "", "bluebirdhotel");

    // Mark email as verified
    $sql = "UPDATE users SET email_verified_at = NOW() WHERE email = '" . $email . "' AND verification_code = '" . $verification_code . "'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_affected_rows($conn) == 0) {
        die("Verification code failed.");
    }

    echo "<p>You can login now.</p>";
    exit();
}
?>

<!-- Verification Form -->
<form method="POST">
    <!-- Hidden input to carry the email -->
    <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>" />
    <input type="text" name="verification_code" placeholder="Enter verification code" required />
    <input type="submit" name="verify_email" value="Verify Email">
</form>
