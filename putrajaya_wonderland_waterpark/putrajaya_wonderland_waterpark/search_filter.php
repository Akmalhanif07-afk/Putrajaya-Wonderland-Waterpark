<?php
session_start();
include 'db.php';

// RESTRICT ACCESS 
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// --- DATA RETRIEVAL (GET METHOD) ---
$search_name = isset($_GET['search_name']) ? htmlspecialchars($_GET['search_name']) : '';
$search_date = isset($_GET['search_date']) ? $_GET['search_date'] : '';
$filter_category = isset($_GET['category']) ? $_GET['category'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// --- DYNAMIC QUERY CONSTRUCTION ---
$sql = "SELECT users.fullname, bookings.* FROM bookings 
        JOIN users ON bookings.user_id = users.id 
        WHERE 1=1";

// Initialize arrays to store dynamic parameters and their data types for binding.
$params = [];
$types = "";

// Check if a search name was provided; append to query and parameters if true.
if ($search_name != '') {
    $sql .= " AND users.fullname LIKE ?";
    $params[] = "%$search_name%";
    $types .= "s";
}

// Check if a specific booking date was selected.
if ($search_date != '') {
    $sql .= " AND bookings.booking_date = ?";
    $params[] = $search_date;
    $types .= "s";
}

// Check if a ticket category filter (Adult/Child/Senior) was applied.
if ($filter_category != '') {
    $sql .= " AND bookings.ticket_category = ?";
    $params[] = $filter_category;
    $types .= "s";
}

// Check if a status filter (Pending/Confirmed/Cancelled) was applied.
if ($filter_status != '') {
    $sql .= " AND bookings.status = ?";
    $params[] = $filter_status;
    $types .= "s";
}

// --- SECURE EXECUTION (PREPARED STATEMENTS) ---
// Prepare the dynamically built SQL statement.
$stmt = $conn->prepare($sql);
if ($types != "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search & Filter - Putrajaya Wonderland</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 20px; background: #f4f7f6; }
        .filter-box { background: white; padding: 20px; border-radius: 8px; 
		box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .filter-box input, .filter-box select { padding: 8px; margin-right: 10px; 
		border: 1px solid #ddd; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #eee; padding: 12px; text-align: left; }
        th { background: #003366; color: white; }
        button { padding: 8px 15px; background: #003366; color: white; border: none; 
		border-radius: 4px; cursor: pointer; }
        .reset-btn { text-decoration: none; font-size: 14px; color: #666; }
    </style>
</head>
<body>

<h2>🔍 Search & Filter Bookings</h2>

<div class="filter-box">
    <form method="GET" action="">
        <input type="text" name="search_name" placeholder="Customer Name" value="<?php echo $search_name; ?>">
        
        <input type="date" name="search_date" value="<?php echo $search_date; ?>">

        <select name="category">
            <option value="">-- Category --</option>
            <option value="Adult" <?php if($filter_category == 'Adult') 
				echo 'selected'; ?>>Adult</option>
			
            <option value="Child" <?php if($filter_category == 'Child') 
				echo 'selected'; ?>>Child</option>
			
            <option value="Senior" <?php if($filter_category == 'Senior') 
				echo 'selected'; ?>>Senior</option>
        </select>

        <select name="status">
            <option value="">-- Status --</option>
            <option value="Pending" <?php if($filter_status == 'Pending') 
				echo 'selected'; ?>>Pending</option>
			
            <option value="Confirmed" <?php if($filter_status == 'Confirmed') 
				echo 'selected'; ?>>Confirmed</option>
			
            <option value="Cancelled" <?php if($filter_status == 'Cancelled') 
				echo 'selected'; ?>>Cancelled</option>
        </select>
        
        <button type="submit">Filter Now</button>
        <a href="search_filter.php" class="reset-btn">Reset</a>
    </form>
</div>

<table>
    <tr>
        <th>Customer Name</th>
        <th>Booking Date</th>
        <th>Category</th>
        <th>Qty</th>
        <th>Total Price</th>
        <th>Status</th>
    </tr>
    <?php if($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo $row['ticket_category']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>RM <?php echo number_format($row['total_price'], 2); ?></td>
            <td><strong><?php echo $row['status']; ?></strong></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="6" style="text-align:center;">No records found..</td></tr>
    <?php endif; ?>
</table>

<p><a href="admin_dashboard.php">← Back to Dashboard</a></p>

</body>
</html>