<?php
include '../database/db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email       = $_POST['email'];
    $newPassword = $_POST['password'];

    // Check if email exists
    $checkEmailStmt = $conn->prepare("SELECT id FROM userdata WHERE email = ?");
    $checkEmailStmt->bind_param("s", $email);
    $checkEmailStmt->execute();
    $checkEmailStmt->store_result();

    if ($checkEmailStmt->num_rows > 0) {
        // Update password
        $updateStmt = $conn->prepare("UPDATE userdata SET password = ? WHERE email = ?");
        $updateStmt->bind_param("ss", $newPassword, $email);

        if ($updateStmt->execute()) {
            $message = "✅ Password reset successfully!";
        } else {
            $message = "⚠️ Error resetting password!";
        }

        $updateStmt->close();
    } else {
        $message = "❌ Email not found!";
    }

    $checkEmailStmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password</title>
  <link rel="stylesheet" href="../css/resetpasswordpg.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
  <form method="POST" class="register-form">
    <h2><i class="fa fa-key"></i> Reset Password</h2>

    <?php if($message): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="input-group">
      <input type="email" name="email" placeholder="Enter your registered email" required>
    </div>

    <div class="input-group">
      <input type="password" name="password" placeholder="Enter new password" required>
    </div>

    <button type="submit" class="btn">Reset Password</button>

    <p class="login-link">Remember your password? <a href="./login.php">Login</a></p>
  </form>
</div>

</body>
</html>
