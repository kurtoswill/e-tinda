<?php
require '../includes/auth.php';
require '../includes/db.php';

$page_title = 'Add Product — E-Tinda';
$active_nav = 'inventory';
$page_css   = 'add_product.css';

// Handle flash messages from action
$error   = $_SESSION['error']   ?? ''; unset($_SESSION['error']);
$success = $_SESSION['success'] ?? ''; unset($_SESSION['success']);

require '../includes/header.php';
?>

<!-- Top bar: back arrow + title only (no search on form pages) -->
<div class="form-topbar">
    <a href="inventory.php" class="back-btn">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5">
            <path d="M15 18l-6-6 6-6"/>
        </svg>
    </a>
    <h1 class="form-topbar-title">Add product</h1>
</div>

<div class="page-content">

    <?php if ($error): ?>
        <div class="alert alert-error" style="margin:16px 20px 0;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Product form -->
    <form method="POST" action="../actions/product_action.php"
          enctype="multipart/form-data" id="addProductForm">
        <input type="hidden" name="action" value="add">

        <div class="product-form-body">

            <!-- Product name -->
            <div class="form-group">
                <label for="name">Product name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your product name"
                    required
                    autocomplete="off">
            </div>

            <!-- Price with PHP prefix -->
            <div class="form-group">
                <label for="price">Price</label>
                <div class="input-prefix-wrap">
                    <span class="input-prefix">PHP</span>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        placeholder="0.00"
                        min="0"
                        step="0.01"
                        required>
                </div>
            </div>

            <!-- Category dropdown -->
            <div class="form-group">
                <label for="category">Category</label>
                <div class="select-wrap">
                    <select id="category" name="category" required>
                        <option value="" disabled selected>Choose category</option>
                        <option value="Drinks">Drinks</option>
                        <option value="Cookies">Cookies</option>
                        <option value="Bread">Bread</option>
                        <option value="Snacks">Snacks</option>
                        <option value="Others">Others</option>
                    </select>
                    <svg class="select-chevron" viewBox="0 0 24 24" fill="none" stroke-width="2">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </div>
            </div>

            <!-- Stock -->
            <div class="form-group">
                <label>Add Stock</label>
                <div class="qty-input-wrap">
                    <button type="button" class="qty-btn qty-minus" onclick="changeQty(-1)">−</button>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="0"
                        min="0"
                        class="qty-input"
                        placeholder="Add quantity">
                    <button type="button" class="qty-btn qty-plus" onclick="changeQty(1)">+</button>
                </div>
            </div>

            <!-- Image upload (optional) -->
            <div class="form-group">
                <label>Product Image <span style="font-weight:400;color:var(--text-muted)">(optional)</span></label>
                <label class="upload-zone" for="image">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="width:32px;height:32px;margin:0 auto;">
                        <path d="M4 16l4-4 4 4 4-6 4 6"/>
                        <rect x="3" y="3" width="18" height="18" rx="2"/>
                    </svg>
                    <p id="uploadLabel">Tap to choose an image</p>
                    <input type="file" id="image" name="image" accept="image/*"
                           style="display:none" onchange="previewImage(this)">
                </label>
                <!-- image preview -->
                <img id="imgPreview" src="" alt="Preview"
                     style="display:none;width:100%;height:160px;object-fit:cover;border-radius:10px;margin-top:10px;">
            </div>

        </div><!-- /.product-form-body -->

        <!-- Bottom action buttons -->
        <div class="form-action-bar two-btn">
            <a href="inventory.php" class="btn btn-danger" style="flex:1">Cancel</a>
            <button type="submit" class="btn btn-primary" style="flex:1">Add</button>
        </div>

    </form>
</div>

<script>
function changeQty(delta) {
    const input = document.getElementById('stock');
    let val = parseInt(input.value) || 0;
    val = Math.max(0, val + delta);
    input.value = val;
}

function previewImage(input) {
    const preview = document.getElementById('imgPreview');
    const label   = document.getElementById('uploadLabel');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
            label.textContent = input.files[0].name;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require '../includes/footer.php'; ?>