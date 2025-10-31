<?php
session_start();
include("../database/db_connect.php");

// ✅ Check if ANY user is logged in
if (!isset($_SESSION['user_session']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit();
}

$user_id   = $_SESSION['user_session'];
$username  = $_SESSION['username'];
$role      = $_SESSION['role'];

// ✅ Handle new support request submission
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subject'], $_POST['description']) && empty($_POST['update_status'])) {
    $subject = $conn->real_escape_string($_POST['subject']);
    $description = $conn->real_escape_string($_POST['description']);
    $stmt = $conn->prepare("INSERT INTO support_requests (user_id, username, role, subject, description, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("issss", $user_id, $username, $role, $subject, $description);
    $message = $stmt->execute() ? "✅ Support request submitted successfully." : "❌ Failed to submit request.";
}

// ✅ Handle status update by Admin/Company
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'], $_POST['id'])) {
    $id = intval($_POST['id']);
    $status = $conn->real_escape_string($_POST['update_status']);
    $conn->query("UPDATE support_requests SET status='$status' WHERE id=$id");
    header("Location: support.php");
    exit;
}

// ✅ Fetch support requests
$sql = ($role === 'Admin' || $role === 'Company') 
    ? "SELECT * FROM support_requests ORDER BY created_at DESC"
    : "SELECT * FROM support_requests WHERE user_id=$user_id ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Support Center</title>
<style>
body {font-family: Arial, sans-serif; margin:0; padding:0; background:#f9f9f9;}
.container {margin-left:220px; padding:20px;}
aside.sidebar {width:200px; position:fixed; height:100%; background:#f4f4f4; padding:10px;}
aside.sidebar .brand h2{margin:0; font-size:18px;}
.menu{list-style:none; padding:0; margin:20px 0;}
.menu li{margin-bottom:10px;}
.menu a{text-decoration:none; color:#333;}
.menu a.active{font-weight:bold;}
form input, form textarea, form select{width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px;}
form button{padding:10px 20px; background:#28a745; color:#fff; border:none; border-radius:5px; cursor:pointer;}
table{width:100%; border-collapse: collapse; margin-top:20px;}
th,td{padding:10px; text-align:center; border:1px solid #ddd;}
th{background:#f4f4f4;}
.status.Pending{color:orange; font-weight:bold;}
.status.In_Progress{color:blue; font-weight:bold;}
.status.Resolved{color:green; font-weight:bold;}
.status.Closed{color:gray; font-weight:bold;}
.msg{padding:10px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; margin-bottom:15px;}
</style>
</head>
<body>

<aside class="sidebar">
    <div class="brand"><h2>💊 MedStore</h2></div>
    <ul class="menu top-menu">
        <li><a href="../pages/customer/customer_dashboard.php" class="active">📊 Dashboard</a></li>
        <li><a href="profile.php">👤 Profile</a></li>
    </ul>
    <ul class="menu bottom-menu">
        <li><a href="support.php">💬 Support</a></li>
        <li><a href="../logout.php">🚪 Logout</a></li>
    </ul>
</aside>

<div class="container">
<h2>💬 Support Center</h2>

<?php if($message): ?><p class="msg"><?= $message ?></p><?php endif; ?>

<!-- Customer submits new support request -->
<form method="POST">
    <label>Subject:</label>
    <input type="text" name="subject" placeholder="Enter subject" required>
    
    <label>Description:</label>
    <textarea name="description" placeholder="Describe your issue..." required></textarea>
    
    <button type="submit">Submit Request</button>
</form>

<!-- Support Requests Table -->
<?php if($result && $result->num_rows>0): ?>
<table>
    <thead>
        <tr>
            <th>ID</th><th>User</th><th>Role</th><th>Subject</th>
            <th>Description</th><th>Status</th><th>Created At</th><th>Updated At</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row=$result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= $row['role'] ?></td>
            <td><?= htmlspecialchars($row['subject']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td>
                <?php if($role === 'Admin' || $role === 'Company'): ?>
                <!-- Admin/Company can update status -->
                <form method="POST" style="margin:0;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <select name="update_status" onchange="this.form.submit()">
                        <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                        <option value="In Progress" <?= $row['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                        <option value="Resolved" <?= $row['status']=='Resolved'?'selected':'' ?>>Resolved</option>
                        <option value="Closed" <?= $row['status']=='Closed'?'selected':'' ?>>Closed</option>
                    </select>
                </form>
                <?php else: ?>
                <span class="status <?= str_replace(' ','_',$row['status']) ?>"><?= $row['status'] ?></span>
                <?php endif; ?>
            </td>
            <td><?= $row['created_at'] ?></td>
            <td><?= $row['updated_at'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?><p>No support requests found.</p><?php endif; ?>

</div>
</body>
</html>

<?php $conn->close(); ?>
