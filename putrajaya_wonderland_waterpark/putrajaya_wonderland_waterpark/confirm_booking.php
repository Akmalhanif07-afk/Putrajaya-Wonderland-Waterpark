<?php
session_start();
include 'db.php';

// Jika tiada data dari form, hantar balik ke booking_form.php
if (!isset($_POST['submit_booking'])) {
    header("Location: booking_form.php");
    exit();
}

// Ambil data dari POST (Booking Form)
$booking_date = $_POST['booking_date'];
$quantities = [
    "Adult" => (int)$_POST['adult_qty'],
    "Child" => (int)$_POST['child_qty'],
    "Senior" => (int)$_POST['senior_qty']
];

$price_list = ["Adult" => 50, "Child" => 30, "Senior" => 35];
$grand_total = 0;
$has_tickets = false;

// Kira total awal untuk paparan
foreach ($quantities as $cat => $qty) {
    if ($qty > 0) {
        $grand_total += ($qty * $price_list[$cat]);
        $has_tickets = true;
    }
}

// Jika user tak pilih sebarang tiket
if (!$has_tickets) {
    echo "<script>alert('Please select at least one ticket!'); window.location='booking_form.php';</script>";
    exit();
}

// Simpan dalam SESSION supaya senang nak diproses oleh booking_history.php nanti
$_SESSION['temp_booking'] = [
    'booking_date' => $booking_date,
    'quantities' => $quantities,
    'grand_total' => $grand_total
];

// Kenali nama pelanggan dari session (Guna key yang betul dari login anda)
$display_name = $_SESSION['fullname'] ?? $_SESSION['full_name'] ?? $_SESSION['user_name'] ?? 'Pelanggan Terhormat';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Confirm Booking – Putrajaya Wonderland</title>
    <style>
        :root {
            --primary-blue: #003366;
            --success-green: #28a745;
            --bg-light: #f8fafc;
            --text-dark: #333;
            --text-muted: #888;
        }

        body { 
            font-family: 'Segoe UI', Roboto, sans-serif; 
            background: var(--bg-light); 
            padding: 40px 20px; 
            color: var(--text-dark);
            line-height: 1.6;
        }

        .confirm-container { 
            background: white; 
            max-width: 550px; 
            margin: auto; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            overflow: hidden;
            border: 1px solid #edf2f7;
        }

        .header-section {
            background: var(--primary-blue);
            color: white;
            padding: 20px;
            text-align: center;
        }

        .header-section h2 { margin: 0; font-size: 1.5rem; letter-spacing: 1px; }

        .body-section { padding: 30px; }

        .info-box { 
            background: #f1f5f9; 
            padding: 20px; 
            border-radius: 10px; 
            margin-bottom: 25px; 
            border-left: 5px solid var(--primary-blue); 
        }
        .info-box p { margin: 5px 0; font-size: 14px; }
        .info-box strong { color: var(--primary-blue); }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { 
            text-align: left; 
            font-size: 11px; 
            color: var(--text-muted); 
            text-transform: uppercase; 
            padding-bottom: 12px; 
            border-bottom: 2px solid #f1f5f9; 
        }
        td { padding: 15px 0; border-bottom: 1px solid #f8fafc; font-size: 15px; }

        .total-row { 
            font-weight: bold; 
            font-size: 1.4rem; 
            color: var(--primary-blue); 
            text-align: right; 
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid var(--primary-blue);
        }

        .btn-area { 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            gap: 15px; 
            margin-top: 35px; 
        }

        .btn-confirm { 
            width: 100%; 
            background: var(--success-green); 
            color: white; 
            border: none; 
            padding: 16px; 
            border-radius: 10px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 16px; 
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
        }
        
        .btn-confirm:hover { 
            background: #218838; 
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-cancel { 
            color: var(--text-muted); 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-cancel:hover { color: #dc3545; }
    </style>
</head>
<body>

<div class="confirm-container">
    <div class="header-section">
        <h2>📋 Booking Confirmation</h2>
    </div>
    
    <div class="body-section">
        <div class="info-box">
            <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($display_name); ?></p>
            <p><strong>Visit Date:</strong> <?php echo date('d F Y', strtotime($booking_date)); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Ticket Category</th>
                    <th>Quantity</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($quantities as $cat => $qty): ?>
                    <?php if ($qty > 0): 
                        $subtotal = $qty * $price_list[$cat];
                    ?>
                    <tr>
                        <td style="font-weight: 600;"><?php echo $cat; ?></td>
                        <td><?php echo $qty; ?></td>
                        <td style="text-align: right;">RM <?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-row">
            <span style="font-size: 12px; color: var(--text-muted); font-weight: normal; margin-right: 10px;">TOTAL:</span>
            RM <?php echo number_format($grand_total, 2); ?>
        </div>

        <form action="booking_history.php" method="POST">
            <div class="btn-area">
                <button type="submit" name="confirm_final" class="btn-confirm">Book Now</button>
                <a href="booking_form.php" class="btn-cancel">Back</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>