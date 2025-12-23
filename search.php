<?php require_once 'config.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $from = $conn->real_escape_string($_GET['from']);
    $to = $conn->real_escape_string($_GET['to']);
    $date = $conn->real_escape_string($_GET['date']);
    $seats = (int)$_GET['seats'];
    
    // Convert date to datetime format for comparison
    $start_date = $date . ' 00:00:00';
    
    $sql = "SELECT * FROM buses 
            WHERE from_location LIKE '%$from%' 
            AND to_location LIKE '%$to%' 
            AND departure_time > '$start_date'
            AND available_seats >= $seats
            ORDER BY departure_time";
    
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Buses</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Available Buses</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="booking.php">Book Tickets</a>
                <a href="my-bookings.php">My Bookings</a>
                <a href="admin/login.php">Admin Login</a>
            </nav>
        </header>
        
        <main>
            <div class="available-buses">
                <h2>Buses from <?php echo htmlspecialchars($from); ?> to <?php echo htmlspecialchars($to); ?> on <?php echo date('d M Y', strtotime($date)); ?></h2>
                
                <?php if ($result->num_rows > 0): ?>
                    <table>
                        <tr>
                            <th>Bus Number</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Available Seats</th>
                            <th>Action</th>
                        </tr>
                        
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['bus_number']); ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($row['departure_time'])); ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($row['arrival_time'])); ?></td>
                                <td><?php echo $row['available_seats']; ?></td>
                                <td>
                                    <button class="book-btn" onclick="showBookingForm(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['bus_number']); ?>')">
                                        Book Now
                                    </button>
                                </td>
                            </tr>
                            
                            <!-- Hidden booking form for each bus -->
                            <tr id="booking-form-<?php echo $row['id']; ?>" class="booking-form-row" style="display: none;">
                                <td colspan="5">
                                    <form action="process-booking.php" method="POST">
                                        <input type="hidden" name="bus_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="seats" value="<?php echo $seats; ?>">
                                        
                                        <div class="form-group">
                                            <label for="name-<?php echo $row['id']; ?>">Full Name</label>
                                            <input type="text" id="name-<?php echo $row['id']; ?>" name="name" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="mobile-<?php echo $row['id']; ?>">Mobile Number</label>
                                            <input type="tel" id="mobile-<?php echo $row['id']; ?>" name="mobile" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="address-<?php echo $row['id']; ?>">Address</label>
                                            <textarea id="address-<?php echo $row['id']; ?>" name="address" required></textarea>
                                        </div>
                                        
                                        <button type="submit">Confirm Booking</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <p>No buses found matching your criteria.</p>
                <?php endif; ?>
            </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> GoBus.in</p>
        </footer>
    </div>
    
    <script>
        function showBookingForm(busId, busNumber) {
            // Hide all booking forms first
            document.querySelectorAll('.booking-form-row').forEach(form => {
                form.style.display = 'none';
            });
            
            // Show the selected booking form
            const form = document.getElementById('booking-form-' + busId);
            form.style.display = 'table-row';
            
            // Scroll to the form
            form.scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>