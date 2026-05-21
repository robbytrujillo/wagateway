<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_wagateway"
);

if(!$conn){
    die("Database connection failed");
}