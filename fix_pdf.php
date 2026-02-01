<?php
// fix_pdf.php - यह स्क्रिप्ट ऑटोमैटिकली आपकी TCPDF फाइल को ठीक कर देगी

// 1. नई फाइल का पता (GitHub Link)
$url = 'https://raw.githubusercontent.com/tecnickcom/TCPDF/main/tcpdf.php';

// 2. आपकी पुरानी फाइल का पता
$path = __DIR__ . '/tcpdf/tcpdf.php';

echo "<h3>TCPDF फिक्स किया जा रहा है...</h3>";

// 3. इंटरनेट से नई फाइल डाउनलोड करना
$new_code = file_get_contents($url);

if ($new_code === false) {
    die("<h2 style='color:red'>❌ Error: इंटरनेट नहीं चल रहा!</h2><p>कृपया इंटरनेट कनेक्ट करें और रिफ्रेश करें।</p>");
}

// 4. पुरानी फाइल को नई से बदलना
if (file_put_contents($path, $new_code)) {
    echo "<h2 style='color:green'>✅ बधाई हो! एरर ठीक हो गया है।</h2>";
    echo "<p>अब आप <b>Invoice Generate</b> कर सकते हैं। इस फाइल की अब जरूरत नहीं है।</p>";
    echo "<a href='payment.php'><button>Go Back to Payment</button></a>";
} else {
    echo "<h2 style='color:red'>❌ Error: फाइल सेव नहीं हो पाई।</h2>";
    echo "<p>फोल्डर चेक करें: $path</p>";
}
?>