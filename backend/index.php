<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WA Gateway</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <style>
    body {
        background: #f4f7fb;
    }

    .sidebar {
        background: #17a2b8;
        min-height: 100vh;
        padding: 20px;
    }

    .sidebar a {
        color: white;
        display: block;
        margin-bottom: 15px;
        text-decoration: none;
    }

    .card-custom {
        border: none;
        border-radius: 20px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, .08);
    }

    .btn-custom {
        border-radius: 30px;
    }

    .qr-image {
        width: 100%;
        max-width: 250px;
    }
    </style>

</head>

<body>

    <div class="container-fluid">

        <div class="row">

            <div class="col-md-2 sidebar">

                <h4 class="text-white">
                    WA Gateway
                </h4>

                <hr>

                <a href="index.php">
                    Dashboard
                </a>

                <a href="send.php">
                    Send Message
                </a>

                <a href="contacts.php">
                    Import Contact
                </a>

                <a href="scheduler.php">
                    Scheduler
                </a>

            </div>

            <div class="col-md-10 p-4">

                <div class="row">

                    <div class="col-md-4 mb-4">

                        <div class="card card-custom p-4 text-center">

                            <h5 class="text-info mb-3">
                                QR WhatsApp
                            </h5>

                            <img id="qr" class="qr-image mx-auto">

                            <div id="status" class="mt-3"></div>

                        </div>

                    </div>

                    <div class="col-md-4 mb-4">

                        <div class="card card-custom p-4">

                            <h5 class="text-info">
                                Messages Today
                            </h5>

                            <h2>150</h2>

                        </div>

                    </div>

                    <div class="col-md-4 mb-4">

                        <div class="card card-custom p-4">

                            <h5 class="text-info">
                                Connected Device
                            </h5>

                            <h2>1</h2>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="https://cdn.socket.io/4.5.4/socket.io.min.js"></script>

    <script>
    const socket =
        io("http://localhost:3000");

    socket.on("qr-device1", (src) => {

        document
            .getElementById("qr")
            .src = src;

    });

    socket.on("ready-device1", (msg) => {

        document
            .getElementById("status")
            .innerHTML =
            `
    <div class="alert alert-success">
        ${msg}
    </div>
    `;

    });
    </script>

</body>

</html>