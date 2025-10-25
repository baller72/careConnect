<?php
session_start();

echo "<h2>Session Test</h2>";

if (isset($_SESSION['user_id'])) {
    echo "<p>User ID in session: " . $_SESSION['user_id'] . "</p>";
    echo "<p>User Name in session: " . ($_SESSION['user_name'] ?? 'N/A') . "</p>";
    echo "<p>First Name in session: " . ($_SESSION['first_name'] ?? 'N/A') . "</p>";
    echo "<p>Last Name in session: " . ($_SESSION['last_name'] ?? 'N/A') . "</p>";
} else {
    echo "<p style='color: red;'>No user ID in session!</p>";
    echo "<p>Session data:</p>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
}

echo "<h2>POST Data Test</h2>";
echo "<pre>";
print_r($_POST);
echo "</pre>";

echo "<h2>GET Data Test</h2>";
echo "<pre>";
print_r($_GET);
echo "</pre>";
?>