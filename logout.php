<?php
session_start();

// 1. सारे सेशन वेरिएबल्स को खाली करें
$_SESSION = array();

// 2. सेशन कुकी को डिलीट करें (यह सिक्योरिटी के लिए बहुत ज़रूरी है)
// इससे ब्राउज़र को पता चलता है कि लॉगिन खत्म हो गया है
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. सेशन को पूरी तरह नष्ट (Destroy) करें
session_destroy();

// 4. लॉगिन पेज पर वापस भेजें
header("Location: index.php");
exit();
?>