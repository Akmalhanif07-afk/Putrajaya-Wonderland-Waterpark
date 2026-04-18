<?php
session_start();
include 'db.php';

// 1. SEMAK LOGIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

// Ambil data dari session (Pastikan key ini sama dengan login.php anda)
$full_name = $_SESSION['fullname'] ?? $_SESSION['user_name'] ?? 'Pelanggan';
$phone_no = $_SESSION['phone'] ?? $_SESSION['phone_no'] ?? 'Tidak tersedia';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Booking Tiket - Putrajaya Wonderland</title>
    <style>
        :root {
            --primary-blue: #003366;
            --light-bg: #f8fafc;
            --accent-blue: #007bff;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            background: var(--light-bg); 
            padding: 40px 20px;
            color: #333;
        }

        .booking-card { 
            background: white; 
            padding: 0; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            max-width: 480px; 
            margin: auto; 
            overflow: hidden;
            border: 1px solid #edf2f7;
        }

        /* BAHAGIAN WELCOME PROFILE */
        .welcome-section {
            background: var(--primary-blue);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
		
		.logout-btn-top {
            position: absolute;
            top: 10px;
            right: 15px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 12px;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 4px 10px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .logout-btn-top:hover {
            background: var(--danger-red);
            color: white;
            border-color: var(--danger-red);
        }

        .welcome-section h2 { margin: 0; font-size: 1.4rem; }
        .welcome-section p { margin: 5px 0 0; opacity: 0.9; font-size: 14px; }
        
        .user-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            display: inline-block;
            min-width: 200px;
        }

        /* BAHAGIAN BORANG */
        .form-container { padding: 30px; }

        .form-group { margin-bottom: 25px; }
        label { display: block; font-weight: bold; color: #555; margin-bottom: 10px; font-size: 14px; }
        
        input[type="date"] { 
            width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; 
            box-sizing: border-box; font-size: 15px; background: #fff;
        }

        .ticket-section { 
            background: #f1f5f9; 
            padding: 20px; 
            border-radius: 12px; 
        }

        .ticket-row { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 15px; 
            padding-bottom: 15px; 
            border-bottom: 1px solid #e2e8f0; 
        }
        .ticket-row:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        
        .ticket-info { display: flex; flex-direction: column; }
        .ticket-name { font-weight: 700; color: var(--primary-blue); }
        .ticket-price { font-size: 12px; color: var(--accent-blue); font-weight: 500; }

        input[type="number"] { 
            width: 70px; padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; 
            text-align: center; font-weight: bold; color: var(--primary-blue);
        }

        button { 
            width: 100%; padding: 16px; background: var(--primary-blue); color: white; border: none; 
            border-radius: 10px; cursor: pointer; font-weight: bold; font-size: 16px; 
            margin-top: 10px; transition: 0.3s; box-shadow: 0 4px 10px rgba(0, 51, 102, 0.2);
        }
        button:hover { background: #002244; transform: translateY(-2px); }

        .footer-links { text-align: center; margin-top: 25px; padding-top: 15px; border-top: 1px solid #f1f5f9; }
        .history-link { text-decoration: none; color: #64748b; font-size: 14px; font-weight: 500; }
        .history-link:hover { color: var(--primary-blue); text-decoration: underline; }
		
		.logout-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #d9534f;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }
        .logout-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="booking-card">
    <div class="welcome-section">
	<a href="logout.php" class="logout-btn-top" onclick="return confirm('Log keluar?')">Logout 🚪</a>
        <p>Welcome,</p>
        <h2><?php echo htmlspecialchars($full_name); ?></h2>
        <p>Putrajaya Wonderland Waterpark</p>
		
        <div class="user-info">
            <span style="font-size: 10px; text-transform: uppercase; letter-spacing: 1px; display: block;">Number Phone</span>
            <strong><?php echo htmlspecialchars($phone_no); ?></strong>
        </div>
    </div>

    <div class="form-container">
        <form action="confirm_booking.php" method="POST">
            
            <div class="form-group">
                <label>📅 Select Visit Date:</label>
                <input type="date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="ticket-section">
                <label style="margin-bottom: 15px; color: var(--primary-blue); display: flex; align-items: center; gap: 5px;">
                   🎟️ Ticket Category
                </label>
                
                <div class="ticket-row">
                    <div class="ticket-info">
                        <span class="ticket-name">Adult</span>
                        <span class="ticket-price">RM 50.00 / pax</span>
                    </div>
                    <input type="number" name="adult_qty" value="0" min="0">
                </div>

                <div class="ticket-row">
                    <div class="ticket-info">
                        <span class="ticket-name">Child</span>
                        <span class="ticket-price">RM 30.00 / pax</span>
                    </div>
                    <input type="number" name="child_qty" value="0" min="0">
                </div>

                <div class="ticket-row">
                    <div class="ticket-info">
                        <span class="ticket-name">Senior</span>
                        <span class="ticket-price">RM 35.00 / pax</span>
                    </div>
                    <input type="number" name="senior_qty" value="0" min="0">
                </div>
            </div>

            <button type="submit" name="submit_booking">Booking Now &raquo;</button>
        </form>

        <div class="footer-links">
            <a href="booking_history.php" class="history-link">View Booking History</a>
			<a href="logout.php" class="logout-link" onclick="return confirm('Are you sure?')">Logout</a>
        </div>
    </div>
</div>

</body>
</html>