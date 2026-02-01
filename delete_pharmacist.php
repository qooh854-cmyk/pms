<?php
session_start();
include_once('connect_db.php');

// --- Security Check ---
if(!isset($_SESSION['username'])){
    header("location:index.php");
    exit();
}

// --- Delete Logic ---
if(isset($_GET['pharmacist_id'])){
    
    // 1. ID receive karein
    $id = $_GET['pharmacist_id'];

    // 2. Security: Input ko sanitize karein (SQL Injection se bachne ke liye)
    // Check karein ki $con variable connect_db.php se aa raha hai
    $id = mysqli_real_escape_string($con, $id);

    // 3. Delete Query (Fixed MySQLi)
    $sql = "DELETE FROM pharmacist WHERE pharmacist_id='$id'";
    
    if(mysqli_query($con, $sql)){
        // Success: Wapas admin page par bhej dein
        header("location:admin_pharmacist.php");
    } else {
        // Error handling
        echo "Error deleting record: " . mysqli_error($con);
    }

} else {
    // Agar ID nahi mili to wapas bhej dein
    header("location:admin_pharmacist.php");
}
?>