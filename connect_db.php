<?php
error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

// यहाँ डेटाबेस का नाम ध्यान से चेक करें। 
// अगर आपने phpMyAdmin में डेटाबेस का नाम 'pms' रखा है, तो नीचे 'pharmacyms' हटाकर 'pms' लिखें।
$dbname = 'pharmacyms'; 

$con = mysqli_connect('localhost', 'root', '', $dbname);

if (!$con) {
    die("cannot connect to server: " . mysqli_connect_error());
}
?>