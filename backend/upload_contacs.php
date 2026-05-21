<?php

require 'vendor/autoload.php';
require 'config/database.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$file = $_FILES['file']['tmp_name'];

$spreadsheet = IOFactory::load($file);

$data = $spreadsheet
->getActiveSheet()
->toArray();

foreach($data as $row){

    $name = $row[0];
    $phone = $row[1];

    mysqli_query($conn,

    "INSERT INTO contacts(
        name,
        phone
    ) VALUES(
        '$name',
        '$phone'
    )"

    );
}

echo "

<link rel='stylesheet'
href='https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css'>

<div class='container py-5'>

<div class='alert alert-success'>
Import contact berhasil
</div>

<a href='contacts.php'
class='btn btn-info'>
Kembali
</a>

</div>

";