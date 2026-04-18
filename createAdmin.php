<?php
// Run this ONCE to insert an admin into 'raj_bank' database

try {
    // Connect to your XAMPP MySQL database
    $pdo = new PDO("mysql:host=localhost;dbname=online_bank", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Define admin credentials
    $username = 'admin';
    $plain_password = 'admin123';

    // Hash the password for secure storage
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

    // Check if user already exists to avoid duplicates
    $checkStmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $checkStmt->execute([$username]);
    if ($checkStmt->rowCount() > 0) {
        echo "Admin with username '$username' already exists.";
    } else {
        // Insert admin into the database
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hashed_password]);
        echo "✅ Admin user '$username' inserted successfully.";
    }

} catch (PDOException $e) {
    die("❌ Database error: " . $e->getMessage());
}
?>
