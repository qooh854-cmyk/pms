<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

// --- Delete Logic ---
if(isset($_GET['cashier_id'])){
    
    // 1. ID ko get karein
    $id = $_GET['cashier_id'];

    // 2. Security: SQL Injection se bachne ke liye ID ko clean karein
    // Agar $con undefined aa raha hai to connect_db.php check karein
    $id = mysqli_real_escape_string($con, $id);

    // 3. Delete Query (Fixed MySQLi)
    $sql = "DELETE FROM cashier WHERE cashier_id='$id'";
    
    if(mysqli_query($con, $sql)){
        // Success: Wapas admin_cashier.php par bhej dein
        header("location:admin_cashier.php");
    } else {
        // Error: Agar delete nahi hua to error dikhayein
        echo "Error deleting record: " . mysqli_error($con);
    }

} else {
    // Agar ID nahi mili to wapas bhej dein
    header("location:admin_cashier.php");
}
?>