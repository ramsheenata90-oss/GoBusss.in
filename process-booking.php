<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus_id = (int)$_POST['bus_id'];
    $seats = (int)$_POST['seats'];
    $name = $conn->real_escape_string($_POST['name']);
    $mobile = $conn->real_escape_string($_POST['mobile']);
    $address = $conn->real_escape_string($_POST['address']);
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Check if seats are still available
        $check_sql = "SELECT available_seats FROM buses WHERE id = $bus_id FOR UPDATE";
        $check_result = $conn->query($check_sql);
        
        if ($check_result->num_rows === 1) {
            $bus = $check_result->fetch_assoc();
            $available_seats = $bus['available_seats'];
            
            if ($available_seats >= $seats) {
                $currentDate = date('YmdHis');
                $ticketno = $mobile.'-'.$bus_id.'-'.$currentDate;
                // Create booking
                $booking_sql = "INSERT INTO bookings (bus_id, passenger_name, passenger_mobile, passenger_address,ticketno) 
                                VALUES ($bus_id, '$name', '$mobile', '$address','$ticketno')";
                
                if ($conn->query($booking_sql)) {
                    // Update available seats
                    $update_sql = "UPDATE buses SET available_seats = available_seats - $seats WHERE id = $bus_id";
                    
                    if ($conn->query($update_sql)) {
                        $conn->commit();
                        $_SESSION['booking_success'] = true;
                        $_SESSION['booking_mobile'] = $mobile;
                        redirect('my-bookings.php');
                    } else {
                        throw new Exception("Error updating seats: " . $conn->error);
                    }
                } else {
                    throw new Exception("Error creating booking: " . $conn->error);
                }
            } else {
                throw new Exception("Not enough seats available");
            }
        } else {
            throw new Exception("Bus not found");
        }
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['booking_error'] = $e->getMessage();
        redirect('booking.php');
    }
} else {
    redirect('booking.php');
}
?>