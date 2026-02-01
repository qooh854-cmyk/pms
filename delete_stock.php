<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

// --- Delete Logic ---
if(isset($_GET['stock_id'])){
    
    // 1. ID Receive & Sanitize
    $id = $_GET['stock_id'];
    $id = mysqli_real_escape_string($con, $id);

    // 2. Delete Query (Fixed MySQLi)
    // Agar aapke paas alag-alag tables hain (stock_np, stock_dr etc), to niche wali lines uncomment karein:
    
    // mysqli_query($con, "DELETE FROM stock_np WHERE stock_id='$id'");
    // mysqli_query($con, "DELETE FROM stock_ca WHERE stock_id='$id'");
    // mysqli_query($con, "DELETE FROM stock_dr WHERE stock_id='$id'");

    // Main Table Delete
    $sql = "DELETE FROM stock WHERE stock_id='$id'";
    
    if(mysqli_query($con, $sql)){
        // Success
        header("location:stock_pharmacist.php");
    } else {
        // Error
        echo "Error deleting record: " . mysqli_error($con);
    }

} else {
    header("location:stock_pharmacist.php");
}
?>