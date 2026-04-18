<?php
session_start();
include 'db.php';

// 1. CHECK LOGIN
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];

// --- 2. LOGIK SIMPAN (DIPANGGIL DARI confirm_booking.php) ---
if (isset($_POST['confirm_final']) && isset($_SESSION['temp_booking'])) {
    $order_id = "PW" . rand(10000, 99999); 
    $booking_date = $_SESSION['temp_booking']['booking_date'];
    
    foreach ($_SESSION['temp_booking']['quantities'] as $category => $qty) {
        if ($qty > 0) {
            $price_list = ["Adult" => 50, "Child" => 30, "Senior" => 35];
            $total_price = $qty * $price_list[$category];

            $sql_insert = "INSERT INTO bookings (user_id, order_id, booking_date, ticket_category, quantity, total_price, status) 
                           VALUES (?, ?, ?, ?, ?, ?, 'Pending')";
            
            $stmt_in = $conn->prepare($sql_insert);
            $stmt_in->bind_param("isssid", $user_id, $order_id, $booking_date, $category, $qty, $total_price);
            $stmt_in->execute();
        }
    }

    unset($_SESSION['temp_booking']);
    header("Location: booking_history.php?success=1");
    exit();
}

// 3. AMBIL DATA UNTUK PAPARAN
$sql = "SELECT order_id, booking_date, ticket_category, quantity, total_price, status 
        FROM bookings WHERE user_id = ? 
        ORDER BY id DESC"; 

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Booking History – Putrajaya Wonderland</title>
    <style>
        :root {
            --primary-blue: #003366;
            --light-blue: #eef2f7;
            --success-green: #28a745;
            --text-dark: #333;
            --text-muted: #888;
        }

        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            background: #f8fafc; 
            padding: 40px 20px; 
            color: var(--text-dark);
            line-height: 1.6;
        }

        .container { max-width: 800px; margin: auto; }
		
		.page-header {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            margin-bottom: 40px;
        }

        .page-header h2 { 
            margin: 0; 
            color: var(--primary-blue); 
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-btn-top {
            position: absolute;
            right: 0;
            background: var(--danger-red);
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 4px 6px rgba(229, 62, 62, 0.2);
        }

        .logout-btn-top:hover {
            background: #c53030;
            transform: translateY(-2px);
        }

        h2 { text-align: center; color: var(--primary-blue); margin-bottom: 40px; font-weight: 700; }

        /* Jarak antara kad booking */
        .receipt-card { 
            background: white; 
            margin-bottom: 40px; /* Jarak antara setiap booking */
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            overflow: hidden; 
            border: 1px solid #edf2f7; 
        }

        .receipt-header { 
            background: var(--primary-blue); 
            color: white; 
            padding: 18px 25px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
        }

        .receipt-header .order-no { font-size: 1.1rem; letter-spacing: 1px; }
        .receipt-header .order-date { font-weight: normal; opacity: 0.9; font-size: 0.9rem; }

        .receipt-body { padding: 30px; }

        .status-container { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px dashed #e2e8f0;
        }

        .status-badge { 
            background: #fff3cd; 
            color: #856404; 
            padding: 6px 15px; 
            border-radius: 50px; 
            font-size: 12px; 
            font-weight: bold; 
            text-transform: uppercase;
        }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { text-align: left; color: var(--text-muted); font-size: 11px; text-transform: uppercase; padding: 12px 0; border-bottom: 2px solid #f1f5f9; }
        td { padding: 15px 0; border-bottom: 1px solid #f8fafc; font-size: 15px; }

        .total-row { 
            font-weight: bold; 
            font-size: 1.4rem; 
            color: var(--primary-blue); 
            text-align: right; 
            margin-top: 15px;
        }

        .actions { display: flex; gap: 10px; }
        .btn { 
            padding: 8px 18px; 
            border-radius: 8px; 
            text-decoration: none; 
            font-size: 13px; 
            font-weight: 600; 
            color: white; 
            transition: all 0.3s ease; 
        }

        .btn-print { background: #17a2b8; }
        .btn-edit { background: #ffc107; color: #2d3748; }
        .btn-delete { background: #e53e3e; }
        .btn:hover { opacity: 0.85; transform: translateY(-1px); }

        .alert-success { 
            background: #def7ec; 
            color: #03543f; 
            padding: 15px; 
            border-radius: 12px; 
            text-align: center; 
            margin-bottom: 30px; 
            border: 1px solid #bcdecb; 
            font-weight: 500;
        }

        .empty-state { text-align: center; padding: 50px; color: var(--text-muted); }
        
        .footer-link { text-align: center; margin-top: 50px; }
        .footer-link a { color: var(--primary-blue); text-decoration: none; font-weight: bold; border: 2px solid var(--primary-blue); padding: 10px 25px; border-radius: 50px; transition: 0.3s; }
        .footer-link a:hover { background: var(--primary-blue); color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="page-header">
        <h2>📜 Booking History</h2>
        <a href="logout.php" class="logout-btn-top" onclick="return confirm('Log keluar?')">Logout 🚪</a>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert-success">✅ Your booking has been successfully saved to the records.</div>
    <?php endif; ?>

    <?php 
    if ($result->num_rows > 0) {
        $data = [];
        while($row = $result->fetch_assoc()) {
            $data[$row['order_id']][] = $row;
        }

        foreach($data as $order_id => $items):
            $first_item = $items[0];
            $grand_total = 0;
    ?>
            <div class="receipt-card">
                <div class="receipt-header">
                    <span class="order-no">Receipt: #<?php echo $order_id; ?></span>
                    <span class="order-date"><?php echo date('d M Y', strtotime($first_item['booking_date'])); ?></span>
                </div>
                
                <div class="receipt-body">
                    <div class="status-container">
                        <div>
                            <span style="font-size: 13px; color: var(--text-muted);">Status:</span> 
                            <span class="status-badge"><?php echo $first_item['status']; ?></span>
                        </div>
                        
                        <div class="actions">
                            <a href="print.php?order_id=<?php echo $order_id; ?>" class="btn btn-print" target="_blank">Print</a>
                            <?php if ($first_item['status'] == 'Pending'): ?>
                                <a href="edit.php?order_id=<?php echo $order_id; ?>" class="btn btn-edit">Edit</a>
                                <a href="delete.php?order_id=<?php echo $order_id; ?>" class="btn btn-delete" onclick="return confirm('Padam tempahan ini?')">Delete</a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>Ticket Category</th>
                                <th>Quantity</th>
                                <th style="text-align:right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($items as $row): 
                                $grand_total += $row['total_price'];
                            ?>
                            <tr>
                                <td style="font-weight:600;"><?php echo $row['ticket_category']; ?></td>
                                <td><?php echo $row['quantity']; ?></td>
                                <td style="text-align:right;">RM <?php echo number_format($row['total_price'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div class='total-row'>
                        <span style="font-size: 12px; color: var(--text-muted); font-weight: normal; margin-right: 10px;">TOTAL AMOUNT:</span>
                        RM <?php echo number_format($grand_total, 2); ?>
                    </div>
                </div>
            </div>
    <?php 
        endforeach;

    } else {
        echo "<div class='empty-state'>
                <img src='https://cdn-icons-png.flaticon.com/512/4076/4076432.png' width='80' style='opacity:0.3; margin-bottom:20px;'><br>
                No booking record found at the moment.
              </div>";
    }
    ?>

    <div class="footer-link">
        <a href="booking_form.php">← New Booking</a>
    </div>
</div>

</body>
</html>