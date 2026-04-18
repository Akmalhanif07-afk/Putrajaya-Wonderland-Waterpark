<?php
session_start();
include 'db.php'; 

// --- ACCESS CONTROL (SECURITY CHECK) ---
// Check if the user is logged in and specifically has the 'admin' role.
// If the user is not an admin, redirect them back to the login page to prevent unauthorized access.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// --- DATA AGGREGATION: TOTAL BOOKINGS ---
// Execute a SQL query to count the total number of entries in the 'bookings' table
$res_bookings = mysqli_query($conn, "SELECT COUNT(id) as total FROM bookings");
$data_bookings = mysqli_fetch_assoc($res_bookings);

// Store the count in a variable, defaulting to 0 if no records are found
$total_bookings = $data_bookings['total'] ?? 0;

// --- DATA AGGREGATION: TOTAL REVENUE ---
// Execute a SQL query to sum up the 'total_price' column from the 'bookings' table
$res_revenue = mysqli_query($conn, "SELECT SUM(total_price) as total FROM bookings");
$data_revenue = mysqli_fetch_assoc($res_revenue);

// Store the sum in a variable, defaulting to 0 if the table is empty
$total_revenue = $data_revenue['total'] ?? 0;

// --- DATA AGGREGATION: TOTAL CUSTOMERS ---
// Execute a SQL query to count users whose role is specifically 'customer'
$res_users = mysqli_query($conn, "SELECT COUNT(id) as total FROM users WHERE role = 'customer'");
$data_users = mysqli_fetch_assoc($res_users);

// Store the result in a variable
$total_users = $data_users['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Putrajaya Wonderland</title>
    <style>
        body { 
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
			background-color: #f4f7f6; 
			margin: 0; }
		
        .sidebar { 
			width: 250px; 
			background: #003366; 
			color: white; 
			height: 100vh; 
			position: fixed; 
			padding-top: 20px; }
		
        .sidebar h2 { 
			text-align: center; 
			font-size: 18px; 
			margin-bottom: 30px; b
			order-bottom: 1px solid #004080; 
			padding-bottom: 15px; }
		
        .sidebar a { 
			display: block; 
			color: white; 
			padding: 15px; 
			text-decoration: none; 
			border-bottom: 1px solid #004080; 
			transition: 0.3s; }
		
        .sidebar a:hover { background: #004080; padding-left: 25px; }
        .main-content { margin-left: 260px; padding: 40px; }
		
        .header { 
			display: flex; 
			justify-content: space-between; 
			align-items: center; 
			margin-bottom: 30px; }
		
        .card-container { display: flex; gap: 20px; }
        .card { 
			background: white; 
			padding: 25px; 
			border-radius: 12px; 
			box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
			flex: 1; text-align: center; 
			border-top: 5px solid #003366; }
			
        .card h3 { color: #666; font-size: 16px; margin: 0; }
        .card h2 { color: #003366; font-size: 28px; margin: 10px 0 0 0; }
        .btn-logout { background: #d9534f; 
			color: white; padding: 10px 20px; 
			text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-logout:hover { background: #c9302c; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🌊 ADMIN</h2>
    <a href="admin_dashboard.php">Dashboard Home</a>
    <a href="manage_users.php">User Management</a>
    <a href="manage_bookings.php">Booking Management</a>
    <a href="search_filter.php">Search & Filter</a>
    <a href="sales_report.php">Sales Report</a>
    <a href="logout.php" style="background: #800000; margin-top: 50px;">Logout System</a>
</div>

<div class="main-content">
    <div class="header">
        <div>
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p>Putrajaya Wonderland Waterpark Ticket Management System.</p>
        </div>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
    
    <hr style="border: 0; border-top: 1px solid #ddd; margin-bottom: 30px;">

    <div class="card-container">
        <div class="card">
            <h3>Total Bookings</h3>
            <h2><?php echo $total_bookings; ?></h2>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <h2>RM <?php echo number_format($total_revenue, 2); ?></h2>
        </div>

        <div class="card">
            <h3>Registered Customers</h3>
            <h2><?php echo $total_users; ?></h2>
        </div>
    </div>
</div>
</body>
</html>