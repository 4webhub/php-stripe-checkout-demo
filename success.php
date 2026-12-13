<?php
require __DIR__ . '/vendor/autoload.php';
$db = require __DIR__ . '/db/db.php';
$config = require __DIR__ . '/config/config.php';

\Stripe\Stripe::setApiKey($config['stripe']['secret_key']);

$sessionId = $_GET['session_id'] ?? '';

if (!is_string($sessionId) || !str_starts_with($sessionId, 'cs_')) {
    http_response_code(400);
    exit('Invalid session ID.');
}

try {
    $session = \Stripe\Checkout\Session::retrieve($sessionId);

    if ($session->payment_status !== 'paid') {
        http_response_code(400);
        exit('Payment not completed or still pending.');
    }

    $customerEmail = $session->customer_details->email ?? null;

    $stmt = $db->prepare("SELECT id, amount, currency, status, created_at FROM payments WHERE stripe_id = ? LIMIT 1");
    $stmt->execute([$sessionId]);
    $payment = $stmt->fetch();

    if ($payment) {
        if ($payment['status'] !== 'paid') {
            $db->prepare("UPDATE payments SET status = 'paid', email = COALESCE(?, email) WHERE id = ?")
               ->execute([$customerEmail, $payment['id']]);
        }
        $referenceId = '#' . str_pad((string) $payment['id'], 5, '0', STR_PAD_LEFT);
        $amountFormatted = number_format($payment['amount'] / 100, 2);
        $currency = strtoupper($payment['currency'] ?? 'EUR');
        $paidAt = date('d M Y, H:i', strtotime($payment['created_at']));
    } else {
        error_log("Payment record not found for Stripe session ID: {$sessionId}");
        $referenceId = 'N/A';
        $amountFormatted = number_format(($session->amount_total ?? 0) / 100, 2);
        $currency = strtoupper($session->currency ?? 'EUR');
        $paidAt = date('d M Y, H:i');
    }

} catch (\Stripe\Exception\ApiErrorException $e) {
    error_log('Stripe verification error: ' . $e->getMessage());
    http_response_code(502);
    exit('Unable to verify payment with Stripe.');
} catch (Throwable $e) {
    error_log('Success page error: ' . $e->getMessage());
    http_response_code(500);
    exit('Internal server error.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Payment Successful</title>
    <link rel="stylesheet" href="https://unpkg.com/@adminkit/core@3.4.0/dist/css/app.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
    <style>
        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #e0e7ff 100%);
        }
        .receipt-card {
            max-width: 440px;
            width: 100%;
            border: 0;
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        }
        .success-badge {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.14);
            color: #10b981;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .receipt-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

    <div class="card receipt-card">
        <div class="card-body p-4 p-sm-5 text-center">

            <div class="success-badge mb-3">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>

            <h1 class="h3 mb-2">Payment Successful</h1>
            <p class="text-muted mb-4">
                Thank you! Your payment has been confirmed.
            </p>

            <div class="receipt-box p-3 mb-4 text-start">
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted small">Amount Paid</span>
                    <span class="fw-semibold"><?= htmlspecialchars($amountFormatted . ' ' . $currency) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted small">Reference</span>
                    <span class="fw-medium"><?= htmlspecialchars($referenceId) ?></span>
                </div>
                <?php if ($customerEmail): ?>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted small">Receipt Email</span>
                    <span class="fw-medium text-truncate ms-3" style="max-width: 210px;"><?= htmlspecialchars($customerEmail) ?></span>
                </div>
                <?php endif; ?>
                <div class="d-flex justify-content-between py-1">
                    <span class="text-muted small">Date</span>
                    <span class="fw-medium"><?= htmlspecialchars($paidAt) ?></span>
                </div>
                <div class="d-flex justify-content-between pt-2 mt-2 border-top">
                    <span class="text-muted small">Stripe Session</span>
                    <span class="text-muted small font-monospace"><?= htmlspecialchars(substr($sessionId, 0, 14) . '…' . substr($sessionId, -6)) ?></span>
                </div>
            </div>

            <a href="/demostripecheckout/pay.php" class="btn btn-primary btn-lg w-100">
                Make another payment
            </a>

            <div class="text-muted small mt-3">
                Demo Stripe Checkout · AdminKit UI
            </div>

        </div>
    </div>

</body>
</html>
