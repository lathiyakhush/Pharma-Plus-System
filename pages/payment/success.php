<?php
session_start();
include "../database/db_connect.php";

$paymentId = $_GET['payment_id'] ?? null;
$type = isset($paymentId) ? "Razorpay" : "PayPal";
$amount = 500; // Example
$status = "Success";

$stmt = $conn->prepare("INSERT INTO payments (payment_type, payment_id, amount, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssds", $type, $paymentId, $amount, $status);
$stmt->execute();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head><title>Payment Success</title></head>
<body>
  <h2>✅ Payment Successful!</h2>
  <p>Thank you for your purchase.</p>
  <?php if ($paymentId): ?>
    <p>Transaction ID: <b><?php echo htmlspecialchars($paymentId); ?></b></p>
  <?php endif; ?>
</body>
</html>
