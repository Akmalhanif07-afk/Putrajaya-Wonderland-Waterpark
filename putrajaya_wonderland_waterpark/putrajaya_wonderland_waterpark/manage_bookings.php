<?php
session_start();
include 'db.php';

// --- ACCESS CONTROL (ADMIN ONLY) ---
// Unauthorized users are redirected to the login page to maintain system integrity.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
// --- STATUS UPDATE LOGIC ---
if (isset($_POST['update_status'])) {
    $order_id = htmlspecialchars($_POST['order_id']); 
    $new_status = htmlspecialchars($_POST['new_status']);

	// Validation: Ensure the status value matches one of the predefined options.
    $allowed_status = ['Pending', 'Confirmed', 'Cancelled'];
    if (in_array($new_status, $allowed_status)) {
		
        // Updates the status for all ticket entries belonging to a specific Order ID.
        $update_sql = "UPDATE bookings SET status = ? WHERE order_id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ss", $new_status, $order_id);
        
        if ($stmt->execute()) {
            echo "<script>alert('#$order_id Berjaya Dikemaskini!'); 
					window.location='manage_bookings.php';</script>";
        }
    }
}
// --- ADVANCED DATA RETRIEVAL (JOIN & AGGREGATION) ---
$sql = "SELECT 
            u.fullname, 
            b.order_id, 
            b.booking_date, 
            b.status, 
            SUM(b.total_price) AS grand_total,
            GROUP_CONCAT(CONCAT(b.ticket_category, ' (', b.quantity, ')') SEPARATOR ', ') AS details
        FROM bookings b
        JOIN users u ON b.user_id = u.id 
        GROUP BY b.order_id 
        ORDER BY b.id DESC";

$result = $conn->query($sql);

// --- UTILITY FUNCTION: DYNAMIC STATUS COLOR ---
// Returns specific CSS styles based on the current booking status for better UI readability.
function getStatusColor($status) {
    if ($status == 'Confirmed') return 'color: #28a745; font-weight: bold;';
    if ($status == 'Cancelled') return 'color: #dc3545; font-weight: bold;';
    return 'color: #ffc107; font-weight: bold;';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Bookings - Putrajaya Wonderland</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fa; padding: 30px; }
        .container { background: white; padding: 25px; border-radius: 12px; 
		box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        h2 { color: #003366; border-bottom: 2px solid #00aaff; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #003366; color: white; }
        tr:hover { background: #f1f1f1; }
        .details-text { font-size: 0.85rem; color: #666; }
        .status-form { display: flex; gap: 8px; align-items: center; }
        select { padding: 6px; border-radius: 4px; border: 1px solid #ccc; }
        .btn-update { background: #007bff; color: white; border: none; padding: 7px 12px; 
		border-radius: 4px; cursor: pointer; font-size: 13px; }
        .btn-update:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="container">
    <h2>🌊Bookings Management</h2>
    <p>All tickets under the same Order ID will be updated simultaneously.</p>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Date</th>
                <th>Ticket Details</th>
                <th>Total(RM)</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><strong>#<?php echo $row['order_id']; ?></strong></td>
                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($row['booking_date'])); ?></td>
                <td class="details-text"><?php echo $row['details']; ?></td>
                <td><strong><?php echo number_format($row['grand_total'], 2); ?></strong></td>
                <td style="<?php echo getStatusColor($row['status']); ?>">
                    <?php echo $row['status']; ?>
                </td>
                <td>
                    <form method="POST" class="status-form">
                        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                        <select name="new_status">
                            <option value="Pending" <?php if($row['status'] == 'Pending') 
								echo 'selected'; ?>>Pending</option>
                            <option value="Confirmed" <?php if($row['status'] == 'Confirmed') 
								echo 'selected'; ?>>Confirmed</option>
                            <option value="Cancelled" <?php if($row['status'] == 'Cancelled') 
								echo 'selected'; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status" class="btn-update">Update</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <br>
    <a href="admin_dashboard.php" style="text-decoration: none; color: #003366; font-weight: bold;
	">← Back to Dashboard</a>
</div>

</body>
</html>