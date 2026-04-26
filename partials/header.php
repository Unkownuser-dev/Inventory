<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'Inventra' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg: #0d0f14;
    --surface: #161920;
    --surface2: #1c202c;
    --border: rgba(255,255,255,0.07);
    --accent: #5b8af0;
    --accent-glow: rgba(91,138,240,0.22);
    --success: #4caf84;
    --warning: #f0a742;
    --danger: #f06b6b;
    --text: #eef0f6;
    --muted: #7a7f96;
    --sidebar-w: 240px;
  }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    display: flex;
  }

  /* ── SIDEBAR ── */
  .sidebar {
    width: var(--sidebar-w);
    background: var(--surface);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0; left: 0; bottom: 0;
    z-index: 100;
  }
  .sidebar-logo {
    padding: 28px 24px 20px;
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 800;
    background: linear-gradient(135deg, #fff 40%, var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    border-bottom: 1px solid var(--border);
  }
  .sidebar-logo span { font-size: 11px; display: block; -webkit-text-fill-color: var(--muted); font-family: 'DM Sans', sans-serif; font-weight: 400; margin-top: 2px; }

  nav { flex: 1; padding: 16px 12px; }
  .nav-label { font-size: 10px; letter-spacing: 1.2px; color: var(--muted); padding: 0 12px; margin: 16px 0 6px; text-transform: uppercase; }
  .nav-item {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 12px;
    border-radius: 9px;
    color: var(--muted);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: background .15s, color .15s;
    margin-bottom: 2px;
  }
  .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; }
  .nav-item:hover { background: rgba(255,255,255,0.05); color: var(--text); }
  .nav-item.active { background: var(--accent-glow); color: var(--accent); }

  .sidebar-user {
    border-top: 1px solid var(--border);
    padding: 16px;
    display: flex; align-items: center; gap: 12px;
  }
  .avatar {
    width: 36px; height: 36px; border-radius: 50%;
    background: var(--accent);
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 14px; color: #fff; flex-shrink: 0;
  }
  .user-info { flex: 1; overflow: hidden; }
  .user-name { font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .user-role { font-size: 11px; color: var(--muted); }
  .logout-btn {
    display: flex; align-items: center; justify-content: center;
    width: 30px; height: 30px;
    border-radius: 8px;
    color: var(--muted);
    text-decoration: none;
    transition: background .15s, color .15s;
  }
  .logout-btn:hover { background: rgba(240,107,107,0.15); color: var(--danger); }

  /* ── MAIN ── */
  .main {
    margin-left: var(--sidebar-w);
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  .topbar {
    padding: 20px 32px;
    border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between;
  }
  .page-title { font-family: 'Syne', sans-serif; font-size: 22px; font-weight: 700; }
  .page-subtitle { font-size: 13px; color: var(--muted); margin-top: 2px; }

  .content { padding: 28px 32px; flex: 1; }

  /* ── CARDS ── */
  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 24px;
  }

  /* ── STAT CARDS ── */
  .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px,1fr)); gap: 16px; margin-bottom: 28px; }
  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px;
    position: relative;
    overflow: hidden;
  }
  .stat-card::after {
    content: '';
    position: absolute;
    right: -20px; bottom: -20px;
    width: 100px; height: 100px;
    border-radius: 50%;
    background: var(--stat-color, var(--accent));
    opacity: .06;
  }
  .stat-icon { font-size: 24px; margin-bottom: 14px; }
  .stat-value { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 700; }
  .stat-label { font-size: 12px; color: var(--muted); margin-top: 4px; }

  /* ── TABLE ── */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  thead th {
    text-align: left;
    padding: 10px 14px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
  }
  tbody tr { border-bottom: 1px solid var(--border); transition: background .15s; }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: rgba(255,255,255,0.025); }
  td { padding: 13px 14px; vertical-align: middle; }

  /* ── BADGES ── */
  .badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }
  .badge-success { background: rgba(76,175,132,0.15); color: var(--success); }
  .badge-warning { background: rgba(240,167,66,0.15); color: var(--warning); }
  .badge-danger  { background: rgba(240,107,107,0.15); color: var(--danger); }

  /* ── BUTTONS ── */
  .btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 18px;
    border-radius: 9px;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: opacity .15s, transform .1s, box-shadow .2s;
  }
  .btn:active { transform: scale(0.97); }
  .btn-primary { background: var(--accent); color: #fff; box-shadow: 0 4px 16px var(--accent-glow); }
  .btn-primary:hover { opacity: .88; }
  .btn-ghost { background: rgba(255,255,255,0.06); color: var(--text); }
  .btn-ghost:hover { background: rgba(255,255,255,0.1); }
  .btn-danger-sm { background: rgba(240,107,107,0.12); color: var(--danger); padding: 6px 12px; font-size: 12px; border-radius: 7px; }
  .btn-danger-sm:hover { background: rgba(240,107,107,0.22); }
  .btn-edit-sm { background: rgba(91,138,240,0.12); color: var(--accent); padding: 6px 12px; font-size: 12px; border-radius: 7px; }
  .btn-edit-sm:hover { background: rgba(91,138,240,0.22); }

  /* ── FORMS ── */
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
  .form-group { display: flex; flex-direction: column; gap: 7px; }
  .form-group.full { grid-column: 1 / -1; }
  .form-group label { font-size: 12px; font-weight: 500; color: var(--muted); }
  .form-control {
    padding: 11px 14px;
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--border);
    border-radius: 9px;
    color: var(--text);
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
  }
  .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-glow); }
  textarea.form-control { resize: vertical; min-height: 90px; }
  select.form-control {
    background-color: rgba(255,255,255,0.04);
    color: var(--text);
  }
  select.form-control option {
    background-color: #1a1f2b;
    color: var(--text);
  }
  select.form-control option:checked {
    background-color: var(--accent);
    color: #fff;
  }

  /* ── ALERT ── */
  .alert {
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 20px;
  }
  .alert-success { background: rgba(76,175,132,0.12); border: 1px solid rgba(76,175,132,0.3); color: var(--success); }
  .alert-error   { background: rgba(240,107,107,0.12); border: 1px solid rgba(240,107,107,0.3); color: var(--danger); }

  /* ── SEARCH BAR ── */
  .search-bar {
    display: flex; align-items: center; gap: 10px;
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--border);
    border-radius: 9px;
    padding: 0 14px;
  }
  .search-bar svg { color: var(--muted); flex-shrink: 0; }
  .search-bar input { background: none; border: none; outline: none; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 14px; padding: 10px 0; width: 220px; }

  /* ── SKU ── */
  .sku { font-family: 'DM Mono', monospace; font-size: 12px; color: var(--muted); background: rgba(255,255,255,0.05); padding: 2px 8px; border-radius: 5px; }

  /* Scrollbar */
  ::-webkit-scrollbar { width: 6px; height: 6px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 3px; }
</style>
</head>
<body>

<?php
$user    = currentUser();
$initial = strtoupper(substr($user['name'], 0, 1));
$current = basename($_SERVER['PHP_SELF'], '.php');
?>

<aside class="sidebar">
  <div class="sidebar-logo">Inventra <span>Product Management</span></div>
  <nav>
    <div class="nav-label">Main</div>
    <a href="dashboard.php" class="nav-item <?= $current==='dashboard'?'active':'' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>
    <div class="nav-label">Inventory</div>
    <a href="products.php" class="nav-item <?= $current==='products'?'active':'' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
      Products
    </a>
    <a href="product_add.php" class="nav-item <?= $current==='product_add'?'active':'' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
      Add Product
    </a>
    <a href="categories.php" class="nav-item <?= $current==='categories'?'active':'' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h10M4 18h6"/></svg>
      Categories
    </a>
  </nav>
  <div class="sidebar-user">
    <div class="avatar"><?= $initial ?></div>
    <div class="user-info">
      <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
      <div class="user-role">Administrator</div>
    </div>
    <a href="logout.php" class="logout-btn" title="Sign out">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </a>
  </div>
</aside>

<main class="main">