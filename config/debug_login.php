<?php
require_once 'constants.php';
require_once 'functions.php';

echo "<h2>Debugging Login Issue</h2>";

// Test 1: Database connection
echo "<h3>Test 1: Database Connection</h3>";
$user = getOneResult("SELECT id, username, password, full_name FROM users WHERE username = ?", ['admin']);

if ($user) {
    echo "<p style='color: green;'>✅ User 'admin' found in database</p>";
    echo "<p><strong>Username:</strong> " . htmlspecialchars($user['username']) . "</p>";
    echo "<p><strong>Full Name:</strong> " . htmlspecialchars($user['full_name']) . "</p>";
    echo "<p><strong>Password Hash:</strong> " . htmlspecialchars($user['password']) . "</p>";
    
    // Test 2: Password verification
    echo "<h3>Test 2: Password Verification</h3>";
    $test_password = 'admin123';
    $is_correct = password_verify($test_password, $user['password']);
    
    if ($is_correct) {
        echo "<p style='color: green;'><strong>✅ Password 'admin123' is CORRECT!</strong></p>";
    } else {
        echo "<p style='color: red;'><strong>❌ Password 'admin123' is WRONG!</strong></p>";
        
        // Generate new hash and update
        echo "<h3>Test 3: Fixing Password</h3>";
        $new_hash = password_hash('admin123', PASSWORD_BCRYPT);
        echo "<p>Generated new hash: " . htmlspecialchars($new_hash) . "</p>";
        
        $updated = runQuery("UPDATE users SET password = ? WHERE username = ?", [$new_hash, 'admin']);
        if ($updated) {
            echo "<p style='color: green;'><strong>✅ Password updated in database!</strong></p>";
            echo "<p><a href='../auth/login.php' style='font-size: 16px;'>👉 Try login now</a></p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ User 'admin' NOT found in database</p>";
    
    // Show all users
    $all_users = getAllResults("SELECT id, username, full_name FROM users");
    echo "<h3>Users in database:</h3>";
    foreach ($all_users as $u) {
        echo "<p>- " . htmlspecialchars($u['username']) . " (" . htmlspecialchars($u['full_name']) . ")</p>";
    }
}
?>