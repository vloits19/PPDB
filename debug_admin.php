<?php
header('Content-Type: text/plain');
include 'config.php';

echo "--- Debugging Admin Table ---\\n\\n";

$sql = "SELECT id, username, nama_lengkap, password, level FROM admin";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "Found " . $result->num_rows . " admin(s):\\n\\n";
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . "\\n";
        echo "Username: " . $row['username'] . "\\n";
        echo "Nama Lengkap: " . $row['nama_lengkap'] . "\\n";
        echo "Level: " . $row['level'] . "\\n";
        echo "Password Hash: " . $row['password'] . "\\n";
        echo "---------------------------------\\n";
    }
} else {
    echo "No records found in the 'admin' table.\\n";
    if ($conn->error) {
        echo "Database Error: " . $conn->error . "\\n";
    }
}

$conn->close();

echo "\\n--- End of Debug";
echo "\\n\\nIMPORTANT: Please copy ALL of this text and paste it in your reply. Then, DELETE this file (debug_admin.php) NOW.";
?>