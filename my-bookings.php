<?php 
require_once 'config.php';

$bookings = [];
if (isset($_GET['mobile'])) {
    $mobile = $conn->real_escape_string($_GET['mobile']);
    $sql = "SELECT b.*, bs.bus_number, bs.from_location, bs.to_location, bs.departure_time, bs.arrival_time 
            FROM bookings b
            JOIN buses bs ON b.bus_id = bs.id
            WHERE b.passenger_mobile = '$mobile'
            ORDER BY bs.departure_time DESC";
    
    $result = $conn->query($sql);
    if ($result) {
        $bookings = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>My Bookings</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="booking.php">Book Tickets</a>
                <a href="my-bookings.php">My Bookings</a>
                <a href="cancel-booking.php">Cancel Booking</a>
                <a href="admin/login.php">Admin Login</a>
            </nav>
        </header>
        
        <main>
            <div class="my-bookings">
                <h2>View Your Bookings</h2>
                
                <form method="GET" class="mobile-search">
                    <div class="form-group">
                        <label for="mobile">Enter Your Mobile Number</label>
                        <input type="tel" id="mobile" name="mobile" required 
                               value="<?php echo isset($_GET['mobile']) ? htmlspecialchars($_GET['mobile']) : ''; ?>">
                    </div>
                    <button type="submit">Search Bookings</button>
                </form>
                
                <?php if (!empty($bookings)): ?>
                    <table>
                        <tr>
                            <th>Ticket No</th>
                            <th>Bus Number</th>
                            <th>Route</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Passenger</th>
                            <th>Mobile</th>
                        </tr>
                        
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['ticketno']); ?></td>
                                <td><?php echo htmlspecialchars($booking['bus_number']); ?></td>
                                <td><?php echo htmlspecialchars($booking['from_location']) . ' to ' . htmlspecialchars($booking['to_location']); ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($booking['departure_time'])); ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($booking['arrival_time'])); ?></td>
                                <td><?php echo htmlspecialchars($booking['passenger_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['passenger_mobile']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php elseif (isset($_GET['mobile'])): ?>
                    <p>No bookings found for this mobile number.</p>
                <?php endif; ?>
            </div>
        </main>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> GoBus.in</p>
        </footer>
    </div>
</body>
</html>