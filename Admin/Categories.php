<?php 

session_start();
require_once '../db.php';


if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header('location: ../Auth/log in.php');
    exit;
}

$error = '';
$success = '';

if(isset($_GET['delete'])){
    $delete = (INT) $_GET['delete'];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM prompts WHERE category_id = ?");
    $stmt->execute([$delete]);
    $count = $stmt->fetchColumn();
    if ($count > 0) {
        $error = "Cannot delete — this category has $count prompt(s) linked to it.";
    } else {
        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$del_id]);
        $success = "Category deleted successfully.";
    }
}
 
// ── GET all categories with prompt count ──
$categories = $pdo->query("
    SELECT categories.*, COUNT(prompts.id) AS prompt_count
    FROM categories
    LEFT JOIN prompts ON categories.id = prompts.category_id
    GROUP BY categories.id
    ORDER BY categories.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
 
// Quick stats
$total_prompts_all = array_sum(array_column($categories, 'prompt_count'));
$active_cats       = count(array_filter($categories, fn($c) => $c['prompt_count'] > 0));
$empty_cats        = count($categories) - $active_cats;

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PromptVault — Categories</title>
 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet"/>
 
  <style>
    :root {
      --bg:      #0a0d14;
      --surface: #111520;
      --surface2:#13182a;
      --border:  #1e2535;
      --accent:  #00f5a0;
      --accent2: #00b4d8;
      --warning: #ffd166;
      --danger:  #ef476f;
      --purple:  #a78bfa;
      --text:    #e8eaf0;
      --muted:   #5a6380;
    }
 
    * { box-sizing: border-box; margin: 0; padding: 0; }
 
    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Syne', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
 
    body::before {
      content: '';
      position: fixed; inset: 0;
      background-image:
        linear-gradient(var(--border) 1px, transparent 1px),
        linear-gradient(90deg, var(--border) 1px, transparent 1px);
      background-size: 50px 50px;
      opacity: .15;
      pointer-events: none;
      z-index: 0;
    }
 
    .blob {
      position: fixed; border-radius: 50%;
      filter: blur(140px); opacity: .07;
      pointer-events: none; z-index: 0;
    }
    .blob-1 { width:420px; height:420px; background:var(--purple); top:-100px; left:-100px; }
    .blob-2 { width:320px; height:320px; background:var(--accent2); bottom:-80px; right:-80px; }
 
    /* ── NAVBAR ── */
    .navbar {
      background: rgba(10,13,20,.93);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border);
      padding: .9rem 0;
      position: sticky; top: 0; z-index: 100;
    }
    .navbar-brand {
      font-family: 'Space Mono', monospace;
      font-weight: 700; font-size: 1.1rem;
      color: var(--accent) !important; text-decoration: none;
    }
    .navbar-brand span { color: var(--text); }
 
    .admin-badge {
      background: rgba(167,139,250,.15);
      border: 1px solid rgba(167,139,250,.3);
      color: var(--purple);
      font-family: 'Space Mono', monospace;
      font-size: .7rem; padding: .25rem .7rem;
      border-radius: 100px; font-weight: 700; letter-spacing: .5px;
    }
 
    .btn-nav {
      background: transparent; color: var(--muted);
      font-size: .85rem; padding: .45rem 1rem;
      border-radius: 7px; border: 1px solid var(--border);
      text-decoration: none; display: inline-flex;
      align-items: center; gap: .4rem; transition: all .2s;
    }
    .btn-nav:hover { border-color: var(--accent); color: var(--accent); }
    .btn-nav-danger:hover { border-color: var(--danger); color: var(--danger); }
 
    /* ── PAGE ── */
    .page-wrap {
      flex: 1; position: relative; z-index: 1;
      padding: 2.5rem 0 5rem;
    }
 
    /* ── BREADCRUMB ── */
    .breadcrumb-custom {
      display: flex; align-items: center; gap: .5rem;
      font-family: 'Space Mono', monospace; font-size: .75rem;
      color: var(--muted); margin-bottom: 1.5rem;
      animation: fadeUp .4s ease both;
    }
    .breadcrumb-custom a { color: var(--muted); text-decoration: none; transition: color .2s; }
    .breadcrumb-custom a:hover { color: var(--accent); }
    .breadcrumb-custom .sep { color: var(--border); }
    .breadcrumb-custom .current { color: var(--purple); }
 
    /* ── PAGE HEADER ── */
    .page-header {
      display: flex; align-items: flex-end;
      justify-content: space-between; flex-wrap: wrap;
      gap: 1rem; margin-bottom: 2rem;
      animation: fadeUp .5s ease both;
    }
 
    .eyebrow {
      font-family: 'Space Mono', monospace; font-size: .72rem;
      color: var(--purple); letter-spacing: 2px;
      text-transform: uppercase; margin-bottom: .5rem;
    }
 
    .page-header h1 {
      font-size: 2.2rem; font-weight: 800; letter-spacing: -1.5px;
    }
    .page-header h1 span {
      background: linear-gradient(90deg, var(--purple), var(--accent));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .page-header p { color: var(--muted); font-size: .9rem; margin-top: .4rem; }
 
    .total-pill {
      background: var(--surface); border: 1px solid var(--border);
      border-radius: 12px; padding: 1rem 1.5rem; text-align: center; flex-shrink: 0;
    }
    .total-pill .num {
      font-family: 'Space Mono', monospace; font-size: 2rem;
      font-weight: 700; color: var(--purple); line-height: 1;
    }
    .total-pill .lbl { font-size: .78rem; color: var(--muted); margin-top: .3rem; }
 
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(18px); }
      to   { opacity: 1; transform: translateY(0); }
    }
 
    /* ── ALERTS ── */
    .alert-custom {
      border-radius: 10px; padding: .9rem 1.2rem;
      font-size: .88rem; display: flex; align-items: center;
      gap: .6rem; margin-bottom: 1.5rem; border: 1px solid;
      animation: fadeUp .4s ease both;
    }
    .alert-danger-custom  { background: rgba(239,71,111,.08); border-color: rgba(239,71,111,.3); color: #ff8fab; }
    .alert-success-custom { background: rgba(0,245,160,.08);  border-color: rgba(0,245,160,.3);  color: var(--accent); }
 
    /* ── STATS ROW ── */
    .stats-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
      margin-bottom: 2rem;
      animation: fadeUp .5s .05s ease both;
    }
 
    .stat-mini {
      background: var(--surface); border: 1px solid var(--border);
      border-radius: 12px; padding: 1.1rem 1.3rem;
      display: flex; align-items: center; gap: .9rem;
    }
 
    .stat-mini-icon {
      width: 38px; height: 38px; border-radius: 9px;
      display: flex; align-items: center;
      justify-content: center; font-size: 1rem; flex-shrink: 0;
    }
    .stat-mini-icon.purple { background: rgba(167,139,250,.1); border: 1px solid rgba(167,139,250,.2); color: var(--purple); }
    .stat-mini-icon.green  { background: rgba(0,245,160,.1);   border: 1px solid rgba(0,245,160,.2);   color: var(--accent); }
    .stat-mini-icon.blue   { background: rgba(0,180,216,.1);   border: 1px solid rgba(0,180,216,.2);   color: var(--accent2); }
 
    .stat-mini-num { font-family: 'Space Mono', monospace; font-size: 1.4rem; font-weight: 700; line-height: 1; }
    .stat-mini-num.purple { color: var(--purple); }
    .stat-mini-num.green  { color: var(--accent); }
    .stat-mini-num.blue   { color: var(--accent2); }
    .stat-mini-lbl { font-size: .75rem; color: var(--muted); margin-top: .2rem; }
 
    /* ── MAIN CARD ── */
    .main-card {
      background: var(--surface); border: 1px solid var(--border);
      border-radius: 16px; overflow: hidden;
      animation: fadeUp .5s .1s ease both; position: relative;
    }
    .main-card::before {
      content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
      background: linear-gradient(90deg, var(--purple), var(--accent2), var(--accent));
    }
 
    .main-card-header {
      background: var(--surface2); border-bottom: 1px solid var(--border);
      padding: 1.1rem 1.8rem; display: flex; align-items: center;
      gap: .7rem; margin-top: 3px;
    }
    .main-card-header i { color: var(--purple); font-size: 1.1rem; }
    .main-card-header h5 { font-size: .95rem; font-weight: 700; margin: 0; flex: 1; }
 
    .header-count {
      font-family: 'Space Mono', monospace; font-size: .72rem;
      color: var(--muted); background: rgba(255,255,255,.04);
      border: 1px solid var(--border); padding: .2rem .7rem; border-radius: 100px;
    }
 
    /* ── CATEGORY GRID ── */
    .cat-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
      gap: 1px;
      background: var(--border);
    }
 
    .cat-cell {
      background: var(--surface);
      padding: 1.4rem 1.8rem;
      display: flex; align-items: center; gap: 1.1rem;
      transition: background .2s;
      animation: fadeUp .4s ease both;
      position: relative; overflow: hidden;
    }
 
    .cat-cell:nth-child(1) { animation-delay: .05s; }
    .cat-cell:nth-child(2) { animation-delay: .10s; }
    .cat-cell:nth-child(3) { animation-delay: .15s; }
    .cat-cell:nth-child(4) { animation-delay: .20s; }
    .cat-cell:nth-child(5) { animation-delay: .25s; }
    .cat-cell:nth-child(6) { animation-delay: .30s; }
    .cat-cell:nth-child(7) { animation-delay: .35s; }
    .cat-cell:nth-child(8) { animation-delay: .40s; }
 
    .cat-cell:hover { background: rgba(167,139,250,.04); }
 
    .cat-cell::before {
      content: ''; position: absolute;
      left: 0; top: 0; bottom: 0; width: 3px;
      background: linear-gradient(180deg, var(--purple), var(--accent2));
      opacity: 0; transition: opacity .2s;
    }
    .cat-cell:hover::before { opacity: 1; }
 
    .cat-icon {
      width: 46px; height: 46px;
      background: rgba(167,139,250,.08);
      border: 1px solid rgba(167,139,250,.15);
      border-radius: 12px; display: flex;
      align-items: center; justify-content: center;
      color: var(--purple); font-size: 1.1rem; flex-shrink: 0;
      transition: background .2s, border-color .2s;
    }
    .cat-cell:hover .cat-icon {
      background: rgba(167,139,250,.14);
      border-color: rgba(167,139,250,.3);
    }
 
    .cat-info { flex: 1; min-width: 0; }
 
    .cat-name {
      font-size: .98rem; font-weight: 700; margin-bottom: .3rem;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
 
    .cat-meta { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
 
    .prompt-badge {
      display: inline-flex; align-items: center; gap: .3rem;
      font-family: 'Space Mono', monospace; font-size: .72rem;
      font-weight: 700; padding: .2rem .65rem;
      border-radius: 100px; border: 1px solid;
    }
    .prompt-badge.has-prompts { background: rgba(0,245,160,.08); border-color: rgba(0,245,160,.2); color: var(--accent); }
    .prompt-badge.no-prompts  { background: rgba(255,255,255,.04); border-color: var(--border); color: var(--muted); }
 
    .cat-date {
      font-family: 'Space Mono', monospace; font-size: .7rem;
      color: var(--muted); display: flex; align-items: center; gap: .3rem;
    }
 
    /* delete */
    .btn-delete {
      background: transparent; border: 1px solid var(--border);
      color: var(--muted); font-size: .8rem; font-weight: 600;
      padding: .38rem .85rem; border-radius: 8px; text-decoration: none;
      display: inline-flex; align-items: center; gap: .35rem;
      transition: all .2s; font-family: 'Syne', sans-serif;
      white-space: nowrap; flex-shrink: 0;
    }
    .btn-delete:hover {
      background: rgba(239,71,111,.08);
      border-color: var(--danger); color: var(--danger);
    }
 
    .btn-locked {
      background: transparent; border: 1px solid var(--border);
      color: var(--border); font-size: .8rem; padding: .38rem .85rem;
      border-radius: 8px; display: inline-flex; align-items: center;
      gap: .35rem; cursor: not-allowed; white-space: nowrap; flex-shrink: 0;
    }
 
    /* ── EMPTY STATE ── */
    .empty-state { text-align: center; padding: 4rem 2rem; }
    .empty-icon {
      width: 64px; height: 64px;
      background: rgba(167,139,250,.08); border: 1px solid rgba(167,139,250,.15);
      border-radius: 16px; display: flex; align-items: center;
      justify-content: center; font-size: 1.8rem; color: var(--purple);
      margin: 0 auto 1.2rem;
    }
    .empty-state h5 { font-size: 1.1rem; font-weight: 700; margin-bottom: .5rem; }
    .empty-state p  { color: var(--muted); font-size: .88rem; }
 
    /* ── FOOTER ── */
    footer {
      border-top: 1px solid var(--border); padding: 1.2rem 0;
      text-align: center; font-family: 'Space Mono', monospace;
      font-size: .75rem; color: var(--muted); position: relative; z-index: 1;
    }
  </style>
</head>
<body>
 
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
 
  <!-- ═══════════ NAVBAR ═══════════ -->
  <nav class="navbar">
    <div class="container d-flex align-items-center gap-3">
      <a class="navbar-brand me-auto" href="../prompts/index.php">
        <i class="bi bi-braces-asterisk me-2"></i>Prompt<span>Vault</span>
      </a>
      <span class="admin-badge">
        <i class="bi bi-shield-check me-1"></i> ADMIN
      </span>
      <a href="dashboard.php" class="btn-nav">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <a href="../prompts/index.php" class="btn-nav">
        <i class="bi bi-grid-3x3-gap"></i> Library
      </a>
      <a href="../auth/log out.php" class="btn-nav btn-nav-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </div>
  </nav>
 
  <!-- ═══════════ PAGE ═══════════ -->
  <div class="page-wrap">
    <div class="container">
 
      <!-- Breadcrumb -->
      <div class="breadcrumb-custom">
        <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <span class="sep">/</span>
        <span class="current"><i class="bi bi-tags me-1"></i>Categories</span>
      </div>
 
      <!-- Page Header -->
      <div class="page-header">
        <div>
          <div class="eyebrow">// Admin Panel</div>
          <h1>All <span>Categories</span></h1>
          <p>Overview of every prompt category on the platform</p>
        </div>
        <div class="total-pill">
          <div class="num"><?= count($categories) ?></div>
          <div class="lbl">Categories</div>
        </div>
      </div>
 
      <!-- Alerts -->
      <?php if ($error): ?>
        <div class="alert-custom alert-danger-custom">
          <i class="bi bi-exclamation-circle-fill"></i>
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>
 
      <?php if ($success): ?>
        <div class="alert-custom alert-success-custom">
          <i class="bi bi-check-circle-fill"></i>
          <?= htmlspecialchars($success) ?>
        </div>
      <?php endif; ?>
 
      <!-- Stats Row -->
      <div class="stats-row">
        <div class="stat-mini">
          <div class="stat-mini-icon purple"><i class="bi bi-tags"></i></div>
          <div>
            <div class="stat-mini-num purple"><?= count($categories) ?></div>
            <div class="stat-mini-lbl">Total Categories</div>
          </div>
        </div>
        <div class="stat-mini">
          <div class="stat-mini-icon green"><i class="bi bi-check-circle"></i></div>
          <div>
            <div class="stat-mini-num green"><?= $active_cats ?></div>
            <div class="stat-mini-lbl">Active (with prompts)</div>
          </div>
        </div>
        <div class="stat-mini">
          <div class="stat-mini-icon blue"><i class="bi bi-braces"></i></div>
          <div>
            <div class="stat-mini-num blue"><?= $total_prompts_all ?></div>
            <div class="stat-mini-lbl">Total Prompts</div>
          </div>
        </div>
      </div>
 
      <!-- Main Card -->
      <div class="main-card">
 
        <div class="main-card-header">
          <i class="bi bi-tags-fill"></i>
          <h5>Category List</h5>
          <span class="header-count"><?= count($categories) ?> total</span>
        </div>
 
        <?php if (empty($categories)): ?>
          <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-tags"></i></div>
            <h5>No categories found</h5>
            <p>No categories have been added to the platform yet.</p>
          </div>
 
        <?php else: ?>
          <div class="cat-grid">
            <?php foreach ($categories as $cat): ?>
              <div class="cat-cell">
 
                <div class="cat-icon">
                  <i class="bi bi-tag-fill"></i>
                </div>
 
                <div class="cat-info">
                  <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
                  <div class="cat-meta">
                    <span class="prompt-badge <?= $cat['prompt_count'] > 0 ? 'has-prompts' : 'no-prompts' ?>">
                      <i class="bi bi-braces"></i>
                      <?= $cat['prompt_count'] ?>
                      <?= (int)$cat['prompt_count'] === 1 ? 'prompt' : 'prompts' ?>
                    </span>
                    <span class="cat-date">
                      <i class="bi bi-calendar3"></i>
                      <?= date('d M Y', strtotime($cat['created_at'])) ?>
                    </span>
                  </div>
                </div>
 
                <?php if ($cat['prompt_count'] > 0): ?>
                  <span
                    class="btn-locked"
                    data-bs-toggle="tooltip"
                    data-bs-placement="left"
                    title="Cannot delete — has linked prompts">
                    <i class="bi bi-lock"></i> Locked
                  </span>
                <?php else: ?>
                  <a
                    href="categories.php?delete=<?= $cat['id'] ?>"
                    class="btn-delete"
                    onclick="return confirm('Delete \'<?= htmlspecialchars($cat['name']) ?>\'? This cannot be undone.')">
                    <i class="bi bi-trash3"></i> Delete
                  </a>
                <?php endif; ?>
 
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
 
      </div>
 
    </div>
  </div>
 
  <!-- FOOTER -->
  <footer>
    PromptVault &nbsp;·&nbsp; Admin Panel &nbsp;·&nbsp; DevGenius Solutions &nbsp;·&nbsp; 2026
  </footer>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
      .forEach(el => new bootstrap.Tooltip(el));
  </script>
 
</body>
</html>
 