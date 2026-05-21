<?php

require 'config/database.php';

if(isset($_POST['save'])){

    $number =
    $_POST['number'];

    $message =
    $_POST['message'];

    $schedule =
    $_POST['schedule'];

    mysqli_query($conn,

    "INSERT INTO schedules(
        number,
        message,
        schedule_at
    ) VALUES(
        '$number',
        '$message',
        '$schedule'
    )"

    );

    echo "
    <script>
    alert('Schedule berhasil');
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>

<head>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
    body {
        background: #f4f7fb;
    }

    .card {
        border: none;
        border-radius: 20px;
    }

    .btn {
        border-radius: 30px;
    }
    </style>

</head>

<body>

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow p-4">

                    <h3 class="text-info mb-4">
                        Message Scheduler
                    </h3>

                    <form method="POST">

                        <div class="form-group">

                            <input type="text" name="number" class="form-control" placeholder="628xxxx">

                        </div>

                        <div class="form-group">

                            <textarea name="message" class="form-control" rows="5"></textarea>

                        </div>

                        <div class="form-group">

                            <input type="datetime-local" name="schedule" class="form-control">

                        </div>

                        <button name="save" class="btn btn-info btn-block">

                            Save Schedule

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>

</html>