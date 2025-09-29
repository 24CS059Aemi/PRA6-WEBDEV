<?php
// view.php
echo "<h2>Stored Registrations</h2>";
if (file_exists("data.txt")) {
    echo nl2br(file_get_contents("data.txt"));
} else {
    echo "No registrations found.";
}
?>
