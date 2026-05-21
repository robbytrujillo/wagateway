<?php

require 'config/database.php';

$contacts = mysqli_query($conn,
"SELECT * FROM contacts");

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Broadcast</title>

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

            <div class="col-md-8">

                <div class="card shadow p-4">

                    <h3 class="text-info mb-4">
                        Broadcast Message
                    </h3>

                    <form id="broadcastForm">

                        <div class="form-group">

                            <label>Contacts</label>

                            <div style="
height:200px;
overflow:auto;
border:1px solid #ddd;
padding:10px;
border-radius:10px;
">

                                <?php while($row =
mysqli_fetch_assoc($contacts)){ ?>

                                <div>

                                    <input type="checkbox" name="numbers[]" value="<?= $row['phone'] ?>">

                                    <?= $row['name'] ?>
                                    -
                                    <?= $row['phone'] ?>

                                </div>

                                <?php } ?>

                            </div>

                        </div>

                        <div class="form-group">

                            <textarea id="message" class="form-control" rows="5"
                                placeholder="Broadcast message"></textarea>

                        </div>

                        <button class="btn btn-info btn-block">

                            Send Broadcast

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script>
    document
        .getElementById("broadcastForm")
        .addEventListener("submit", async (e) => {

            e.preventDefault();

            const checked =
                document.querySelectorAll(
                    'input[name="numbers[]"]:checked'
                );

            let numbers = [];

            checked.forEach(item => {

                numbers.push(item.value);

            });

            const message =
                document.getElementById("message").value;

            const response = await fetch(

                "http://localhost:3000/broadcast",

                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({

                        sessionId: "device1",
                        numbers: numbers,
                        message: message

                    })
                }

            );

            const result =
                await response.json();

            if (result.success) {

                alert("Broadcast berhasil");

            } else {

                alert(result.error);

            }

        });
    </script>

</body>

</html>