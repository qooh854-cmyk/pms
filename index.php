<?php
include_once 'connect_db.php';
session_start();

// --- LOGIC: Check Cookies for "Remember Me" ---
$cookie_username = "";
$cookie_password = "";
$remember_check = "";

if(isset($_COOKIE['pms_username']) && isset($_COOKIE['pms_password'])) {
    $cookie_username = $_COOKIE['pms_username'];
    $cookie_password = $_COOKIE['pms_password'];
    $remember_check = "checked";
}

// --- LOGIC: Login Process ---
if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $position = $_POST['position'];
    
    // "Remember Me" Checkbox Handling
    if(!empty($_POST["remember_me"])) {
        // Set Cookies for 30 Days
        setcookie("pms_username", $username, time() + (86400 * 30), "/");
        setcookie("pms_password", $password, time() + (86400 * 30), "/"); // Note: In real production, encrypt this!
    } else {
        // Clear Cookies if unchecked
        setcookie("pms_username", "", time() - 3600, "/");
        setcookie("pms_password", "", time() - 3600, "/");
    }

    // Database Check
    $table_name = strtolower($position); // Admin, Pharmacist, etc.
    if($table_name == 'admin') {
        $sql = "SELECT admin_id, username FROM admin WHERE username='$username' AND password='$password'";
    } else {
        $sql = "SELECT * FROM $table_name WHERE username='$username' AND password='$password'";
    }

    $result = mysqli_query($con, $sql);
    
    if($result && mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_array($result);
        
        // Set Session
        $_SESSION['username'] = $row['username'];
        if($table_name == 'admin') $_SESSION['admin_id'] = $row[0];
        elseif($table_name == 'pharmacist') { $_SESSION['pharmacist_id'] = $row[0]; $_SESSION['first_name'] = $row['first_name']; $_SESSION['last_name'] = $row['last_name']; }
        elseif($table_name == 'manager') { $_SESSION['manager_id'] = $row[0]; $_SESSION['first_name'] = $row['first_name']; $_SESSION['last_name'] = $row['last_name']; }
        elseif($table_name == 'cashier') { $_SESSION['cashier_id'] = $row[0]; $_SESSION['first_name'] = $row['first_name']; $_SESSION['last_name'] = $row['last_name']; }

        // Redirect based on Role
        header("location: ".strtolower($position).".php");
    } else {
        $error = "Invalid Username or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Pharmacy System</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* PROFESSIONAL CLEAN THEME */
    body {
        background-color: #f3f4f6;
        font-family: 'Inter', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    
    .login-wrapper {
        display: flex;
        background: white;
        width: 900px;
        height: 550px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    /* Left Side - Image/Branding */
    .brand-section {
        flex: 1;
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px;
        text-align: center;
    }
    
    .brand-section h1 { font-size: 32px; margin-bottom: 10px; }
    .brand-section p { opacity: 0.8; line-height: 1.6; }
    .brand-section i { font-size: 80px; margin-bottom: 20px; color: #a9dfbf; }

    /* Right Side - Form */
    .form-section {
        flex: 1;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .form-section h2 { margin-bottom: 5px; color: #333; }
    .subtitle { color: #888; font-size: 14px; margin-bottom: 30px; }

    .input-box { position: relative; margin-bottom: 20px; }
    .input-box i { position: absolute; left: 15px; top: 14px; color: #aaa; }
    .input-box input, .input-box select {
        width: 100%;
        padding: 12px 12px 12px 45px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        transition: 0.3s;
        box-sizing: border-box;
    }
    .input-box input:focus { border-color: #3498db; outline: none; }

    /* Remember Me Checkbox */
    .options { display: flex; align-items: center; margin-bottom: 25px; font-size: 14px; color: #555; }
    .options input { margin-right: 8px; cursor: pointer; }

    .btn-login {
        width: 100%;
        padding: 12px;
        background: #3498db;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-login:hover { background: #2980b9; }

    .error-msg {
        background: #fde8e8; color: #c81e1e;
        padding: 10px; border-radius: 5px;
        font-size: 13px; margin-bottom: 15px;
        text-align: center; border: 1px solid #f8b4b4;
    }
</style>
</head>
<body>

    <div class="login-wrapper">
        <div class="brand-section">
            <i class="fas fa-clinic-medical"></i>
            <h1>PMS Pro</h1>
            <p>Advanced Pharmacy Management System<br>Secure. Efficient. Reliable.</p>
        </div>

        <div class="form-section">
            <h2>Welcome Back</h2>
            <p class="subtitle">Please login to your account</p>

            <?php if(isset($error)) { echo "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> $error</div>"; } ?>

            <form method="post" action="index.php">
                <div class="input-box">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required value="<?php echo $cookie_username; ?>">
                </div>

                <div class="input-box">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required value="<?php echo $cookie_password; ?>">
                </div>

                <div class="input-box">
                    <i class="fas fa-user-tag"></i>
                    <select name="position" required>
                        <option value="Admin">Admin</option>
                        <option value="Manager">Manager</option>
                        <option value="Pharmacist">Pharmacist</option>
                        <option value="Cashier">Cashier</option>
                    </select>
                </div>

                <div class="options">
                    <input type="checkbox" name="remember_me" id="rem" <?php echo $remember_check; ?>>
                    <label for="rem">Remember me for 30 days</label>
                </div>

                <button type="submit" name="submit" class="btn-login">LOGIN NOW</button>
            </form>
        </div>
    </div>

</body>
</html>