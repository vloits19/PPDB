<?php
header('Content-Type: text/plain');
include 'config.php';

$new_username = 'AdminCihuy';
$new_password = 'AdminCihuy';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$sql = "UPDATE admin SET username = ?, password = ? WHERE id = 1";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("ss", $new_username, $hashed_password);
    if ($stmt->execute()) {
        echo "SUCCESS!\n\n";
        echo "Admin credentials have been updated.\n\n";
        echo "New Username: " . $new_username . "\n";
        echo "New Password: " . $new_password . "\n\n";
        echo "IMPORTANT: Please delete this file (update_admin.php) now.";
    } else {
        echo "ERROR: Failed to execute the update statement: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "ERROR: Failed to prepare the update statement: " . $conn->error;
}

$conn->close();
?>
