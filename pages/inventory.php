<?php
require '../includes/auth.php';
require '../includes/db.php';

$page_title = 'Inventory — E-Tinda';
$page_css   = 'inventory.css';
$active_nav = 'inventory';
$vid        = $_SESSION['vendor_id'];

// Flash messages from actions
$success = $_SESSION['success'] ?? ''; unset($_SESSION['success']);
$error   = $_SESSION['error']   ?? ''; unset($_SESSION['error']);

// Fetch all products for this vendor
$stmt = $pdo->prepare("
    SELECT * FROM products
    WHERE vendor_id = ?
    ORDER BY created_at DESC
");
$stmt->execute([$vid]);
$products = $stmt->fetchAll();

require '../includes/header.php';
?>

<!-- Back arrow + title -->
<div class="form-topbar">
    <a href="home.php" class="back-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5">
            <path d="M15 18l-6-6 6-6"/>
        </svg>
    </a>
    <h1 class="form-topbar-title">Inventory</h1>
</div>

<div class="page-content inv-page">

    <?php if ($success): ?>
        <div class="alert alert-success" style="margin:12px 20px 0;"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error" style="margin:12px 20px 0;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Add product button -->
    <div class="inv-add-wrap">
        <a href="add_product.php" class="inv-add-btn">
            Add product <span class="inv-add-plus">+</span>
        </a>
    </div>

    <!-- Product list -->
    <?php if (empty($products)): ?>
        <div class="inv-empty">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>
            <p>No products yet. Add your first product!</p>
        </div>

    <?php else: ?>
    <div class="inv-list" id="invList">
        <?php foreach ($products as $p): ?>
        <div class="inv-item" id="item-<?= $p['id'] ?>">

            <!-- Checkbox (JS-driven, for future bulk delete) -->
            <label class="inv-checkbox-wrap">
                <input type="checkbox" class="inv-checkbox" value="<?= $p['id'] ?>">
                <span class="inv-checkmark"></span>
            </label>

            <!-- Product image -->
            <div class="inv-img-wrap">
                <?php if (!empty($p['image']) && $p['image'] !== 'placeholder.png'): ?>
                    <img src="../assets/uploads/<?= htmlspecialchars($p['image']) ?>"
                         alt="<?= htmlspecialchars($p['name']) ?>"
                         class="inv-img"
                         onerror="this.src='../assets/img/placeholder.png'">
                <?php else: ?>
                    <div class="inv-img-placeholder">🛍</div>
                <?php endif; ?>
            </div>

            <!-- Name + price + stock/status -->
            <div class="inv-info">
                <span class="inv-name"><?= htmlspecialchars($p['name']) ?></span>
                <span class="inv-price">₱<?= number_format($p['price'], 0) ?></span>
                <?php if (!$p['is_available'] || $p['stock'] <= 0): ?>
                    <span class="inv-unavailable">Unavailable</span>
                <?php else: ?>
                    <span class="inv-stock">Stock: <?= $p['stock'] ?></span>
                <?php endif; ?>
            </div>

            <!-- Edit button -->
            <a href="edit_product.php?id=<?= $p['id'] ?>" class="inv-edit-btn" title="Edit">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8">
                    <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
            </a>

        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</div>

<script>
// Checkbox visual toggle
document.querySelectorAll('.inv-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const item = this.closest('.inv-item');
        item.classList.toggle('inv-item--checked', this.checked);
    });
});
</script>

<?php require '../includes/footer.php'; ?>