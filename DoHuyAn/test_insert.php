<?php
require_once 'app/config/database.php';
$db = (new Database())->getConnection();

$url = 'https://lh3.googleusercontent.com/gg-dl/AOI_d__aYePnKBkw3DMIx7M-Fx7lKTfy-TDeJ0INT_gJL0H41DBJzZyd2bqUVXkWjfoQPUgyFkQZ8ab4oB--vFgy8Agf_SDyDOC54IdOWh3Vv6Y7kRRkBF4SlJf_ZL4lqKTluX6X0T7Di1RXzOWgwsi3r4U9vZ5V8k8PlNEykUpLGCP_krN_wg=s1024-rj';

try {
    // Test categories
    $stmt = $db->prepare("UPDATE category SET icon_url = :url WHERE id = 1");
    $stmt->execute(['url' => $url]);
    echo "Category update success.\n";

    // Test banners
    $stmt = $db->prepare("UPDATE banners SET image_url = :url WHERE id = 1");
    $stmt->execute(['url' => $url]);
    echo "Banner image update success.\n";

    $stmt = $db->prepare("UPDATE banners SET link = :url WHERE id = 1");
    $stmt->execute(['url' => $url]);
    echo "Banner link update success.\n";

} catch (PDOException $e) {
    echo "PDO Error: " . $e->getMessage() . "\n";
}
?>
