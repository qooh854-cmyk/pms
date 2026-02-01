<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

// --- Delete Logic ---
if(isset($_GET['prescription_id'])){
    
    // 1. ID receive karein
    $id = $_GET['prescription_id'];

    // 2. Security: Input ko sanitize karein (SQL Injection se bachne ke liye)
    $id = mysqli_real_escape_string($con, $id);

    // 3. Delete Query (Fixed MySQLi)
    $sql = "DELETE FROM prescription WHERE prescription_id='$id'";
    
    if(mysqli_query($con, $sql)){
        // Success: Wapas prescription page par bhej dein
        header("location:prescription.php");
    } else {
        // Error handling
        echo "Error deleting record: " . mysqli_error($con);
    }

} else {
    // Agar ID nahi mili to wapas bhej dein
    header("location:prescription.php");
}
?>