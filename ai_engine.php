<?php
// ai_engine.php - HUD MODE (List Only, No Paragraphs)
session_start();
include_once('connect_db.php');
error_reporting(0); 
header('Content-Type: application/json');

// 1. Get User Question
$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true);
$user_msg = isset($data['question']) ? $data['question'] : '';

if(!$user_msg){ echo json_encode(['reply' => "• 🟢 System Ready\n• ⚡ Waiting for command..."]); exit(); }

// ==================================================
// 🔍 DATA MINING
// ==================================================
$today = date('Y-m-d');

// 1. Sales & Footfall
$sales_q = mysqli_query($con, "SELECT SUM(total) as val, COUNT(*) as bills FROM receipts WHERE DATE(date) = '$today'");
$sales_row = mysqli_fetch_array($sales_q);
$sales_today = $sales_row['val'] ? number_format($sales_row['val'], 2) : "0.00";
$total_bills = $sales_row['bills']; 

// 2. Top Seller
$top_q = mysqli_query($con, "SELECT s.drug_name, SUM(i.quantity) as total_sold FROM invoice_details i JOIN stock s ON i.drug = s.stock_id JOIN invoice inv ON i.invoice = inv.invoice_id WHERE DATE(inv.date) = '$today' GROUP BY s.drug_name ORDER BY total_sold DESC LIMIT 1");
$top_row = mysqli_fetch_array($top_q);
$top_selling = $top_row ? $top_row['drug_name'] : "None";

// 3. Trends (Last 7 Days)
$trend_q = mysqli_query($con, "SELECT SUM(total) as val FROM receipts WHERE date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
$trend_row = mysqli_fetch_array($trend_q);
$weekly_sales = $trend_row['val'] ? $trend_row['val'] : 0;
$avg = number_format($weekly_sales / 7, 2); 

// 4. Alerts
$low_q = mysqli_query($con, "SELECT count(*) as c FROM stock WHERE quantity < 10");
$low_c = mysqli_fetch_array($low_q)['c'];
$exp_q = mysqli_query($con, "SELECT count(*) as c FROM stock WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 90 DAY)");
$exp_c = mysqli_fetch_array($exp_q)['c'];

// ==================================================
// 🤖 AI CONFIGURATION
// ==================================================
$apiKey = 'AIzaSyDZPCmOdxeMvNVt6JkGYrZXy5fo5EK9zDw'; 

// Auto-Model Selection
function getWorkingModel($key) {
    $url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . $key;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $resp = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($resp, true);
    $bestModel = "models/gemini-1.5-flash"; 
    if(isset($data['models'])){
        foreach($data['models'] as $model){
            if(in_array("generateContent", $model['supportedGenerationMethods'])){
                if(strpos($model['name'], 'flash') !== false){ return $model['name']; }
                if(strpos($model['name'], 'gemini-pro') !== false){ $bestModel = $model['name']; }
            }
        }
    }
    return $bestModel;
}
$modelName = getWorkingModel($apiKey);
$url = "https://generativelanguage.googleapis.com/v1beta/" . $modelName . ":generateContent?key=" . $apiKey;

// 🔥 HUD PROMPT (Strict List Format) 🔥
$system_prompt = "
ROLE: You are a Digital Dashboard Interface.
USER REQUIREMENT: No sentences. No paragraphs. ONLY bulleted lists. Quick Data.

--- LIVE METRICS ---
- Today Sales: Rs. $sales_today
- Footfall: $total_bills
- Avg Sales (7-Day): Rs. $avg
- Top Item: $top_selling
- Alerts: Low Stock ($low_c items), Expiring ($exp_c items)

USER QUESTION: '$user_msg'

INSTRUCTIONS:
1. Provide the answer in a clean LIST format.
2. Use bold keys (**Key:**).
3. Use emojis for visual cues.
4. Keep it ultra-short.

EXAMPLE OUTPUT FORMAT:
• 💰 **Sales:** Rs. 5000
• 📈 **Status:** High Growth
• 🚀 **Action:** Restock Item X
";

$postData = [ "contents" => [ [ "parts" => [ ["text" => $system_prompt] ] ] ] ];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
if(isset($result['candidates'][0]['content']['parts'][0]['text'])){
    $reply = $result['candidates'][0]['content']['parts'][0]['text'];
    // Clean formatting
    $reply = str_replace("**", "<b>", $reply);
    $reply = str_replace("b>", "</b>", $reply);
    $reply = str_replace("* ", "<br>• ", $reply); // Force new lines
    echo json_encode(['reply' => $reply]);
} else {
    echo json_encode(['reply' => "• 🔴 **Error:** Data Unavailable\n• 🔄 **Action:** Retry"]);
}
?>