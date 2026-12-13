<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Demo Stripe Checkout</title>
  <link rel="stylesheet" href="https://unpkg.com/@adminkit/core@3.4.0/dist/css/app.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
      color: #334155;
    }
    .checkout-card {
      min-width: 320px;
      max-width: 400px;
      width: 100%;
      border-radius: 14px;
    }
  </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

  <div class="card shadow-sm checkout-card">
    <div class="card-body p-4">

      <h1 class="h3 mb-3 text-center">Stripe Checkout Demo</h1>

      <form method="POST" action="/demostripecheckout/core/stripe_checkout.php">
        <div class="mb-3">
          <label for="amount" class="form-label">Order Amount (€)</label>
          <input
            id="amount"
            type="number"
            name="amount"
            class="form-control"
            step="0.01"
            min="0.50"
            required
            placeholder="19.99"
          >
        </div>

        <button type="submit" class="btn btn-primary w-100">
          Pay with Stripe
        </button>
      </form>

      <div class="mt-3 text-muted small text-center">
        Demo version · AdminKit UI · Stripe Checkout
      </div>

    </div>
  </div>

</body>
</html>
