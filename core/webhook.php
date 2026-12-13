<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
$db = require __DIR__ . '/../db/db.php';

\Stripe\Stripe::setApiKey($config['stripe']['secret_key']);

$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
$endpoint_secret = $config['stripe']['webhook_secret'];

try {
    $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);

    if ($event->type === 'checkout.session.completed') {
        $session = $event->data->object;

        error_log("Webhook: checkout.session.completed for session id: " . $session->id);

        $stmt = $db->prepare("SELECT id, status FROM payments WHERE stripe_id = ?");
        $stmt->execute([$session->id]);
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($payment) {
            if ($payment['status'] !== 'paid') {
                $updateStmt = $db->prepare("UPDATE payments SET status = 'paid' WHERE id = ?");
                $updateStmt->execute([$payment['id']]);
                error_log("Payment ID {$payment['id']} marked as paid.");
            } else {
                error_log("Payment ID {$payment['id']} was already paid.");
            }
        } else {
            error_log("Payment with stripe_id {$session->id} not found.");
        }
    }

    http_response_code(200);
    echo json_encode(['status' => 'success']);

} catch (\UnexpectedValueException $e) {

    error_log("Webhook error: Invalid payload");
    http_response_code(400);
    exit();
} catch (\Stripe\Exception\SignatureVerificationException $e) {

    error_log("Webhook error: Invalid signature");
    http_response_code(400);
    exit();
} catch (Exception $e) {

    error_log("Webhook error: " . $e->getMessage());
    http_response_code(500);
    exit();
}
