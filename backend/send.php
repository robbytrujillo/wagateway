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
                        Send Message
                    </h3>

                    <form id="sendForm">

                        <div class="form-group">

                            <input type="text" id="number" class="form-control" placeholder="628xxxx">

                        </div>

                        <div class="form-group">

                            <textarea id="message" class="form-control" rows="5"></textarea>

                        </div>

                        <button class="btn btn-info btn-block">

                            Send Message

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <script>
    document
        .getElementById("sendForm")
        .addEventListener("submit", async (e) => {

            e.preventDefault();

            const number =
                document.getElementById("number").value;

            const message =
                document.getElementById("message").value;

            const response = await fetch(
                "http://localhost:3000/send-message", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        sessionId: "device1",
                        number: number,
                        message: message
                    })
                }
            );

            const result =
                await response.json();

            alert(result.message);

        });
    </script>

</body>

</html>