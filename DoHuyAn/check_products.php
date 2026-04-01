<?php
require_once 'app/config/database.php';
$db = (new Database())->getConnection();
if ($db) {
    $stmt = $db->query("SELECT COUNT(*) FROM product");
    $count = $stmt->fetchColumn();
    echo "Product count: " . $count . "\n";
    
    $stmt = $db->query("SELECT * FROM product LIMIT 5");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }
} else {
    echo "Connection failed\n";
}
?>
