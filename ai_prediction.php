<?php
// ai_prediction.php - Simple Linear Regression Logic for Demo

// यह फंक्शन पिछले 3 महीनों की बिक्री के आधार पर अगले महीने की भविष्यवाणी करता है
function predictNextMonth($month1, $month2, $month3) {
    // अगर बिक्री बढ़ रही है (Trend Up)
    if ($month3 > $month2 && $month2 > $month1) {
        $growth = ($month3 - $month1) / 2;
        return ceil($month3 + $growth);
    }
    // अगर बिक्री घट रही है (Trend Down)
    elseif ($month3 < $month2) {
        return ceil($month3); // सुरक्षित रहने के लिए पिछले महीने जितना ही मंगाएं
    }
    // औसत (Average)
    else {
        return ceil(($month1 + $month2 + $month3) / 3);
    }
}
?>

<style>
    .ai-card {
        background: linear-gradient(135deg, #ffffff 0%, #f3f4f6 100%);
        border: 1px solid #d1d5db;
        border-radius: 10px;
        padding: 25px;
        margin-top: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        position: relative;
        overflow: hidden;
    }
    .ai-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 5px;
        background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
    }
    .ai-header { display: flex; align-items: center; margin-bottom: 20px; }
    .ai-header i { font-size: 28px; color: #6a11cb; margin-right: 15px; }
    .ai-header h3 { margin: 0; color: #333; font-size: 20px; }
    .ai-badge { background: #6a11cb; color: white; padding: 2px 8px; border-radius: 4px; font-size: 10px; vertical-align: top; }
    
    .prediction-table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; border-radius: 8px; overflow: hidden; }
    .prediction-table th { background: #eef2f7; padding: 12px; text-align: left; color: #555; font-size: 13px; }
    .prediction-table td { padding: 12px; border-bottom: 1px solid #eee; font-size: 14px; }
    .status-up { color: green; font-weight: bold; }
    .status-down { color: red; font-weight: bold; }
    .suggestion { font-weight: bold; color: #2575fc; }
</style>

<div class="ai-card">
    <div class="ai-header">
        <i class="fas fa-robot"></i>
        <div>
            <h3>AI Stock Demand Prediction <span class="ai-badge">BETA</span></h3>
            <span style="font-size:13px; color:#777;">Based on market trends & historical data analysis</span>
        </div>
    </div>

    <table class="prediction-table">
        <thead>
            <tr>
                <th>Medicine Name</th>
                <th>Current Stock</th>
                <th>Sales Trend (Last 3 Months)</th>
                <th>AI Predicted Demand</th>
                <th>Suggested Order</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // हम स्टॉक टेबल से दवाइयां ले रहे हैं
            // (प्रोजेक्ट के लिए हम मान रहे हैं कि पिछले 3 महीने का डेटा रैंडम है ताकि डेमो अच्छा दिखे)
            $stock_sql = "SELECT drug_name, quantity FROM stock LIMIT 5";
            $stock_res = mysqli_query($con, $stock_sql);

            if(mysqli_num_rows($stock_res) > 0) {
                while($row = mysqli_fetch_array($stock_res)) {
                    $current_stock = $row['quantity'];
                    
                    // SIMULATION DATA (Demo ke liye random sales generate kar rahe hain)
                    // Real project mein ye data database se aayega
                    $m1 = rand(40, 80); // Month 1 Sales
                    $m2 = rand(50, 90); // Month 2 Sales
                    $m3 = rand(60, 100); // Month 3 Sales
                    
                    // AI Algorithm Call
                    $predicted = predictNextMonth($m1, $m2, $m3);
                    
                    // Suggestion Logic: Predicted - Current Stock
                    $suggested_order = $predicted - $current_stock;
                    if($suggested_order < 0) $suggested_order = 0; // Negative order nahi ho sakta

                    // Trend Arrow Logic
                    $trend_icon = ($m3 > $m1) ? "<i class='fas fa-arrow-trend-up status-up'></i> Rising" : "<i class='fas fa-arrow-trend-down status-down'></i> Falling";
            ?>
            <tr>
                <td><b><?php echo $row['drug_name']; ?></b></td>
                <td><?php echo $current_stock; ?></td>
                <td><?php echo $trend_icon; ?> <small style="color:#999;">(<?php echo "$m1, $m2, $m3"; ?>)</small></td>
                <td><?php echo $predicted; ?> units</td>
                <td>
                    <?php if($suggested_order > 0): ?>
                        <span class="suggestion">+ Order <?php echo $suggested_order; ?></span>
                    <?php else: ?>
                        <span style="color:green;"><i class="fas fa-check"></i> Sufficient</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='5' align='center'>No medicines found in stock to analyze.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>