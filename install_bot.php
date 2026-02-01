<?php
// install_bot.php - Automatiaclly adds Chatbot to all main pages
echo "<h2>🤖 AI Chatbot Auto-Installer</h2>";
echo "<p>Checking files to add the floating bot...</p><hr>";

// 1. In files mein hum bot add karenge
$target_files = [
    'admin.php',
    'pharmacist.php',
    'cashier.php',
    'manager.php',
    'stock.php',
    'stock_pharmacist.php'
];

$bot_code = "\n\n\n<?php include('chatbot.php'); ?>\n";

foreach ($target_files as $file) {
    if (file_exists($file)) {
        // File padho
        $content = file_get_contents($file);

        // Check karo ki bot pehle se to nahi hai?
        if (strpos($content, 'chatbot.php') !== false) {
            echo "<p style='color:orange;'>⚠️ <b>$file</b>: Chatbot pehle se added hai. (Skipped)</p>";
        } else {
            // Agar </body> tag mil jaye to uske thik upar lagao
            if (strpos($content, '</body>') !== false) {
                $new_content = str_replace('</body>', $bot_code . "</body>", $content);
            } else {
                // Agar </body> nahi mile (kabhi kabhi hota hai), to file ke end mein laga do
                $new_content = $content . $bot_code;
            }

            // Save karo
            if (file_put_contents($file, $new_content)) {
                echo "<p style='color:green;'>✅ <b>$file</b>: Chatbot successfully add ho gaya!</p>";
            } else {
                echo "<p style='color:red;'>❌ <b>$file</b>: Permission error (Save nahi hua).</p>";
            }
        }
    } else {
        echo "<p style='color:gray;'>❌ <b>$file</b>: Ye file mili hi nahi (Not Found).</p>";
    }
}

echo "<hr><h3>🎉 Mission Complete!</h3>";
echo "<p>Ab apne kisi bhi dashboard par jakar dekhein, Blue Robot aa gaya hoga.</p>";
echo "<a href='admin.php'><button style='padding:10px; background:blue; color:white; cursor:pointer;'>Check Admin Panel</button></a>";
?>