<?php
$ch = curl_init('http://localhost:8080/api/product/8');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'name' => 'Laptop Hutech PUT',
    'description' => 'A high-performance laptop',
    'price' => 1999.99,
    'category_id' => 1
]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$response = curl_exec($ch);
echo $response;
curl_close($ch);
?>
