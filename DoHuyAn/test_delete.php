<?php
$ch = curl_init('http://localhost:8080/api/product/8');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
$response = curl_exec($ch);
echo $response;
curl_close($ch);
?>
