<?php

require 'config/database.php';

$q = mysqli_query($conn,

"SELECT * FROM schedules
WHERE status='pending'
AND schedule_at <= NOW()"

);

while($row =
mysqli_fetch_assoc($q)){

    $payload = json_encode([

        "sessionId"=>"device1",

        "number"=>$row['number'],

        "message"=>$row['message']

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

    curl_exec($ch);

    mysqli_query($conn,

    "UPDATE schedules
    SET status='sent'
    WHERE id='".$row['id']."'"

    );

}