<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoBus.in</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Your Journey Begins Here..!</h1>
         <p style="text-align:center;">skip the queue, catch the bus in GoBus.</p>
            <nav>
                <a href="index.php">Home</a>
                <a href="booking.php">Book Tickets</a>
                <a href="my-bookings.php">My Bookings</a>
                <a href="cancel-booking.php">Cancel Booking</a>
                <a href="admin/login.php">Admin Login</a>
            </nav>
        </header>
        
        <main>
            <div class="hero">
                <h2>Book Your Bus Tickets Online</h2>
                <p>Find and book tickets to your favorite destinations</p>
                <a href="booking.php" class="btn">Book Now</a>
            </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> GoBus.in</p>
        </footer>
    </div>
</body>
</html>