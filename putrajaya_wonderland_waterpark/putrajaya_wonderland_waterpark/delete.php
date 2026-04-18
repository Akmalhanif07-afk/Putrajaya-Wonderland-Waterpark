<?php
session_start();
include 'db.php';

if(isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];
    $user_id = $_SESSION['user_id'];

    $sql = "DELETE FROM bookings WHERE order_id = ? AND user_id = ? AND status = 'Pending'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $order_id, $user_id);
    
    if($stmt->execute()) {
        header("Location: booking_history.php?msg=deleted");
    }
}
?>