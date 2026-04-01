<?php
require_once 'app/config/database.php';
$db = (new Database())->getConnection();
if ($db) {
    echo "Connected successfully\n";
    $tables = $db->query("SHOW TABLES");
    while ($row = $tables->fetch(PDO::FETCH_NUM)) {
        echo "- " . $row[0] . "\n";
    }
} else {
    echo "Connection failed\n";
}
?>
