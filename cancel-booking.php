<?php require_once 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Booking</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <header>
            <h1>Cancel Booking</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="booking.php">Book Tickets</a>
                <a href="my-bookings.php">My Bookings</a>
                <a href="cancel-booking.php">Cancel Booking</a>
                <a href="admin/login.php">Admin Login</a>
            </nav>
        </header>

        <main>
            <div class="cancel-booking-form">
                <h2>Enter your booking details to cancel</h2>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert success">
                        <p>Your booking has been successfully cancelled.</p>
                    </div>
                <?php elseif (isset($_GET['error'])): ?>
                    <div class="alert error">
                        <p>
                            <?php
                            if ($_GET['error'] == 1) {
                                echo "Error processing cancellation. Please try again.";
                            } elseif ($_GET['error'] == 2) {
                                echo "No booking found with the provided details. Please check your ticket number and mobile number.";
                            }
                            ?>
                        </p>
                    </div>
                <?php endif; ?>
                <form action="process-cancellation.php" method="POST" onsubmit="return confirmCancellation()">
                    <div class="form-group">
                        <label for="ticketno">Ticket Number</label>
                        <input type="text" id="ticketno" name="ticketno" required>
                    </div>

                    <div class="form-group">
                        <label for="mobile">Mobile Number</label>
                        <input type="tel" id="mobile" name="mobile" required>
                    </div>

                    <button type="submit" class="cancel-btn">Cancel Booking</button>
                </form>
            </div>
        </main>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> GoBus.in</p>
        </footer>
    </div>

    <script>
        function confirmCancellation() {
            return confirm('Are you sure you want to cancel this booking? This action cannot be undone.');
        }
    </script>
</body>

</html>