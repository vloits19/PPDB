<?php
header('Content-Type: text/plain');
include 'config.php';

echo "Attempting to reset admin credentials...\n";

$new_username = 'AdminCihuy';
$new_password = 'AdminCihuy';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

if (!$hashed_password) {
    die("Fatal Error: password_hash function failed.");
}

$sql = "UPDATE admin SET username = ?, password = ? WHERE id = 1";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("ss", $new_username, $hashed_password);
    if ($stmt->execute()) {
        echo "========================================\n";
        echo "SUCCESS! Admin password has been reset.\n";
        echo "========================================\n\n";
        echo "You can now login with:\n";
        echo "Username: " . $new_username . "\n";
        echo "Password: " . $new_password . "\n\n";
        echo "IMPORTANT: Please delete this file (reset_password.php) now.";
    } else {
        echo "ERROR: Failed to execute the update statement: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "ERROR: Failed to prepare the update statement: " . $conn->error;
}

$conn->close();
?>
