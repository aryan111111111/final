<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;port=3307;dbname=rehabconnect", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $users = [
        ['username' => 'staff', 'password' => 'staff123'],
        ['username' => 'staff2', 'password' => 'staff456'],
        ['username' => 'shriya', 'password' => 'rehabconnect'],
    ];

    foreach ($users as $user) {
        $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO staff (username, password) VALUES (?, ?)");
        $stmt->execute([$user['username'], $hashed]);
    }

    echo "✅ Staff users inserted with hashed passwords.";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
