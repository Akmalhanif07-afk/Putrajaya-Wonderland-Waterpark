<?php
session_start();
include 'db.php';

// Pastikan ada order_id
if(!isset($_GET['order_id'])) {
    header("Location: booking_history.php");
    exit();
}

$order_id = $_GET['order_id'];

// 1. AMBIL DATA LAMA (Termasuk tarikh)
$sql = "SELECT * FROM bookings WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $order_id);
$stmt->execute();
$res = $stmt->get_result();

$tickets = [];
$current_date = "";

while($row = $res->fetch_assoc()) { 
    $tickets[$row['ticket_category']] = $row['quantity']; 
    $current_date = $row['booking_date']; // Ambil tarikh sedia ada
}

// 2. LOGIK KEMASKINI
if(isset($_POST['update'])) {
    $new_date = $_POST['booking_date'];
    $price_list = ["Adult" => 50, "Child" => 30, "Senior" => 35];

    foreach($_POST['qty'] as $cat => $qty) {
        $qty = (int)$qty;
        $new_total = $qty * $price_list[$cat];

        // Update tarikh, kuantiti, dan total_price sekaligus
        $up = $conn->prepare("UPDATE bookings SET booking_date = ?, quantity = ?, total_price = ? WHERE order_id = ? AND ticket_category = ?");
        $up->bind_param("sidss", $new_date, $qty, $new_total, $order_id, $cat);
        $up->execute();
    }
    echo "<script>alert('Tempahan berjaya dikemaskini!'); window.location='booking_history.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Edit Tempahan - Putrajaya Wonderland</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f7f6; padding: 40px; }
        .edit-container { 
            background: white; 
            max-width: 500px; 
            margin: auto; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
        }
        h2 { color: #003366; text-align: center; margin-bottom: 25px; border-bottom: 2px solid #003366; padding-bottom: 10px; }
        
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: bold; margin-bottom: 8px; color: #555; font-size: 14px; }
        
        input[type="number"], input[type="date"] { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 6px; 
            box-sizing: border-box; 
            font-size: 15px;
        }

        /* --- KEMASKINI BTN AREA KE TENGAH --- */
        .btn-area { 
            display: flex; 
            flex-direction: column; /* Susun menegak */
            align-items: center;    /* Ke tengah */
            gap: 15px;             /* Jarak antara Save & Cancel */
            margin-top: 30px; 
        }
        
        .save-btn { 
            width: 100%; 
            background: #003366; 
            color: white; 
            border: none; 
            padding: 12px; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 16px;
            transition: 0.3s;
        }
        
        .save-btn:hover { background: #0055a4; }
        
        .cancel-link { 
            color: #666; 
            text-decoration: underline; 
            font-size: 14px; 
            font-weight: 500;
        }
        
        .cancel-link:hover { color: #cc0000; }
        
        .info-msg { font-size: 12px; color: #666; background: #fff3cd; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="edit-container">
    <h2>✏️ Edit Tempahan</h2>
    
    <div class="info-msg">
        Sila kemaskini tarikh lawatan atau bilangan tiket anda di bawah.
    </div>

    <form method="POST">
        <div class="form-group">
            <label>Tarikh Lawatan Baru:</label>
            <input type="date" name="booking_date" value="<?php echo $current_date; ?>" required>
        </div>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 25px 0;">

        <?php foreach($tickets as $cat => $qty): ?>
            <div class="form-group">
                <label>Bilangan Tiket (<?php echo $cat; ?>):</label>
                <input type="number" name="qty[<?php echo $cat; ?>]" value="<?php echo $qty; ?>" min="1" required>
            </div>
        <?php endforeach; ?>

        <div class="btn-area">
            <button type="submit" name="update" class="save-btn">Save</button>
            <a href="booking_history.php" class="cancel-link">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>