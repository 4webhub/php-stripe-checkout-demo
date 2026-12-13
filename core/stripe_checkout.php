<?php
require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/config.php';
$db = require __DIR__ . '/../db/db.php';

\Stripe\Stripe::setApiKey($config['stripe']['secret_key']);

if (!isset($_POST['amount'])) {
    http_response_code(400);
    exit('Amount required');
}

$amount = (float) $_POST['amount'];
if ($amount <= 0) {
    http_response_code(400);
    exit('Invalid amount');
}

$amountCents = (int) round($amount * 100);

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];

$successUrl = "{$protocol}://{$host}/demostripecheckout/success.php?session_id={CHECKOUT_SESSION_ID}";
$cancelUrl  = "{$protocol}://{$host}/demostripecheckout/cancel.php";

$session = \Stripe\Checkout\Session::create([
    'mode' => 'payment',
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'eur',
            'unit_amount' => $amountCents,
            'product_data' => [
                'name' => 'Demo Order Payment',
            ],
        ],
        'quantity' => 1,
    ]],
    'success_url' => $successUrl,
    'cancel_url'  => $cancelUrl,
]);

$stmt = $db->prepare("
    INSERT INTO payments (payment_type, stripe_id, amount, currency, status)
    VALUES ('checkout', ?, ?, 'EUR', 'pending')
");
$stmt->execute([$session->id, $amountCents]);

header("Location: {$session->url}");
exit;
