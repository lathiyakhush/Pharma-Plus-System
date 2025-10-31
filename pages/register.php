<?php
include '../database/db_connect.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    if (!empty($username) && !empty($email) && !empty($password)) {
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "⚠️ Please enter a valid email address.";
        } 
        // Validate password strength
        else if (strlen($password) < 8) {
            $message = "⚠️ Password must be at least 8 characters long.";
        } else {
            // ✅ Check if email already exists
            $check = $conn->prepare("SELECT id FROM userdata WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $message = "⚠️ Email already registered. Please use another.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

                $stmt = $conn->prepare("INSERT INTO userdata (username, email, password, role) VALUES (?,?,?,?)");
                $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

                if ($stmt->execute()) {
                    $message = "✅ Registration successful! You can now login.";
                    // Clear form fields
                    $username = $email = "";
                } else {
                    $message = "⚠️ Error: Something went wrong.";
                }
                $stmt->close();
            }
            $check->close();
        }
    } else {
        $message = "⚠️ All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Account Portal</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #4361ee;
        --secondary: #3a0ca3;
        --success: #4cc9f0;
        --light: #f8f9fa;
        --dark: #212529;
        --gray: #6c757d;
        --danger: #e63946;
        --border-radius: 8px;
        --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }
    
    .register-container {
        display: flex;
        max-width: 1000px;
        width: 100%;
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--box-shadow);
    }
    
    .brand-section {
        flex: 1;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: white;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    
    .brand-logo {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .brand-logo i {
        font-size: 40px;
    }
    
    .brand-section h1 {
        font-size: 28px;
        margin-bottom: 15px;
        font-weight: 600;
    }
    
    .brand-section p {
        font-size: 16px;
        line-height: 1.6;
        opacity: 0.9;
    }
    
    .register-form {
        flex: 1.5;
        padding: 40px;
    }
    
    .form-header {
        margin-bottom: 30px;
    }
    
    .form-header h2 {
        font-size: 24px;
        color: var(--dark);
        margin-bottom: 10px;
    }
    
    .form-header p {
        color: var(--gray);
        font-size: 15px;
    }
    
    .input-group {
        margin-bottom: 20px;
        position: relative;
    }
    
    .input-group input, .input-group select {
        width: 100%;
        padding: 14px 16px 14px 45px;
        border: 1px solid #e1e5eb;
        border-radius: var(--border-radius);
        font-size: 15px;
        transition: var(--transition);
    }
    
    .input-group input:focus, .input-group select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
    }
    
    .input-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-size: 16px;
    }
    
    .password-toggle {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        cursor: pointer;
        font-size: 16px;
    }
    
    .btn {
        width: 100%;
        padding: 14px;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: var(--border-radius);
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        margin-top: 10px;
    }
    
    .btn:hover {
        background: var(--secondary);
        transform: translateY(-2px);
    }
    
    .message {
        padding: 12px 16px;
        border-radius: var(--border-radius);
        margin-bottom: 20px;
        font-size: 14px;
        display: flex;
        align-items: center;
    }
    
    .message.success {
        background: rgba(76, 201, 240, 0.15);
        color: #0a7ea6;
        border-left: 4px solid var(--success);
    }
    
    .message.error {
        background: rgba(230, 57, 70, 0.15);
        color: var(--danger);
        border-left: 4px solid var(--danger);
    }
    
    .message i {
        margin-right: 8px;
        font-size: 16px;
    }
    
    .login-link {
        text-align: center;
        margin-top: 25px;
        color: var(--gray);
        font-size: 15px;
    }
    
    .login-link a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
    }
    
    .login-link a:hover {
        color: var(--secondary);
        text-decoration: underline;
    }
    
    .password-strength {
        height: 5px;
        background: #e1e5eb;
        border-radius: 3px;
        margin-top: 8px;
        overflow: hidden;
    }
    
    .strength-meter {
        height: 100%;
        width: 0;
        border-radius: 3px;
        transition: var(--transition);
    }
    
    .strength-weak {
        background: #e63946;
        width: 33%;
    }
    
    .strength-medium {
        background: #f9c74f;
        width: 66%;
    }
    
    .strength-strong {
        background: #4cc9f0;
        width: 100%;
    }
    
    .password-criteria {
        font-size: 12px;
        color: var(--gray);
        margin-top: 5px;
    }
    
    @media (max-width: 768px) {
        .register-container {
            flex-direction: column;
        }
        
        .brand-section {
            padding: 30px 20px;
        }
        
        .register-form {
            padding: 30px 20px;
        }
    }
</style>
</head>
<body>
<div class="register-container">
    <div class="brand-section">
        <div class="brand-logo">
            <i class="fas fa-lock"></i>
        </div>
        <h1>Create Your Account</h1>
        <p>Join our community and access exclusive features and content tailored for your needs.</p>
    </div>
    
    <div class="register-form">
        <div class="form-header">
            <h2>Register</h2>
            <p>Please fill in your details to create an account</p>
        </div>
        
        <?php if(!empty($message)): 
            $messageClass = strpos($message, '✅') !== false ? 'success' : 'error';
        ?>
            <div class="message <?php echo $messageClass; ?>">
                <i class="fas <?php echo $messageClass === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" id="registrationForm">
            <div class="input-group">
                <i class="input-icon fas fa-user"></i>
                <input type="text" name="username" placeholder="Username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
            </div>
            
            <div class="input-group">
                <i class="input-icon fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
            </div>
            
            <div class="input-group">
                <i class="input-icon fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <span class="password-toggle" id="passwordToggle">
                    <i class="fas fa-eye"></i>
                </span>
                <div class="password-strength">
                    <div class="strength-meter" id="strengthMeter"></div>
                </div>
            </div>
            
            <div class="input-group">
                <i class="input-icon fas fa-user-tag"></i>
                <select name="role" required>
                    <option value="">Select Role</option>
                    <option value="admin" <?php echo (isset($role) && $role == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    <option value="company" <?php echo (isset($role) && $role == 'company') ? 'selected' : ''; ?>>Company</option>
                    <option value="customer" <?php echo (isset($role) && $role == 'customer') ? 'selected' : ''; ?>>Customer</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Create Account</button>
        </form>
        
        <p class="login-link">Already have an account? <a href="./login.php">Sign In</a></p>
    </div>
</div>

<script>
    // Password visibility toggle
    const passwordToggle = document.getElementById('passwordToggle');
    const passwordInput = document.getElementById('password');
    const strengthMeter = document.getElementById('strengthMeter');
    
    passwordToggle.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Toggle eye icon
        const eyeIcon = this.querySelector('i');
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });
    
    // Password strength indicator
    

</script>
</body>
</html>