<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket bookings</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Bus Ticket Booking</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="booking.php">Book Tickets</a>
                <a href="my-bookings.php">My Bookings</a>
                <a href="admin/login.php">Admin Login</a>
            </nav>
        </header>
        
        <main>
            <div class="booking-form">
                <h2>Search Buses</h2>
                <form action="search.php" method="GET">
                    <div class="form-group">
                        <label for="from_location">From</label>
                        <input type="text" id="from_location" name="from" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="to_location">To</label>
                        <input type="text" id="to_location" name="to" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="seats">Seats Required</label>
                        <input type="number" id="seats" name="seats" min="1" required>
                    </div>
                    
                    <button type="submit">Search Buses</button>
                </form>
            </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?>GoBus.in </p>
        </footer>
    </div>
</body>
</html>