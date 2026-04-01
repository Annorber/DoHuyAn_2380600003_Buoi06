<?php
require_once 'app/config/database.php';
$db = (new Database())->getConnection();
if ($db) {
    echo "Category count: " . $db->query("SELECT COUNT(*) FROM category")->fetchColumn() . "\n";
    echo "Product count: " . $db->query("SELECT COUNT(*) FROM product")->fetchColumn() . "\n";
} else {
    echo "Connection failed\n";
}
?>
