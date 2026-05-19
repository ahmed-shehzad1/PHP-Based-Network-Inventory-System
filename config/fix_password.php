<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "iti_inventory";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "<h2>Fixing Password Hashes</h2>";

// Generate correct bcrypt hashes
$admin_hash = password_hash("admin123", PASSWORD_BCRYPT);
$manager_hash = password_hash("manager123", PASSWORD_BCRYPT);
$customer_hash = password_hash("customer123", PASSWORD_BCRYPT);

echo "<p><strong>Generated Hashes:</strong></p>";
echo "<p>admin123 → " . htmlspecialchars($admin_hash) . "</p>";
echo "<p>manager123 → " . htmlspecialchars($manager_hash) . "</p>";
echo "<p>customer123 → " . htmlspecialchars($customer_hash) . "</p>";

// Update all users
$updates = [
    ['admin', $admin_hash],
    ['manager', $manager_hash],
    ['john_customer', $customer_hash]
];

echo "<h3>Updating Users:</h3>";

foreach ($updates as $update) {
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $update[1], $update[0]);
    
    if ($stmt->execute()) {
        echo "<p style='color: green;'>✅ Updated " . htmlspecialchars($update[0]) . "</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to update " . htmlspecialchars($update[0]) . ": " . $stmt->error . "</p>";
    }
    $stmt->close();
}

// Verify
echo "<h3>Verifying Passwords:</h3>";
$result = $conn->query("SELECT username, password FROM users");

while ($row = $result->fetch_assoc()) {
    $username = $row['username'];
    $stored_hash = $row['password'];
    
    // Map usernames to passwords
    $test_passwords = [
        'admin' => 'admin123',
        'manager' => 'manager123',
        'john_customer' => 'customer123'
    ];
    
    $test_pass = $test_passwords[$username];
    $verified = password_verify($test_pass, $stored_hash);
    
    $status = $verified ? '<span style="color: green;">✅ WORKS</span>' : '<span style="color: red;">❌ FAILED</span>';
    echo "<p>" . htmlspecialchars($username) . " / " . htmlspecialchars($test_pass) . " → " . $status . "</p>";
}

$conn->close();

echo "<br><br><p><a href='../auth/login.php' style='font-size: 16px; color: blue;'>👉 Go to Login Page</a></p>";
?>