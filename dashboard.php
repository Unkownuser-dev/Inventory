<?php
require_once 'config/auth.php';
requireLogin();
require_once 'config/db.php';

$db = getDB();

$total_products  = $db->query("SELECT COUNT(*) AS c FROM products")->fetch_assoc()['c'];
$total_stock     = $db->query("SELECT COALESCE(SUM(stock),0) AS c FROM products")->fetch_assoc()['c'];
$total_value     = $db->query("SELECT COALESCE(SUM(price*stock),0) AS c FROM products")->fetch_assoc()['c'];
$low_stock       = $db->query("SELECT COUNT(*) AS c FROM products WHERE stock < 10")->fetch_assoc()['c'];
$total_categories= $db->query("SELECT COUNT(*) AS c FROM categories")->fetch_assoc()['c'];

$recent = $db->query("
  SELECT p.*, c.name AS category_name
  FROM products p
  LEFT JOIN categories c ON p.category_id = c.id
  ORDER BY p.created_at DESC
  LIMIT 6
");

$pageTitle = 'Dashboard — Inventra';
require_once 'partials/header.php';
?>

  <div class="topbar">
    <div>
      <div class="page-title">Dashboard</div>
      <div class="page-subtitle">Welcome back, <?= htmlspecialchars(currentUser()['name']) ?>!</div>
    </div>
    <a href="product_add.php" class="btn btn-primary">
      <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add Product
    </a>
  </div>

  <div class="content">

    <div class="stats-grid">
      <div class="stat-card" style="--stat-color: var(--accent)">
        <div class="stat-icon">📦</div>
        <div class="stat-value"><?= number_format($total_products) ?></div>
        <div class="stat-label">Total Products</div>
      </div>
      <div class="stat-card" style="--stat-color: var(--success)">
        <div class="stat-icon">🏷️</div>
        <div class="stat-value"><?= number_format($total_categories) ?></div>
        <div class="stat-label">Categories</div>
      </div>
      <div class="stat-card" style="--stat-color: var(--warning)">
        <div class="stat-icon">📊</div>
        <div class="stat-value"><?= number_format($total_stock) ?></div>
        <div class="stat-label">Total Stock Units</div>
      </div>
      <div class="stat-card" style="--stat-color: var(--danger)">
        <div class="stat-icon">⚠️</div>
        <div class="stat-value"><?= number_format($low_stock) ?></div>
        <div class="stat-label">Low Stock (< 10)</div>
      </div>
      <div class="stat-card" style="--stat-color: var(--success); grid-column: span 1;">
        <div class="stat-icon">💰</div>
        <div class="stat-value" style="font-size:22px">₱<?= number_format($total_value, 2) ?></div>
        <div class="stat-label">Total Inventory Value</div>
      </div>
    </div>

    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;">
        <div style="font-weight:600;font-size:15px;">Recently Added Products</div>
        <a href="products.php" class="btn btn-ghost" style="font-size:12px;padding:7px 14px;">View All →</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Product</th>
              <th>SKU</th>
              <th>Category</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($p = $recent->fetch_assoc()): ?>
            <tr>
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
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>

<?php require_once 'partials/footer.php'; ?>