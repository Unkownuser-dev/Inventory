<?php
require_once 'config/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

require_once 'config/db.php';

$login_error    = '';
$signup_error   = '';
$signup_success = '';
$active_tab     = 'login';

// ── SIGN IN ──────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id, name, password FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $login_error = 'Invalid email or password.';
        }
    } else {
        $login_error = 'Please fill in all fields.';
    }
}

// ── SIGN UP ──────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'register') {
    $active_tab = 'signup';
    $name       = trim($_POST['reg_name'] ?? '');
    $email      = trim($_POST['reg_email'] ?? '');
    $password   = $_POST['reg_password'] ?? '';
    $confirm    = $_POST['reg_confirm'] ?? '';

    if (!$name || !$email || !$password || !$confirm) {
        $signup_error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $signup_error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $signup_error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $signup_error = 'Passwords do not match.';
    } else {
        $db  = getDB();
        $chk = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $chk->bind_param('s', $email);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $signup_error = 'An account with that email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $db->prepare("INSERT INTO users (name, email, password) VALUES (?,?,?)");
            $ins->bind_param('sss', $name, $email, $hash);
            if ($ins->execute()) {
                $signup_success = 'Account created! You can now sign in.';
                $active_tab     = 'login';
            } else {
                $signup_error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventra — Sign In</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg: #0d0f14;
    --surface: #161920;
    --border: rgba(255,255,255,0.07);
    --accent: #5b8af0;
    --accent-glow: rgba(91,138,240,0.25);
    --success: #4caf84;
    --text: #eef0f6;
    --muted: #7a7f96;
    --error: #f06b6b;
  }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  body::before, body::after {
    content: '';
    position: fixed;
    border-radius: 50%;
    filter: blur(90px);
    pointer-events: none;
  }
  body::before {
    width: 500px; height: 500px;
    background: rgba(91,138,240,0.12);
    top: -150px; left: -150px;
    animation: drift 12s ease-in-out infinite alternate;
  }
  body::after {
    width: 400px; height: 400px;
    background: rgba(130,80,220,0.10);
    bottom: -100px; right: -100px;
    animation: drift 15s ease-in-out infinite alternate-reverse;
  }
  @keyframes drift { to { transform: translate(60px, 40px); } }

  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 22px;
    padding: 40px 40px 36px;
    width: 100%;
    max-width: 430px;
    position: relative;
    box-shadow: 0 28px 90px rgba(0,0,0,0.55);
    animation: slideUp .5s cubic-bezier(.22,1,.36,1) both;
    z-index: 1;
  }
  @keyframes slideUp { from { opacity:0; transform: translateY(28px); } }

  .logo {
    font-family: 'Syne', sans-serif;
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.5px;
    background: linear-gradient(135deg, #fff 40%, var(--accent));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 24px;
  }

  .tabs {
    display: flex;
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 4px;
    margin-bottom: 28px;
  }
  .tab-btn {
    flex: 1;
    padding: 9px 0;
    border: none;
    background: none;
    color: var(--muted);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 600;
    border-radius: 9px;
    cursor: pointer;
    transition: background .2s, color .2s;
  }
  .tab-btn.active {
    background: var(--accent);
    color: #fff;
    box-shadow: 0 3px 12px var(--accent-glow);
  }

  .tab-panel { display: none; }
  .tab-panel.active { display: block; }

  .field { margin-bottom: 16px; }
  label {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: var(--muted);
    margin-bottom: 7px;
    letter-spacing: 0.3px;
  }
  input[type=text],
  input[type=email],
  input[type=password] {
    width: 100%;
    padding: 12px 15px;
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text);
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
  }
  input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent-glow);
  }

  .btn {
    width: 100%;
    padding: 13px;
    background: var(--accent);
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 600;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    margin-top: 6px;
    transition: background .2s, transform .1s, box-shadow .2s;
    box-shadow: 0 4px 20px var(--accent-glow);
  }
  .btn:hover { background: #6f99f5; box-shadow: 0 6px 28px rgba(91,138,240,0.4); }
  .btn:active { transform: scale(0.98); }

  .msg {
    border-radius: 9px;
    padding: 10px 14px;
    font-size: 13px;
    margin-bottom: 16px;
  }
  .msg-error   { background: rgba(240,107,107,0.12); border: 1px solid rgba(240,107,107,0.28); color: var(--error); }
  .msg-success { background: rgba(76,175,132,0.12);  border: 1px solid rgba(76,175,132,0.28);  color: var(--success); }

  .hint { text-align: center; margin-top: 18px; font-size: 12px; color: var(--muted); }
  .hint strong { color: #aab0c6; }
  .pw-hint { font-size: 11px; color: var(--muted); margin-top: 5px; }
  .link { color: var(--accent); cursor: pointer; }
</style>
</head>
<body>
<div class="card">
  <div class="logo">Inventra</div>

  <div class="tabs">
    <button class="tab-btn <?= $active_tab==='login'?'active':'' ?>"
            onclick="switchTab('login')" type="button">Sign In</button>
    <button class="tab-btn <?= $active_tab==='signup'?'active':'' ?>"
            onclick="switchTab('signup')" type="button">Create Account</button>
  </div>

  <!-- ── LOGIN ── -->
  <div class="tab-panel <?= $active_tab==='login'?'active':'' ?>" id="panel-login">

    <?php if ($signup_success): ?>
      <div class="msg msg-success">✓ <?= htmlspecialchars($signup_success) ?></div>
    <?php endif; ?>
    <?php if ($login_error): ?>
      <div class="msg msg-error">⚠ <?= htmlspecialchars($login_error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="action" value="login">
      <div class="field">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn">Sign In →</button>
    </form>

    <div class="hint">Default: <strong>admin@inventory.com</strong> / <strong>password</strong></div>
    <div class="hint" style="margin-top:10px;">
      No account? <span class="link" onclick="switchTab('signup')">Create one</span>
    </div>
  </div>

  <!-- ── SIGN UP ── -->
  <div class="tab-panel <?= $active_tab==='signup'?'active':'' ?>" id="panel-signup">

    <?php if ($signup_error): ?>
      <div class="msg msg-error">⚠ <?= htmlspecialchars($signup_error) ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="action" value="register">
      <div class="field">
        <label>Full Name</label>
        <input type="text" name="reg_name" placeholder="Juan dela Cruz" required
               value="<?= htmlspecialchars($_POST['reg_name'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Email Address</label>
        <input type="email" name="reg_email" placeholder="you@example.com" required
               value="<?= htmlspecialchars($_POST['reg_email'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="reg_password" placeholder="••••••••" required>
        <div class="pw-hint">Minimum 6 characters</div>
      </div>
      <div class="field">
        <label>Confirm Password</label>
        <input type="password" name="reg_confirm" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn">Create Account →</button>
    </form>

    <div class="hint" style="margin-top:14px;">
      Already have an account? <span class="link" onclick="switchTab('login')">Sign in</span>
    </div>
  </div>

</div>

<script>
function switchTab(tab) {
  ['login','signup'].forEach(t => {
    document.getElementById('panel-' + t).classList.toggle('active', t === tab);
    document.querySelectorAll('.tab-btn')[t === 'login' ? 0 : 1].classList.toggle('active', t === tab);
  });
}
<?php if ($active_tab === 'signup'): ?>
document.addEventListener('DOMContentLoaded', () => switchTab('signup'));
<?php endif; ?>
</script>
</body>
</html>