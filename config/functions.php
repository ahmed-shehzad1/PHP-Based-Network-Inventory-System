<?php
/**
 * Database Helper Functions
 */

function getConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("❌ Database Connection Error: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8");
    return $conn;
}

// Get single result
function getOneResult($query, $params = []) {
    $conn = getConnection();
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        die("❌ Query Error: " . $conn->error);
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $row;
}

// Get all results
function getAllResults($query, $params = []) {
    $conn = getConnection();
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        die("❌ Query Error: " . $conn->error);
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
    
    $stmt->close();
    $conn->close();
    
    return $rows;
}

// Run INSERT/UPDATE/DELETE
function runQuery($query, $params = []) {
    $conn = getConnection();
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        die("❌ Query Error: " . $conn->error);
    }
    
    if (!empty($params)) {
        $types = str_repeat('s', count($params));
        $stmt->bind_param($types, ...$params);
    }
    
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    
    return $result;
}

// Redirect if not logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit();
    }
}

// Redirect if wrong role
function require_role($role) {
    require_login();
    
    if ($_SESSION['role'] !== $role && $role !== 'any') {
        header('Location: ' . BASE_URL . '/index.php?page=home');
        exit();
    }
}
?>