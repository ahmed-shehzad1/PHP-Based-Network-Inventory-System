<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iti_inventory";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Get admin user
$result = $conn->query("SELECT id, username, password FROM users WHERE username = 'admin' LIMIT 1");
$user = $result->fetch_assoc();

echo "<h2>Database Password Info:</h2>";
echo "<p><strong>Username:</strong> " . $user['username'] . "</p>";
echo "<p><strong>Password Hash in DB:</strong> " . $user['password'] . "</p>";

// Test password_verify
$test_password = "admin123";
$is_correct = password_verify($test_password, $user['password']);

echo "<h3>Testing 'admin123':</h3>";
if ($is_correct) {
    echo "<p style='color: green;'><strong>✅ Password is CORRECT!</strong></p>";
} else {
    echo "<p style='color: red;'><strong>❌ Password is WRONG!</strong></p>";
    echo "<p>The hash in database is not a valid bcrypt hash. We need to update it.</p>";
    
    // Generate correct hash
    $correct_hash = password_hash("admin123", PASSWORD_BCRYPT);
    echo "<p><strong>Correct hash should be:</strong> " . $correct_hash . "</p>";
    
    // Update it
    $update = "UPDATE users SET password = '$correct_hash' WHERE username = 'admin'";
    if ($conn->query($update)) {
        echo "<p style='color: green;'><strong>✅ Password updated in database! Try login now.</strong></p>";
    }
}

$conn->close();
?>