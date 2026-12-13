<?php
// admin/index.php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$db = require __DIR__ . '/../db/db.php';

// Handle marking payment as paid
if (isset($_GET['mark_paid'])) {
    $id = (int) $_GET['mark_paid'];
    $stmt = $db->prepare("UPDATE payments SET status = 'paid' WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Handle deleting a payment
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM payments WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Fetch all payments
$stmt = $db->query("SELECT * FROM payments ORDER BY created_at DESC");
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Panel - Payments</title>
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

                <li class="sidebar-header">Full Version</li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="https://payments.4webhub.com" target="_blank" rel="noopener noreferrer">
                        <span class="align-middle">Full Admin Demo ↗</span>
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
                    <strong>Demo Version</strong> &mdash; Limited sandbox panel. Try the
                    <a href="https://payments.4webhub.com" target="_blank" rel="noopener noreferrer">Full Version Demo</a>.
                </span>
            </div>
            <div class="small text-muted d-none d-md-block">
                Auto-refresh every 60s
            </div>
        </header>

        <main class="content p-4">

            <h1 class="mb-4">Payments Admin Panel</h1>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Stripe ID</th>
                            <th>Email</th>
                            <th>Amount (EUR)</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= htmlspecialchars($payment['id']) ?></td>
                            <td><?= htmlspecialchars($payment['payment_type']) ?></td>
                            <td class="font-monospace small"><?= htmlspecialchars($payment['stripe_id']) ?></td>
                            <td><?= htmlspecialchars($payment['email'] ?? '-') ?></td>
                            <td><?= number_format($payment['amount'] / 100, 2) ?></td>
                            <td>
                                <?php
                                    $status = $payment['status'];
                                    $badgeClass = match ($status) {
                                        'paid' => 'badge bg-success',
                                        'pending' => 'badge bg-warning text-dark',
                                        'failed' => 'badge bg-danger',
                                        default => 'badge bg-secondary',
                                    };
                                ?>
                                <span class="<?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                            </td>
                            <td><?= htmlspecialchars($payment['created_at']) ?></td>
                            <td>
                                <?php if ($status !== 'paid'): ?>
                                    <a href="?mark_paid=<?= $payment['id'] ?>" class="btn btn-sm btn-success">Mark Paid</a>
                                <?php endif; ?>
                                <a href="?delete=<?= $payment['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this payment?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($payments) === 0): ?>
                        <tr><td colspan="8" class="text-center">No payments found.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>

        <!-- Footer -->
        <footer class="footer border-top text-center py-3 small bg-light">
            <div>
                <a href="about.php">About</a> &middot;
                <a href="https://payments.4webhub.com" target="_blank" rel="noopener noreferrer">Full Demo</a> &middot;
                <a href="https://4webhub.com" target="_blank" rel="noopener noreferrer">4webHUB</a>
            </div>
            <div class="mt-1 text-muted">&copy; <?= date('Y') ?> 4webHUB</div>
        </footer>

    </div>
</div>
<script>
  setTimeout(() => {
    window.location.reload();
  }, 60000);
</script>
</body>
</html>
