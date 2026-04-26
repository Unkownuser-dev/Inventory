<?php
require_once 'config/auth.php';
requireLogin();
require_once 'config/db.php';

$db    = getDB();
$error = '';
$msg   = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// Add
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name'] ?? '');
    if ($name) {
        $stmt = $db->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param('s', $name);
        $stmt->execute();
        $_SESSION['flash'] = "Category \"$name\" added.";
        header('Location: categories.php');
        exit;
    } else { $error = 'Category name required.'; }
}

// Edit
if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id   = (int)$_POST['id'];
    $name = trim($_POST['name'] ?? '');
    if ($name && $id) {
        $stmt = $db->prepare("UPDATE categories SET name=? WHERE id=?");
        $stmt->bind_param('si', $name, $id);
        $stmt->execute();
        $_SESSION['flash'] = "Category updated.";
        header('Location: categories.php');
        exit;
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id   = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM categories WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $_SESSION['flash'] = "Category deleted.";
    header('Location: categories.php');
    exit;
}

$edit_cat = null;
if (isset($_GET['edit'])) {
    $eid  = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->bind_param('i', $eid);
    $stmt->execute();
    $edit_cat = $stmt->get_result()->fetch_assoc();
}

$categories = $db->query("SELECT c.*, COUNT(p.id) AS product_count
                           FROM categories c
                           LEFT JOIN products p ON p.category_id = c.id
                           GROUP BY c.id ORDER BY c.name");

$pageTitle = 'Categories — Inventra';
require_once 'partials/header.php';
?>

  <div class="topbar">
    <div>
      <div class="page-title">Categories</div>
      <div class="page-subtitle">Organise your product groups</div>
    </div>
  </div>

  <div class="content">
    <?php if ($msg): ?><div class="alert alert-success">✓ <?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

    <div style="display:grid;grid-template-columns:320px 1fr;gap:24px;align-items:start;">

      <!-- Form -->
      <div class="card">
        <div style="font-weight:600;font-size:14px;margin-bottom:16px;">
          <?= $edit_cat ? '✏️ Edit Category' : '➕ Add Category' ?>
        </div>
        <form method="POST">
          <input type="hidden" name="action" value="<?= $edit_cat ? 'edit' : 'add' ?>">
          <?php if ($edit_cat): ?>
            <input type="hidden" name="id" value="<?= $edit_cat['id'] ?>">
          <?php endif; ?>
          <div class="form-group" style="margin-bottom:14px;">
            <label>Category Name</label>
            <input type="text" name="name" class="form-control"
                   placeholder="e.g. Electronics"
                   value="<?= htmlspecialchars($edit_cat['name'] ?? '') ?>" required>
          </div>
          <div style="display:flex;gap:8px;">
            <button type="submit" class="btn btn-primary" style="flex:1">
              <?= $edit_cat ? 'Update' : 'Add Category' ?>
            </button>
            <?php if ($edit_cat): ?>
              <a href="categories.php" class="btn btn-ghost">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </div>

      <!-- List -->
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Name</th><th>Products</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php $i=1; while($cat = $categories->fetch_assoc()): ?>
              <tr>
                <td style="color:var(--muted);font-size:12px"><?= $i++ ?></td>
                <td style="font-weight:500"><?= htmlspecialchars($cat['name']) ?></td>
                <td><span class="badge badge-success"><?= $cat['product_count'] ?> products</span></td>
                <td style="display:flex;gap:6px;">
                  <a href="categories.php?edit=<?= $cat['id'] ?>" class="btn btn-edit-sm">Edit</a>
                  <a href="categories.php?delete=<?= $cat['id'] ?>"
                     class="btn btn-danger-sm"
                     onclick="return confirm('Delete this category? Products will be uncategorized.')">
                    Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>

<?php require_once 'partials/footer.php'; ?>