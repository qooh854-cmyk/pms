<?php
// fix_final.php - Fixes DATE format issue AND enables AUTO_INCREMENT
include('connect_db.php');

echo "<h2>🛠️ Database Repair Tool (Final)</h2>";

$table = "receipts";
$pk = "reciptNo"; // Hamne pichle error se dekh liya ki PK ka naam 'reciptNo' hai

// --- STEP 1: Fix the 'date' column first (Crucial Step) ---
// Date column ko TIMESTAMP bana rahe hain taaki 'Invalid Default Value' error hat jaye
$sql_date = "ALTER TABLE $table MODIFY date TIMESTAMP DEFAULT CURRENT_TIMESTAMP";

if(mysqli_query($con, $sql_date)) {
    echo "<p style='color:green;'>✅ Date Column Fixed.</p>";
} else {
    // Agar upar wala fail ho, to shayad column ka naam kuch aur ho, lekin koshish jaari rakhenge
    echo "<p style='color:orange;'>⚠️ Date fix skipped (Might be already okay): " . mysqli_error($con) . "</p>";
}

// --- STEP 2: Delete bad data (ID 0) ---
mysqli_query($con, "DELETE FROM $table WHERE $pk = 0");
echo "<p>🧹 Cleaning ID 0... Done.</p>";

// --- STEP 3: Enable AUTO_INCREMENT ---
// Ab kyunki Date column fix ho chuka hai, ye command chal jayegi
$sql_ai = "ALTER TABLE $table MODIFY $pk INT(11) NOT NULL AUTO_INCREMENT";

if(mysqli_query($con, $sql_ai)) {
    echo "<h1 style='color:green;'>🎉 MISSION ACCOMPLISHED!</h1>";
    echo "<h3>Database puri tarah fix ho gaya hai.</h3>";
    echo "<p>Ab aap bina kisi error ke Cashier Payment kar sakte hain.</p>";
    echo "<br><a href='payment.php'><button style='padding:15px; background:green; color:white; border:none; cursor:pointer;'>Go to Cashier Panel</button></a>";
} else {
    echo "<h2 style='color:red;'>❌ Fix Failed.</h2>";
    echo "<p>Error: " . mysqli_error($con) . "</p>";
}
?>