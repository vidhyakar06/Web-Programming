<?php
// ====== START PHP LOGIC ======
session_start();

// Define total seats available
$totalSeats = 50;

// Initialize available seats in session
if (!isset($_SESSION['availableSeats'])) {
    $_SESSION['availableSeats'] = $totalSeats;
}

$bookingStatus = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $from = htmlspecialchars($_POST['from']);
    $to = htmlspecialchars($_POST['to']);
    $seats = (int)$_POST['seats'];

    // Validate and process booking
    if ($seats <= 0) {
        $bookingStatus = "<p style='color:red;'>Please enter a valid number of tickets.</p>";
    } elseif ($seats > $_SESSION['availableSeats']) {
        $bookingStatus = "<p style='color:red;'>Only {$_SESSION['availableSeats']} seats available.</p>";
    } else {
        $_SESSION['availableSeats'] -= $seats;
        $bookingStatus = "
            <h3 style='color:green;'>Ticket Booking Successful!</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>From:</strong> $from</p>
            <p><strong>To:</strong> $to</p>
            <p><strong>Seats Booked:</strong> $seats</p>
            <p><strong>Remaining Seats:</strong> {$_SESSION['availableSeats']}</p>
        ";
    }
}
?>
<!-- ====== END PHP LOGIC ====== -->

<!DOCTYPE html>
<html>
<head>
    <title>PHP Ticket Booking Webpage</title>
</head>
<body>
    <h2>Bus Ticket Booking Form</h2>

    <form method="post" action="">
        <label for="name">Name:</label><br>
        <input type="text" name="name" id="name" required><br><br>

        <label for="from">From:</label><br>
        <input type="text" name="from" id="from" required><br><br>

        <label for="to">To:</label><br>
        <input type="text" name="to" id="to" required><br><br>

        <label for="seats">Number of Tickets:</label><br>
        <input type="number" name="seats" id="seats" min="1" required><br><br>

        <input type="submit" value="Book Ticket">
    </form>

    <hr>

    <p><strong>Available Seats:</strong> <?php echo $_SESSION['availableSeats']; ?> / <?php echo $totalSeats; ?></p>

    <?php
    // Display booking result
    if (!empty($bookingStatus)) {
        echo "<div style='border:1px solid #ccc; padding:10px;'>$bookingStatus</div>";
    }
    ?>
</body>
</html>
