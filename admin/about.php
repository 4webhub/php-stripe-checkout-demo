<?php
// admin/about.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
$suiteBaseUrl = 'https://stripesuite.4webhub.com';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>About - Stripe Checkout Demo &amp; Stripe Payment Suite</title>
    <link href="/admin/assets/css/app.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/@adminkit/core@3.4.0/dist/css/app.css">
    <script src="https://unpkg.com/@adminkit/core@3.4.0/dist/js/app.js"></script>
</head>
<body>

<div class="wrapper">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar js-sidebar">
        <div class="sidebar-content js-simplebar d-flex flex-column h-100">
            <a class="sidebar-brand" href="index.php">
                <span class="align-middle">Stripe Checkout</span>
                <span class="badge bg-warning text-dark ms-1">DEMO</span>
            </a>

            <ul class="sidebar-nav">
                <li class="sidebar-header">Navigation</li>

                <li class="sidebar-item <?= $currentPage === 'index.php' ? 'active' : '' ?>">
                    <a class="sidebar-link" href="index.php">
                        <span class="align-middle">Payments Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item <?= $currentPage === 'about.php' ? 'active' : '' ?>">
                    <a class="sidebar-link" href="about.php">
                        <span class="align-middle">About &amp; Full Suite</span>
                    </a>
                </li>

                <li class="sidebar-header">Full Version Demo</li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="<?= htmlspecialchars($suiteBaseUrl) ?>/index.php" target="_blank" rel="noopener noreferrer">
                        <span class="align-middle">PaymentIntent Demo ↗</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="<?= htmlspecialchars($suiteBaseUrl) ?>/payment.php" target="_blank" rel="noopener noreferrer">
                        <span class="align-middle">Stripe Checkout Demo ↗</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="<?= htmlspecialchars($suiteBaseUrl) ?>/admin_login.php" target="_blank" rel="noopener noreferrer">
                        <span class="align-middle">Full Admin Login ↗</span>
                    </a>
                </li>
            </ul>

            <div class="mt-auto p-3">
                <a href="logout.php" class="btn btn-danger w-100">Logout</a>
            </div>
        </div>
    </aside>

    <div class="main">

        <!-- Header -->
        <header class="navbar navbar-expand navbar-light bg-light sticky-top border-bottom px-4 py-2 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="sidebar-toggle js-sidebar-toggle btn btn-sm btn-outline-secondary" aria-label="Toggle sidebar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <span>
                    <strong>Stripe Checkout DEMO</strong> &mdash; Sandbox overview &amp; <strong>Stripe Payment Suite</strong> full version
                </span>
            </div>
            <div class="d-none d-sm-flex gap-2">
                <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/payment.php" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">
                    Open Stripe Checkout ↗
                </a>
                <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/admin_login.php" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                    Admin Login ↗
                </a>
            </div>
        </header>

        <main class="content p-4">

            <!-- Hero / Short Demo Summary -->
            <div class="card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                        <div>
                            <span class="badge bg-info text-dark mb-2">Payments, Invoices &amp; Tips · Built for Speed</span>
                            <h1 class="h2 mb-2">About Stripe Checkout DEMO &amp; Stripe Payment Suite</h1>
                            <p class="text-muted mb-0" style="max-width: 820px;">
                                This <strong>Stripe Checkout DEMO</strong> shows a minimal EUR checkout flow with a basic payments table and manual admin controls.
                                The full <strong>Stripe Payment Suite</strong> lets you accept card payments via Stripe PaymentIntent or Stripe Checkout, generate itemized invoices, configure HORECA tips and digital service fees, and monitor everything from one admin console.
                            </p>
                        </div>
                        <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                            Full Suite Demo Home ↗
                        </a>
                    </div>
                </div>
            </div>

            <!-- Live Demo Entry Points -->
            <h2 class="h4 mb-3">Full Version Live Demo Endpoints</h2>
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="text-muted small font-monospace mb-1">/index.php</div>
                            <h5 class="card-title">Stripe PaymentIntent</h5>
                            <p class="card-text text-muted small flex-grow-1">
                                Embedded card payment flow with live tip presets, digital fees, multi-language support, and instant payment status tracking.
                            </p>
                            <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/index.php" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary w-100 mt-2">
                                Open PaymentIntent ↗
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="text-muted small font-monospace mb-1">/payment.php</div>
                            <h5 class="card-title">Stripe Checkout</h5>
                            <p class="card-text text-muted small flex-grow-1">
                                Hosted Stripe Checkout &amp; invoice payment links with itemized billing, VAT handling, and real-time webhook confirmation.
                            </p>
                            <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/payment.php" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary w-100 mt-2">
                                Open Stripe Checkout ↗
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <div class="text-muted small font-monospace mb-1">/admin_login.php</div>
                            <h5 class="card-title">Admin Login</h5>
                            <p class="card-text text-muted small flex-grow-1">
                                Manage products, invoices, payment records, currencies, Stripe keys, SMTP mail settings, and firewall controls&mdash;or test via OTP demo.
                            </p>
                            <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/admin_login.php" target="_blank" rel="noopener noreferrer" class="btn btn-primary w-100 mt-2">
                                Go to Admin Login ↗
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Complete Payment & Invoice Workflow -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">Complete Payment &amp; Invoice Workflow</h5>
                    <p class="text-muted small mb-0 mt-1">
                        Designed around real hospitality and service operations with zero third-party aggregator commissions.
                    </p>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6 col-lg-3">
                            <div class="border rounded p-3 h-100 bg-light">
                                <div class="badge bg-primary mb-2">01 &bull; Catalog &amp; Invoices</div>
                                <h6 class="fw-bold">Products &amp; Line Items</h6>
                                <p class="small text-muted mb-0">
                                    Maintain products with pricing, currency, VAT rate, and VAT-inclusive flags, or build multi-item invoices with automatic subtotal, VAT, and total calculation.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="border rounded p-3 h-100 bg-light">
                                <div class="badge bg-primary mb-2">02 &bull; Fees &amp; Gratuities</div>
                                <h6 class="fw-bold">Tips &amp; Digital Service Fees</h6>
                                <p class="small text-muted mb-0">
                                    Toggle tips (percentage or fixed presets like 5, 10, 15) and digital fees (percentage + fixed) directly from general settings.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="border rounded p-3 h-100 bg-light">
                                <div class="badge bg-primary mb-2">03 &bull; Payment Execution</div>
                                <h6 class="fw-bold">PaymentIntent &amp; Checkout</h6>
                                <p class="small text-muted mb-0">
                                    Process payments through PaymentIntent or hosted Checkout sessions, storing PaymentIntent IDs, transaction IDs, currencies, and status updates.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <div class="border rounded p-3 h-100 bg-light">
                                <div class="badge bg-primary mb-2">04 &bull; Receipts &amp; Security</div>
                                <h6 class="fw-bold">SMTP Notifications &amp; WAF</h6>
                                <p class="small text-muted mb-0">
                                    Send payment and invoice confirmations via PHPMailer/SMTP while protecting endpoints with rate limits, honeypots, GeoIP, and bad-bot guards.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Everything Inside Stripe Payment Suite -->
            <h2 class="h4 mb-3">Everything Inside Stripe Payment Suite</h2>
            <p class="text-muted small mb-3">
                Core modules backed by structured transaction, invoice, product, mail, and security configuration.
            </p>
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="fw-bold">Invoices &amp; Line Items</h6>
                            <p class="small text-muted mb-0">
                                Create client invoices with individual quantities, unit prices, VAT percentages, Stripe session IDs and URLs, unpaid/paid statuses, and payment timestamps.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="fw-bold">Payments &amp; Tip Breakdown</h6>
                            <p class="small text-muted mb-0">
                                Track base amount, tip amount, tip percentage or fixed tip, digital fee, total charged, customer details, language code, and confirmation delivery state.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="fw-bold">Multi-Currency &amp; Stripe Keys</h6>
                            <p class="small text-muted mb-0">
                                Configure default currency (EUR, GBP, USD), Stripe Publishable Key, Secret Key, Webhook Signing Secret, and optional license key in one place.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="fw-bold">SMTP &amp; Mail Delivery</h6>
                            <p class="small text-muted mb-0">
                                Configure SMTP host, port, credentials, TLS/SSL encryption, and sender identity with connection socket and test-email diagnostics.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="fw-bold">Built-In Firewall &amp; Rate Limits</h6>
                            <p class="small text-muted mb-0">
                                Guard against SQLi, XSS, path traversal, command injection, CSRF, bad bots, honeypot triggers, and request bursts with configurable IP and URL allowlists.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="fw-bold">Admin &amp; OTP Demo Access</h6>
                            <p class="small text-muted mb-0">
                                Full administrator login for live management alongside a 6-digit email OTP demo mode that keeps firewall rules and sensitive mail credentials protected.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </main>

        <!-- Footer -->
        <footer class="footer border-top text-center py-3 small bg-light">
            <div>
                <a href="index.php">Payments Dashboard</a> &middot;
                <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/index.php" target="_blank" rel="noopener noreferrer">PaymentIntent Demo</a> &middot;
                <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/payment.php" target="_blank" rel="noopener noreferrer">Stripe Checkout Demo</a> &middot;
                <a href="<?= htmlspecialchars($suiteBaseUrl) ?>/admin_login.php" target="_blank" rel="noopener noreferrer">Admin Login</a> &middot;
                <a href="https://4webhub.com" target="_blank" rel="noopener noreferrer">4webHUB</a>
            </div>
            <div class="mt-1 text-muted">&copy; <?= date('Y') ?> 4webHUB</div>
        </footer>

    </div>
</div>
</body>
</html>
