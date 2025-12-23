<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ticketno = $conn->real_escape_string($_POST['ticketno']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    
    // First verify the booking exists
    $check_sql = "SELECT id FROM bookings 
                 WHERE ticketno = '$ticketno' 
                 AND passenger_mobile = '$mobile'";
    
    $result = $conn->query($check_sql);
    
    if ($result->num_rows > 0) {
        // Booking exists, proceed with cancellation
        $delete_sql = "DELETE FROM bookings 
                      WHERE ticketno = '$ticketno' 
                      AND passenger_mobile = '$mobile'";
        
        if ($conn->query($delete_sql)) {
            // Success - redirect with success message
            header("Location: cancel-booking.php?success=1");
            exit();
        } else {
            // Error
            header("Location: cancel-booking.php?error=1");
            exit();
        }
    } else {
        // No matching booking found
        header("Location: cancel-booking.php?error=2");
        exit();
    }
} else {
    header("Location: cancel-booking.php");
    exit();
}
?>