<?php
session_start();
require_once '../db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header('location: ../Auth/log in.php');
    exit;
}


$totalPrompts = $pdo->query('SELECT COUNT(*) FROM prompts')->fetchColumn();
$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalCategories = $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$totalAdmins = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();

$contributors = $pdo->query('SELECT users.id, users.username, users.role, users.created_at, COUNT(prompts.id) AS total FROM users 
LEFT JOIN prompts ON users.id = prompts.user_id
GROUP BY users.id, users.username, users.role, users.created_at
ORDER BY total DESC
')->fetchAll(PDO::FETCH_ASSOC);

$recent_prompts = $pdo->query('SELECT prompts.title, prompts.created_at,
    users.username AS author,
    categories.name AS category
    FROM prompts
    INNER JOIN users ON prompts.user_id = users.id
    INNER JOIN categories ON prompts.category_id = categories.id
    ORDER BY prompts.created_at DESC
    LIMIT 5
')->fetchAll(PDO::FETCH_ASSOC);

$by_category = $pdo->query('SELECT categories.name, COUNT(prompts.id) AS total FROM categories
    LEFT JOIN prompts ON categories.id = prompts.category_id
    GROUP BY categories.id, categories.name
    ORDER BY total DESC
')->fetchAll(PDO::FETCH_ASSOC);








?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PromptVault — Admin Dashboard</title>
 
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet"/>
 
  <style>
    :root {
      --bg:       #0a0d14;
      --surface:  #111520;
      --surface2: #13182a;
      --border:   #1e2535;
      --accent:   #00f5a0;
      --accent2:  #00b4d8;
      --warning:  #ffd166;
      --danger:   #ef476f;
      --purple:   #a78bfa;
      --text:     #e8eaf0;
      --muted:    #5a6380;
    }
 
    * { box-sizing: border-box; margin: 0; padding: 0; }
 
    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'Syne', sans-serif;
      min-height: 100vh;
    }
 
    /* grid bg */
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
 
    /* blobs */
    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(140px);
      opacity: .07;
      pointer-events: none;
      z-index: 0;
    }
    .blob-1 { width: 500px; height: 500px; background: var(--purple); top: -120px; right: -120px; }
    .blob-2 { width: 350px; height: 350px; background: var(--accent); bottom: -80px; left: -80px; }
 
    /* ── NAVBAR ── */
    .navbar {
      background: rgba(10,13,20,.93);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--border);
      padding: .9rem 0;
      position: sticky;
      top: 0;
      z-index: 100;
    }
 
    .navbar-brand {
      font-family: 'Space Mono', monospace;
      font-weight: 700;
      font-size: 1.1rem;
      color: var(--accent) !important;
      text-decoration: none;
    }
    .navbar-brand span { color: var(--text); }
 
    .admin-badge {
      background: rgba(167,139,250,.15);
      border: 1px solid rgba(167,139,250,.3);
      color: var(--purple);
      font-family: 'Space Mono', monospace;
      font-size: .7rem;
      padding: .25rem .7rem;
      border-radius: 100px;
      font-weight: 700;
      letter-spacing: .5px;
    }
 
    .btn-nav {
      background: transparent;
      color: var(--muted);
      font-size: .85rem;
      padding: .45rem 1rem;
      border-radius: 7px;
      border: 1px solid var(--border);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      transition: all .2s;
    }
    .btn-nav:hover { border-color: var(--accent); color: var(--accent); }
 
    .btn-nav-danger:hover { border-color: var(--danger); color: var(--danger); }
 
    /* ── PAGE ── */
    .page-wrap {
      position: relative;
      z-index: 1;
      padding: 2.5rem 0 5rem;
    }
 
    /* ── PAGE HEADER ── */
    .page-header {
      margin-bottom: 2.5rem;
      animation: fadeUp .5s ease both;
    }
 
    .eyebrow {
      font-family: 'Space Mono', monospace;
      font-size: .72rem;
      color: var(--purple);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: .5rem;
    }
 
    .page-header h1 {
      font-size: 2.2rem;
      font-weight: 800;
      letter-spacing: -1.5px;
      line-height: 1.1;
    }
 
    .page-header h1 span {
      background: linear-gradient(90deg, var(--purple), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
 
    .page-header p {
      color: var(--muted);
      font-size: .9rem;
      margin-top: .4rem;
    }
 
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(18px); }
      to   { opacity: 1; transform: translateY(0); }
    }
 
    /* ── STAT CARDS ── */
    .stat-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem;
      position: relative;
      overflow: hidden;
      transition: transform .25s, border-color .25s;
      animation: fadeUp .5s ease both;
    }
 
    .stat-card:hover {
      transform: translateY(-3px);
      border-color: rgba(255,255,255,.1);
    }
 
    .stat-card::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 2px;
    }
 
    .stat-card.c-green::after  { background: var(--accent); }
    .stat-card.c-blue::after   { background: var(--accent2); }
    .stat-card.c-yellow::after { background: var(--warning); }
    .stat-card.c-purple::after { background: var(--purple); }
 
    .stat-icon {
      width: 44px; height: 44px;
      border-radius: 11px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      margin-bottom: 1rem;
    }
 
    .stat-icon.c-green  { background: rgba(0,245,160,.1);  color: var(--accent);  border: 1px solid rgba(0,245,160,.2); }
    .stat-icon.c-blue   { background: rgba(0,180,216,.1);  color: var(--accent2); border: 1px solid rgba(0,180,216,.2); }
    .stat-icon.c-yellow { background: rgba(255,209,102,.1);color: var(--warning); border: 1px solid rgba(255,209,102,.2); }
    .stat-icon.c-purple { background: rgba(167,139,250,.1);color: var(--purple);  border: 1px solid rgba(167,139,250,.2); }
 
    .stat-number {
      font-family: 'Space Mono', monospace;
      font-size: 2.4rem;
      font-weight: 700;
      line-height: 1;
      margin-bottom: .3rem;
    }
 
    .stat-card.c-green  .stat-number { color: var(--accent); }
    .stat-card.c-blue   .stat-number { color: var(--accent2); }
    .stat-card.c-yellow .stat-number { color: var(--warning); }
    .stat-card.c-purple .stat-number { color: var(--purple); }
 
    .stat-label {
      color: var(--muted);
      font-size: .82rem;
      font-weight: 600;
    }
 
    /* ── SECTION TITLE ── */
    .section-title {
      font-family: 'Space Mono', monospace;
      font-size: .75rem;
      color: var(--muted);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: .6rem;
    }
    .section-title::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }
 
    /* ── TABLE CARD ── */
    .data-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      overflow: hidden;
      animation: fadeUp .5s .15s ease both;
    }
 
    .data-card-header {
      background: var(--surface2);
      border-bottom: 1px solid var(--border);
      padding: 1rem 1.5rem;
      display: flex;
      align-items: center;
      gap: .6rem;
    }
 
    .data-card-header h6 {
      font-size: .9rem;
      font-weight: 700;
      margin: 0;
      flex: 1;
    }
 
    .data-card-header i { color: var(--purple); }
 
    .count-tag {
      font-family: 'Space Mono', monospace;
      font-size: .72rem;
      color: var(--muted);
      background: rgba(255,255,255,.04);
      border: 1px solid var(--border);
      padding: .2rem .6rem;
      border-radius: 100px;
    }
 
    table { width: 100%; border-collapse: collapse; }
 
    th {
      padding: .75rem 1.4rem;
      font-size: .72rem;
      font-weight: 700;
      color: var(--muted);
      text-transform: uppercase;
      letter-spacing: .6px;
      font-family: 'Space Mono', monospace;
      border-bottom: 1px solid var(--border);
      text-align: left;
      background: rgba(255,255,255,.01);
    }
 
    td {
      padding: .85rem 1.4rem;
      font-size: .88rem;
      border-bottom: 1px solid var(--border);
      vertical-align: middle;
    }
 
    tr:last-child td { border-bottom: none; }
    tbody tr { transition: background .15s; }
    tbody tr:hover td { background: rgba(255,255,255,.02); }
 
    /* rank badges */
    .rank {
      width: 30px; height: 30px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-family: 'Space Mono', monospace;
      font-size: .72rem;
      font-weight: 700;
    }
    .rank-1 { background: rgba(255,209,102,.15); color: var(--warning); border: 1px solid rgba(255,209,102,.25); }
    .rank-2 { background: rgba(0,245,160,.1);    color: var(--accent);  border: 1px solid rgba(0,245,160,.2); }
    .rank-3 { background: rgba(0,180,216,.1);    color: var(--accent2); border: 1px solid rgba(0,180,216,.2); }
    .rank-n { background: rgba(255,255,255,.04); color: var(--muted);   border: 1px solid var(--border); }
 
    /* role badge */
    .role-badge {
      font-size: .72rem;
      font-weight: 700;
      font-family: 'Space Mono', monospace;
      padding: .2rem .65rem;
      border-radius: 100px;
      border: 1px solid;
    }
    .role-admin {
      background: rgba(167,139,250,.1);
      border-color: rgba(167,139,250,.3);
      color: var(--purple);
    }
    .role-user {
      background: rgba(0,245,160,.06);
      border-color: rgba(0,245,160,.15);
      color: var(--accent);
    }
 
    /* prompt count */
    .count-pill {
      background: rgba(0,245,160,.08);
      border: 1px solid rgba(0,245,160,.15);
      color: var(--accent);
      font-family: 'Space Mono', monospace;
      font-size: .75rem;
      padding: .2rem .7rem;
      border-radius: 100px;
    }
 
    /* progress bar for category */
    .cat-bar-wrap {
      display: flex;
      align-items: center;
      gap: .8rem;
    }
    .cat-bar-track {
      flex: 1;
      height: 6px;
      background: var(--border);
      border-radius: 100px;
      overflow: hidden;
    }
    .cat-bar-fill {
      height: 100%;
      border-radius: 100px;
      background: linear-gradient(90deg, var(--accent), var(--accent2));
      transition: width 1s ease;
    }
    .cat-bar-num {
      font-family: 'Space Mono', monospace;
      font-size: .72rem;
      color: var(--muted);
      min-width: 30px;
      text-align: right;
    }
 
    /* recent prompt category tag */
    .cat-tag {
      display: inline-flex;
      align-items: center;
      gap: .3rem;
      background: rgba(0,180,216,.08);
      border: 1px solid rgba(0,180,216,.2);
      color: var(--accent2);
      font-size: .72rem;
      font-family: 'Space Mono', monospace;
      padding: .2rem .6rem;
      border-radius: 100px;
    }
 
    /* date text */
    .date-text {
      font-family: 'Space Mono', monospace;
      font-size: .75rem;
      color: var(--muted);
    }
 
    /* manage categories btn */
    .btn-manage {
      background: var(--purple);
      color: #fff;
      font-weight: 700;
      font-size: .82rem;
      padding: .4rem 1rem;
      border-radius: 7px;
      border: none;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      transition: opacity .2s, transform .2s;
    }
    .btn-manage:hover {
      opacity: .85;
      transform: translateY(-1px);
      color: #fff;
    }
 
    /* empty row */
    .empty-row td {
      text-align: center;
      color: var(--muted);
      padding: 2rem;
      font-size: .88rem;
    }
 
    /* ── FOOTER ── */
    footer {
      border-top: 1px solid var(--border);
      padding: 1.2rem 0;
      text-align: center;
      font-family: 'Space Mono', monospace;
      font-size: .75rem;
      color: var(--muted);
      position: relative;
      z-index: 1;
      margin-top: 2rem;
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
 
      <a href="categories.php" class="btn-nav">
        <i class="bi bi-tags"></i> Categories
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
 
      <!-- Header -->
      <div class="page-header">
        <div class="eyebrow">// Admin Panel</div>
        <h1>Admin <span>Dashboard</span></h1>
        <p>
          Welcome back,
          <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
          — here's an overview of PromptVault
        </p>
      </div>
 
      <!-- ── STAT CARDS ── -->
      <div class="row g-3 mb-5">
        <div class="col-6 col-lg-3">
          <div class="stat-card c-green">
            <div class="stat-icon c-green">
              <i class="bi bi-braces"></i>
            </div>
            <div class="stat-number"><?= $totalPrompts ?></div>
            <div class="stat-label">Total Prompts</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card c-blue">
            <div class="stat-icon c-blue">
              <i class="bi bi-people"></i>
            </div>
            <div class="stat-number"><?= $totalUsers ?></div>
            <div class="stat-label">Total Users</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card c-yellow">
            <div class="stat-icon c-yellow">
              <i class="bi bi-tags"></i>
            </div>
            <div class="stat-number"><?= $totalCategories ?></div>
            <div class="stat-label">Categories</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-card c-purple">
            <div class="stat-icon c-purple">
              <i class="bi bi-shield-check"></i>
            </div>
            <div class="stat-number"><?= $totalAdmins ?></div>
            <div class="stat-label">Admins</div>
          </div>
        </div>
      </div>
 
      <!-- ── ROW 2: Contributors + Recent ── -->
      <div class="row g-4 mb-5">
 
        <!-- Top Contributors -->
        <div class="col-lg-7">
          <div class="section-title">
            <i class="bi bi-trophy" style="color:var(--warning)"></i>
            Top Contributors
          </div>
          <div class="data-card">
            <div class="data-card-header">
              <i class="bi bi-trophy-fill"></i>
              <h6>Contributor Leaderboard</h6>
              <span class="count-tag"><?= count($contributors) ?> users</span>
            </div>
            <table>
              <thead>
                <tr>
                  <th>Rank</th>
                  <th>Username</th>
                  <th>Role</th>
                  <th>Prompts</th>
                  <th>Joined</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($contributors)): ?>
                  <tr class="empty-row">
                    <td colspan="5">No users found</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($contributors as $i => $row): ?>
                    <tr>
                      <td>
                        <span class="rank <?= $i === 0 ? 'rank-1' : ($i === 1 ? 'rank-2' : ($i === 2 ? 'rank-3' : 'rank-n')) ?>">
                          #<?= $i + 1 ?>
                        </span>
                      </td>
                      <td>
                        <div style="display:flex;align-items:center;gap:.5rem;">
                          <i class="bi bi-person-circle" style="color:var(--muted)"></i>
                          <span style="font-weight:600;">
                            <?= htmlspecialchars($row['username']) ?>
                          </span>
                        </div>
                      </td>
                      <td>
                        <span class="role-badge <?= $row['role'] === 'admin' ? 'role-admin' : 'role-user' ?>">
                          <?= $row['role'] ?>
                        </span>
                      </td>
                      <td>
                        <span class="count-pill"><?= $row['total'] ?> prompts</span>
                      </td>
                      <td>
                        <span class="date-text">
                          <?= date('d M Y', strtotime($row['created_at'])) ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
 
        <!-- Recent Prompts -->
        <div class="col-lg-5">
          <div class="section-title">
            <i class="bi bi-clock-history" style="color:var(--accent2)"></i>
            Recent Activity
          </div>
          <div class="data-card">
            <div class="data-card-header">
              <i class="bi bi-clock-history" style="color:var(--accent2)"></i>
              <h6>Latest Prompts</h6>
              <span class="count-tag">last 5</span>
            </div>
            <table>
              <thead>
                <tr>
                  <th>Title</th>
                  <th>By</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($recent_prompts)): ?>
                  <tr class="empty-row">
                    <td colspan="3">No prompts yet</td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($recent_prompts as $p): ?>
                    <tr>
                      <td>
                        <div style="font-weight:600;font-size:.85rem;margin-bottom:.2rem;">
                          <?= htmlspecialchars(mb_substr($p['title'], 0, 28)) ?>
                          <?= mb_strlen($p['title']) > 28 ? '…' : '' ?>
                        </div>
                        <span class="cat-tag">
                          <i class="bi bi-tag"></i>
                          <?= htmlspecialchars($p['category']) ?>
                        </span>
                      </td>
                      <td style="font-size:.82rem;color:var(--muted);">
                        <?= htmlspecialchars($p['author']) ?>
                      </td>
                      <td>
                        <span class="date-text">
                          <?= date('d M', strtotime($p['created_at'])) ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
 
      </div>
 
      <!-- ── ROW 3: Prompts by Category ── -->
      <div class="section-title">
        <i class="bi bi-bar-chart" style="color:var(--accent)"></i>
        Prompts by Category
      </div>
 
      <div class="data-card">
        <div class="data-card-header">
          <i class="bi bi-bar-chart-fill" style="color:var(--accent)"></i>
          <h6>Category Breakdown</h6>
          <a href="categories.php" class="btn-manage ms-auto">
            <i class="bi bi-gear"></i> Manage
          </a>
        </div>
 
        <?php
          // find max for bar width calculation
          $max = max(array_column($by_category, 'total') ?: [1]);
        ?>
 
        <table>
          <thead>
            <tr>
              <th style="width:140px">Category</th>
              <th>Distribution</th>
              <th style="width:80px">Count</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($by_category)): ?>
              <tr class="empty-row">
                <td colspan="3">No categories found</td>
              </tr>
            <?php else: ?>
              <?php foreach ($by_category as $cat): ?>
                <tr>
                  <td>
                    <div style="display:flex;align-items:center;gap:.5rem;font-weight:600;font-size:.88rem;">
                      <i class="bi bi-tag" style="color:var(--accent);"></i>
                      <?= htmlspecialchars($cat['name']) ?>
                    </div>
                  </td>
                  <td>
                    <div class="cat-bar-wrap">
                      <div class="cat-bar-track">
                        <div
                          class="cat-bar-fill"
                          style="width: <?= $max > 0 ? round(($cat['total'] / $max) * 100) : 0 ?>%">
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="count-pill"><?= $cat['total'] ?></span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
 
    </div>
  </div>
 
  <!-- FOOTER -->
  <footer>
    PromptVault &nbsp;·&nbsp; Admin Panel &nbsp;·&nbsp; DevGenius Solutions &nbsp;·&nbsp; 2026
  </footer>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 
  <script>
    // Animate bars on load
    window.addEventListener('load', () => {
      document.querySelectorAll('.cat-bar-fill').forEach(bar => {
        const w = bar.style.width;
        bar.style.width = '0';
        setTimeout(() => { bar.style.width = w; }, 200);
      });
    });
  </script>
 
</body>
</html>
 