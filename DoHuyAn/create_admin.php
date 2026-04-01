<?php
$hash = password_hash('123456', PASSWORD_DEFAULT);
$pdo = new PDO('mysql:host=localhost;dbname=dohuyan;charset=utf8mb4', 'root', '');
$pdo->exec("INSERT IGNORE INTO users (name, email, password) VALUES ('Admin', 'admin@gmail.com', '$hash')");
echo "Admin created!";
?>
