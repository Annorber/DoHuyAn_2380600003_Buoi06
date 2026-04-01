<?php
require_once 'app/config/database.php';
$db = (new Database())->getConnection();
try {
    $db->exec("RENAME TABLE users TO account");
    echo "Success";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
