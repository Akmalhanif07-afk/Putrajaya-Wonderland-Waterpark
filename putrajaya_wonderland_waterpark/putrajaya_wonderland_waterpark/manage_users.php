<?php
session_start();
include 'db.php';

// --- ACCESS CONTROL (SECURITY CHECK) ---
// Ensure only users with the 'admin' role can access this management page.
// If not an admin, the user is redirected to the login page immediately.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
// --- DELETE USER LOGIC ---
// This handles the request to remove a user from the system.
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];
    $del_sql = "DELETE FROM users WHERE id = ? AND role = 'customer'";
    $del_stmt = $conn->prepare($del_sql);
    $del_stmt->bind_param("i", $id_to_delete);
    
    if ($del_stmt->execute()) {
        echo "<script>alert('User Successfully Deleted!'); window.location='manage_users.php';</script>";
    }
}
//--- PAGINATION SETTINGS ---
// Define how many records to display per page (Limit 8).
$limit = 8;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// --- RETRIEVE REGISTERED USERS ---
// Use a Prepared Statement to fetch user data for the current page.
// This query selects customer details while applying the pagination limits.
$sql = "SELECT id, fullname, username, phone, created_at FROM users WHERE role = 'customer' LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $start, $limit);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - Admin</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f4f4f4; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #003366; color: white; }
        .btn-delete { color: white; background: red; padding: 5px 10px; 
		text-decoration: none; border-radius: 3px; font-size: 12px; }
        .pagination { margin-top: 20px; }
        .pagination a { padding: 8px 16px; border: 1px solid #ddd; text-decoration: none; 
		color: #003366; }
        .active { background: #003366; color: white !important; }
    </style>
</head>
<body>

<h2>User Management</h2>
<p>List of registered customers (Limit: 8 per page)</p>

<table>
    <tr>
        <th>Full Name</th>
        <th>Username</th>
        <th>Phone</th>
        <th>Reg. Date</th>
        <th>Action</th>
    </tr>
    <?php 
    // SYARAT SOALAN: Use looping (while)
    while($row = $result->fetch_assoc()): 
    ?>
    <tr>
        <td><?php echo htmlspecialchars($row['fullname']); ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['phone']); ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
            <a href="manage_users.php?delete_id=<?php echo $row['id']; ?>" 
               class="btn-delete" 
               onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<div class="pagination">
<?php
// Kira jumlah total rekod untuk pagination
$count_res = $conn->query("SELECT COUNT(id) AS total FROM users WHERE role = 'customer'");
$total_rows = $count_res->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

for ($i=1; $i<=$total_pages; $i++) {
    $active_class = ($i == $page) ? "class='active'" : "";
    echo "<a href='manage_users.php?page=$i' $active_class>$i</a> ";
}
?>
</div>
<p><a href="admin_dashboard.php">Back to Dashboard</a></p>
</body>
</html>