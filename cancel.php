<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Payment Canceled</title>
    <link href="/admin/assets/css/app.css" rel="stylesheet"> <!-- AdminKit CSS -->
        <link rel="stylesheet" href="https://unpkg.com/@adminkit/core@latest/dist/css/app.css">
<script src="https://unpkg.com/@adminkit/core@latest/dist/js/app.js"></script>
</head>
<body>

<div class="wrapper">
    <div class="main">
        <main class="content d-flex align-items-center justify-content-center" style="min-height:100vh;">
            <div class="container-fluid p-0">

                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-5 col-xl-4">

                        <div class="card text-center border-danger">
                            <div class="card-body">

                                <div class="mb-4">
                                    <div class="display-3 text-danger">✗</div>
                                </div>

                                <h1 class="h3 mb-3 text-danger">
                                    Payment Canceled
                                </h1>

                                <p class="text-muted mb-4">
                                    You have canceled the payment. No charges were made.
                                </p>

                                <a href="/public/pay.php" class="btn btn-danger btn-lg w-100">
                                    Try Again
                                </a>

                            </div>
                        </div>

                        <div class="text-center text-muted small mt-3">
                            Demo Stripe Checkout · AdminKit UI
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

</body>
</html>
