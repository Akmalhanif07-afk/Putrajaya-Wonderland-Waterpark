<?php
session_start();
include 'db.php';
$order_id = $_GET['order_id'];

$sql = "SELECT b.*, u.fullname FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$data = [];
$total = 0;
while($row = $result->fetch_assoc()) { $data[] = $row; $total += $row['total_price']; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Resit #<?php echo $order_id; ?></title>
    <style>
        body { font-family: courier, monospace; width: 400px; margin: auto; padding: 20px; border: 1px solid #eee; }
        .center { text-align: center; }
        table { width: 100%; margin-top: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <h2>PUTRAJAYA WONDERLAND</h2>
        <p>Resit Rasmi Tempahan</p>
        <hr>
    </div>
    <p>Order ID: #<?php echo $order_id; ?></p>
    <p>Nama: <?php echo $data[0]['fullname']; ?></p>
    <p>Tarikh Lawatan: <?php echo $data[0]['booking_date']; ?></p>
    <hr>
    <table>
        <?php foreach($data as $item): ?>
        <tr>
            <td><?php echo $item['ticket_category']; ?> x<?php echo $item['quantity']; ?></td>
            <td style="text-align:right">RM<?php echo number_format($item['total_price'], 2); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <hr>
    <h3 style="text-align:right">TOTAL: RM<?php echo number_format($total, 2); ?></h3>
    <p class="center">Terima Kasih! Sila bawa resit ini ke kaunter.</p>
    <button class="no-print" onclick="window.close()">Tutup</button>
</body>
</html>