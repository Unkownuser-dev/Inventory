<?php
require_once 'config/auth.php';
requireLogin();
require_once 'config/db.php';

$db      = getDB();
$search  = trim($_GET['search'] ?? '');
$cat_filter = (int)($_GET['category'] ?? 0);
$msg     = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$where  = [];
$params = [];
$types  = '';

if ($search !== '') {
    $like = '%' . $search . '%';
    $where[]  = '(p.name LIKE ? OR p.sku LIKE ?)';
    $params[] = $like;
    $params[] = $like;
    $types   .= 'ss';
}
if ($cat_filter > 0) {
    $where[]  = 'p.category_id = ?';
    $params[] = $cat_filter;
    $types   .= 'i';
}

$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id";
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY p.id DESC';

if ($params) {
    $stmt = $db->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $products = $stmt->get_result();
} else {
    $products = $db->query($sql);
}

$categories = $db->query("SELECT * FROM categories ORDER BY name");
$pageTitle  = 'Products — Inventra';
require_once 'partials/header.php';
?>

  <div class="topbar">
    <div>
      <div class="page-title">Products</div>
      <div class="page-subtitle">Manage your inventory items</div>
    </div>
    <a href="product_add.php" class="btn btn-primary">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add Product
    </a>
  </div>

  <div class="content">

    <?php if ($msg): ?>
      <div class="alert alert-success">✓ <?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <!-- Filters -->
    <form method="GET" style="display:flex;gap:12px;align-items:center;margin-bottom:20px;flex-wrap:wrap;">
      <div class="search-bar">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="16.5" y1="16.5" x2="22" y2="22"/></svg>
        <input type="text" name="search" placeholder="Search products or SKU…" value="<?= htmlspecialchars($search) ?>">
      </div>
      <select name="category" class="form-control" style="width:auto;padding:10px 14px;">
        <option value="0">All Categories</option>
        <?php $categories->data_seek(0); while ($cat = $categories->fetch_assoc()): ?>
          <option value="<?= $cat['id'] ?>" <?= $cat_filter == $cat['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($cat['name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
      <button type="submit" class="btn btn-ghost">Filter</button>
      <?php if ($search || $cat_filter): ?>
        <a href="products.php" class="btn btn-ghost" style="color:var(--danger);">Clear</a>
      <?php endif; ?>
    </form>

    <div class="card">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Product Name</th>
              <th>SKU</th>
              <th>Category</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $i = 1;
          $found = false;
          while ($p = $products->fetch_assoc()):
            $found = true;
          ?>
            <tr>
              <td style="color:var(--muted);font-size:12px"><?= $i++ ?></td>
              <td style="font-weight:500"><?= htmlspecialchars($p['name']) ?></td>
              <td><span class="sku"><?= htmlspecialchars($p['sku'] ?? '—') ?></span></td>
              <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
              <td>₱<?= number_format($p['price'], 2) ?></td>
              <td><?= $p['stock'] ?></td>
              <td>
                <?php if ($p['stock'] == 0): ?>
                  <span class="badge badge-danger">Out of Stock</span>
                <?php elseif ($p['stock'] < 10): ?>
                  <span class="badge badge-warning">Low Stock</span>
                <?php else: ?>
                  <span class="badge badge-success">In Stock</span>
                <?php endif; ?>
              </td>
              <td style="display:flex;gap:6px;align-items:center;">
                <a href="product_edit.php?id=<?= $p['id'] ?>" class="btn btn-edit-sm">Edit</a>
                <a href="product_delete.php?id=<?= $p['id'] ?>"
                   class="btn btn-danger-sm"
                   onclick="return confirm('Delete \'<?= addslashes($p['name']) ?>\'? This cannot be undone.')">
                  Delete
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php if (!$found): ?>
            <tr><td colspan="8" style="text-align:center;padding:40px;color:var(--muted);">No products found.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

<?php require_once 'partials/footer.php'; ?>