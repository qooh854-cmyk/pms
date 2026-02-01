<?php
// 1. Data for Pie Chart (Stock by Category)
// हम पता करेंगे कि Tablet, Syrup, Injection आदि की कितनी दवाइयां स्टॉक में हैं
$cat_query = mysqli_query($con, "SELECT category, COUNT(*) as count FROM stock GROUP BY category");
$cat_label = [];
$cat_data = [];

while($row = mysqli_fetch_array($cat_query)){
    $cat_label[] = $row['category'];
    $cat_data[] = $row['count'];
}

// 2. Data for Bar Chart (Monthly Sales from Receipts)
// हम चेक करेंगे कि रसीदों (Receipts) के आधार पर कमाई कितनी हुई
// नोट: अगर receipts टेबल खाली है तो ग्राफ खाली दिखेगा
$sales_query = mysqli_query($con, "SELECT DATE_FORMAT(date, '%d-%b') as day, SUM(total) as total FROM receipts GROUP BY DATE(date) ORDER BY date DESC LIMIT 7");
$sales_label = [];
$sales_data = [];

while($row = mysqli_fetch_array($sales_query)){
    $sales_label[] = $row['day'];
    $sales_data[] = $row['total'];
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .charts-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }
    .chart-card {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border-top: 4px solid #3498db;
    }
    h3.chart-title {
        margin-bottom: 15px;
        color: #555;
        font-size: 16px;
        text-align: center;
    }
    /* Mobile Responsive */
    @media (max-width: 768px) {
        .charts-container { grid-template-columns: 1fr; }
    }
</style>

<div class="charts-container">
    
    <div class="chart-card">
        <h3 class="chart-title"><i class="fas fa-chart-pie"></i> Medicine Categories</h3>
        <canvas id="stockChart"></canvas>
    </div>

    <div class="chart-card" style="border-top-color: #27ae60;">
        <h3 class="chart-title"><i class="fas fa-chart-bar"></i> Last 7 Days Sales (₹)</h3>
        <canvas id="salesChart"></canvas>
    </div>

</div>

<script>
// --- Configuration for Pie Chart ---
const ctx1 = document.getElementById('stockChart').getContext('2d');
new Chart(ctx1, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($cat_label); ?>,
        datasets: [{
            data: <?php echo json_encode($cat_data); ?>,
            backgroundColor: [
                '#3498db', '#e74c3c', '#f1c40f', '#2ecc71', '#9b59b6', '#34495e'
            ],
            borderWidth: 1
        }]
    }
});

// --- Configuration for Bar Chart ---
const ctx2 = document.getElementById('salesChart').getContext('2d');
new Chart(ctx2, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_reverse($sales_label)); ?>, // Reverse to show Oldest -> Newest
        datasets: [{
            label: 'Revenue (₹)',
            data: <?php echo json_encode(array_reverse($sales_data)); ?>,
            backgroundColor: '#27ae60',
            borderColor: '#219150',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>