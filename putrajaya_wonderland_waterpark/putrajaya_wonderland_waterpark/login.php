<?php
session_start();
include 'db.php';

/// --- LOGIN PROCESS (TRIGGERED ON LOGIN BUTTON CLICK) ---
if (isset($_POST['login'])) {
	
	// Sanitize inputs and store password for verification
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

	// --- DATA RETRIEVAL (SECURE PREPARED STATEMENT) ---
    // Fetch user details from the database based on the provided username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Store the database result into an associative array named $user
    $user = $result->fetch_assoc();

	// --- PASSWORD VERIFICATION & SESSION STORAGE ---
    // Verify if the user exists and the entered password matches the hashed password in the DB
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['fullname'] = $user['fullname']; 
        $_SESSION['phone'] = $user['phone'];

        // --- ROLE-BASED REDIRECTION ---
		// Direct users to different pages based on their access level (Admin vs Customer)
        if ($user['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } else {
            header("Location: booking_form.php");
        }
        exit();
    } else {
        $error = "Username or Password is incorrect!";
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Login - Putrajaya Wonderland</title>
    <style>
        body { 
			font-family: 'Segoe UI', sans-serif; 
			background: #f0f2f5; display: flex; 
			justify-content: center; 
			align-items: center; 
			height: 100vh; 
			margin: 0; }
		
        .container { 
			background: white; 
			padding: 40px; 
			border-radius: 12px; 
			box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
			width: 350px; 
			text-align: center; }
		
        h2 { color: #003366; margin-bottom: 5px; }
		
        p { color: #666; margin-bottom: 25px; font-size: 14px; }
		
        input { 
			width: 100%; 
			padding: 12px; 
			margin: 10px 0; 
			border: 1px solid #ddd; 
			border-radius: 6px; 
			box-sizing: border-box; }
		
        button { 
			width: 100%; 
			padding: 12px; 
			background: #003366; 
			color: white; 
			border: none; 
			border-radius:6px; 
			cursor: pointer; 
			font-weight: bold; 
			margin-top: 10px; 
			transition: 0.3s; }
		
        button:hover { background: #0055aa; }
		
        .error-msg { 
			color: #d9534f; 
			margin-bottom: 15px; 
			font-size: 14px; 
			background: #fdf2f2; 
			padding: 10px; 
			border-radius: 5px; 
			border: 1px solid #f9d6d5; }
		
        .footer-link { margin-top: 20px; font-size: 14px; }
        .footer-link a { color: #003366; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <p>Putrajaya Wonderland Waterpark</p>
        
        <?php if(isset($error)): ?>
            <div class='error-msg'><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">LOGIN</button>
        </form>
        <div class="footer-link">
            Don't have an account? <a href="register.php">Register</a>
        </div>
    </div>
</body>
</html>