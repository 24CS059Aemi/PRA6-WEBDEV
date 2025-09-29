<?php
// Sanitize input
function sanitize($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $password = sanitize($_POST['password']); // ideally hash in real apps

    // Store data in file
    $file = "data.txt";
    $entry = "Name: $name | Email: $email | Password: $password\n";

    if (file_put_contents($file, $entry, FILE_APPEND | LOCK_EX)) {
        echo "<h2>✅ Registration Successful!</h2>";
        echo "<p>Thank you, $name. Your data has been saved.</p>";
    } else {
        echo "<h2>❌ Error: Could not save data.</h2>";
        exit;
    }
} else {
    echo "Invalid Request!";
}
?>