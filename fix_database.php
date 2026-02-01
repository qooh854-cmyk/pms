<?php
// fix_database.php - Automatically fix the "Duplicate Entry 0" error
include('connect_db.php');

echo "<h2>🛠️ Database Repair Tool</h2>";

// 1. Table ka naam
$table = "receipts";

// 2. Pata lagana ki Primary Key column ka naam kya hai (id, receipt_id, etc.)
$sql = "SHOW KEYS FROM $table WHERE Key_name = 'PRIMARY'";
$result = mysqli_query($con, $sql);

if($row = mysqli_fetch_array($result)) {
    $pk_column = $row['Column_name'];
    echo "<p>✅ Primary Key Column Found: <b>$pk_column</b></p>";

    // 3. Jis row ki ID 0 hai use delete karo (Kyunki ye duplicate error de rahi hai)
    $clean_sql = "DELETE FROM $table WHERE $pk_column = 0";
    if(mysqli_query($con, $clean_sql)) {
        echo "<p>🧹 Cleaning stuck data (ID 0)... Done.</p>";
    }

    // 4. AUTO_INCREMENT enable karo (Sabse Main Fix)
    $fix_sql = "ALTER TABLE $table MODIFY $pk_column INT(11) NOT NULL AUTO_INCREMENT";
    
    if(mysqli_query($con, $fix_sql)) {
        echo "<h3 style='color:green;'>🎉 Success! Database Fix Ho Gaya Hai.</h3>";
        echo "<p>Ab 'Duplicate Entry' wala error nahi aayega.</p>";
        echo "<a href='payment.php'><button style='padding:10px; cursor:pointer;'>Go Back to Payment</button></a>";
    } else {
        echo "<h3 style='color:red;'>❌ Fix Failed. Error: " . mysqli_error($con) . "</h3>";
    }

} else {
    echo "<h3 style='color:red;'>❌ Error: 'receipts' table nahi mili ya usme Primary Key nahi hai.</h3>";
}
?>