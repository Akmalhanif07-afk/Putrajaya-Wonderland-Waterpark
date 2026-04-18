<?php
session_start();
include 'db.php';

// Restrict Access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// A) DAILY SALES REPORT
$daily_sql = "SELECT booking_date, COUNT(id) as total_bookings, SUM(total_price) as daily_revenue 
              FROM bookings 
              GROUP BY booking_date 
              ORDER BY booking_date DESC";
$daily_result = mysqli_query($conn, $daily_sql);

// B) MONTHLY SALES REPORT
$monthly_sql = "SELECT MONTHNAME(booking_date) as month_name, COUNT(id) as total_bookings, 
				SUM(total_price) as monthly_revenue 
                FROM bookings 
                GROUP BY month_name 
                ORDER BY FIELD(month_name, 'January', 'February', 'March', 'April', 'May', 'June', 
				'July', 'August', 'September', 'October', 'November', 'December')";
$monthly_result = mysqli_query($conn, $monthly_sql);

// C) TICKET CATEGORY ANALYSIS
$category_sql = "SELECT ticket_category, COUNT(id) as times_booked, SUM(quantity) as total_tickets_sold
                 FROM bookings 
                 GROUP BY ticket_category 
                 ORDER BY total_tickets_sold DESC";
$category_result = mysqli_query($conn, $category_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Report - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; padding: 30px; }
        .report-section { background: white; padding: 20px; border-radius: 10px; 
		margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #003366; border-left: 5px solid #003366; padding-left: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #003366; color: white; }
        .highlight { background: #e7f3fe; font-weight: bold; }
    </style>
</head>
<body>

<h1>📊 Sales & Analytics Report</h1>

<div class="report-section">
    <h2>Daily Sales Report</h2>
    <table>
        <tr>
            <th>Date</th>
            <th>Total Bookings</th>
            <th>Total Revenue (RM)</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($daily_result)): ?>
        <tr>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo $row['total_bookings']; ?></td>
            <td>RM <?php echo number_format($row['daily_revenue'], 2); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div class="report-section">
    <h2>Monthly Sales Report</h2>
    <table>
        <tr>
            <th>Month</th>
            <th>Total Bookings</th>
            <th>Total Revenue (RM)</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($monthly_result)): ?>
        <tr>
            <td><?php echo $row['month_name']; ?></td>
            <td><?php echo $row['total_bookings']; ?></td>
            <td>RM <?php echo number_format($row['monthly_revenue'], 2); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div class="report-section">
    <h2>Ticket Category Analysis</h2>
    <p>The most popular category will be displayed at the top.</p>
    <table>
        <tr>
            <th>Ticket Category</th>
            <th>Booking Count</th>
            <th>Total Quantity Sold</th>
        </tr>
        <?php 
        $first = true;
        while($row = mysqli_fetch_assoc($category_result)): 
        ?>
        <tr class="<?php echo $first ? 'highlight' : ''; ?>">
            <td><?php echo $row['ticket_category']; ?> <?php if($first) echo "🔥 (Most Popular)"; ?></td>
            <td><?php echo $row['times_booked']; ?></td>
            <td><?php echo $row['total_tickets_sold']; ?> units</td>
        </tr>
        <?php 
        $first = false;
        endwhile; 
        ?>
    </table>
</div>

<p><a href="admin_dashboard.php">Back to Dashboard</a></p>

</body>
</html>