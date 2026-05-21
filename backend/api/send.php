<?php

header("Content-Type: application/json");

$data = json_decode(

file_get_contents(
"php://input"
),

true

);

$payload = json_encode([

    "sessionId"=>"device1",

    "number"=>$data['number'],

    "message"=>$data['message']

]);

$ch = curl_init();

curl_setopt($ch,
CURLOPT_URL,
"http://localhost:3000/send-message");

curl_setopt($ch,
CURLOPT_POST,
true);

curl_setopt($ch,
CURLOPT_POSTFIELDS,
$payload);

curl_setopt($ch,
CURLOPT_HTTPHEADER,[

"Content-Type: application/json"

]);

curl_setopt($ch,
CURLOPT_RETURNTRANSFER,
true);

$response = curl_exec($ch);

echo $response;