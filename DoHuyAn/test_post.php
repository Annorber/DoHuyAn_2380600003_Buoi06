<?php
$ch = curl_init('http://localhost:8080/api/product');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'name' => 'Laptop Hutech',
    'description' => 'A high-performance laptop',
    'price' => 1999.99,
    'category_id' => 1
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
echo $response;
curl_close($ch);
?>
