<?php
include 'db.php';

if (isset($_POST['register'])) {
	
	//Retrieve data from the input form and use htmlspecialchars for security to prevent XSS.
    $fullname = htmlspecialchars($_POST['fullname']);
    $username = htmlspecialchars($_POST['username']);
    $phone    = htmlspecialchars($_POST['phone']);
	
	//Use password_hash to convert the password into a encrypted form.
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

	//Prepare an SQL statement to insert new user data into the ‘users’ table.
    $sql = "INSERT INTO users (fullname, username, password, phone, role) VALUES (?, ?, ?, ?, ?)";
	
	//Use a ‘Prepared Statement’ to prevent SQL Injection attacks.
    $stmt = mysqli_prepare($conn, $sql);
	
	//Bind variables to the SQL parameters.
    mysqli_stmt_bind_param($stmt, "sssss", $fullname, $username, $password, $phone, $role);
    
	//Execute the SQL statement
    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Registration Successful!'); window.location='login.php';</script>";
    }else {
        echo "<script>alert('Registration failed. Please try again.');</script>";
	}
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Putrajaya Wonderland</title>
    <style>
        body { 
			font-family: 'Segoe UI', sans-serif; 
			background: #f0f2f5; 
			display: flex; 
			justify-content: center; 
			align-items: center; 
			height: 100vh; margin: 0; }
		
        .container { 
			background: white; 
			padding: 30px; 
			border-radius: 12px; 
			box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
			width: 350px; }
		
        h2 { 
			color: #003366; 
			text-align: center; 
			margin-bottom: 20px; }
			
        input, select { 
			width: 100%; 
			padding: 12px; 
			margin: 8px 0; 
			border: 1px solid #ddd; 
			border-radius: 6px; 
			box-sizing: border-box; }
		
        button { 
			width: 100%; 
			padding: 12px; 
			background: #003366; 
			color: white; 
			border: none; 
			border-radius: 6px; 
			cursor: pointer; 
			font-weight: bold; 
			transition: 0.3s; }
		
        button:hover { background: #0055aa; }
		
        .footer-link { text-align: center; margin-top: 15px; font-size: 14px; }
        .footer-link a { color: #003366; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Register Account</h2>
        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role">
                <option value="customer">Customer</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="register">REGISTER</button>
        </form>
        <div class="footer-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>