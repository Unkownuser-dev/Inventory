<?php
require_once 'config/auth.php';
requireLogin();
require_once 'config/db.php';

$db    = getDB();
$id    = (int)($_GET['id'] ?? 0);
$error = '';

$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $desc   = trim($_POST['description'] ?? '');
    $cat_id = (int)($_POST['category_id'] ?? 0) ?: null;
    $price  = (float)($_POST['price'] ?? 0);
    $stock  = (int)($_POST['stock'] ?? 0);
    $sku    = trim($_POST['sku'] ?? '') ?: null;

    if (!$name) {
        $error = 'Product name is required.';
    } else {
        $stmt = $db->prepare("UPDATE products SET name=?, description=?, category_id=?, price=?, stock=?, sku=? WHERE id=?");
        $stmt->bind_param('ssidisi', $name, $desc, $cat_id, $price, $stock, $sku, $id);
        if ($stmt->execute()) {
            $_SESSION['flash'] = "Product updated successfully!";
            header('Location: products.php');
            exit;
        } else {
            $error = 'Error: ' . $db->error;
        }
    }
    // repopulate
    $product = array_merge($product, $_POST);
}

$categories = $db->query("SELECT * FROM categories ORDER BY name");
$pageTitle  = 'Edit Product — Inventra';
require_once 'partials/header.php';
?>

  <div class="topbar">
    <div>
      <div class="page-title">Edit Product</div>
      <div class="page-subtitle">Update inventory item details</div>
    </div>
    <a href="products.php" class="btn btn-ghost">← Back to Products</a>
  </div>

  <div class="content">
    <?php if ($error): ?>
      <div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card" style="max-width:700px;">
      <form method="POST">
        <div class="form-grid">

          <div class="form-group full">
            <label>Product Name *</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($product['name']) ?>" required>
          </div>

          <div class="form-group full">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control">
              <option value="">— None —</option>
              <?php while ($cat = $categories->fetch_assoc()): ?>
                <option value="<?= $cat['id'] ?>"
                  <?= ($product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['name']) ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="form-group">
            <label>SKU</label>
            <input type="text" name="sku" class="form-control"
                   value="<?= htmlspecialchars($product['sku'] ?? '') ?>">
          </div>

          <div class="form-group">
            <label>Price (₱) *</label>
            <input type="number" step="0.01" min="0" name="price" class="form-control"
                   value="<?= htmlspecialchars($product['price']) ?>" required>
          </div>

          <div class="form-group">
            <label>Stock Quantity *</label>
            <input type="number" min="0" name="stock" class="form-control"
                   value="<?= htmlspecialchars($product['stock']) ?>" required>
          </div>

        </div>

        <div style="margin-top:24px;display:flex;gap:10px;">
          <button type="submit" class="btn btn-primary">Update Product</button>
          <a href="products.php" class="btn btn-ghost">Cancel</a>
        </div>
      </form>
    </div>
  </div>

<?php require_once 'partials/footer.php'; ?>