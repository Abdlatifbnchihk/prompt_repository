<?php

session_start();
require_once '../db.php';
$user = $_SESSION['user_id'] ?? null;
if(!$user){
    header('location: ../auth/log in.php');
    exit;
}

$categories = $pdo->query('SELECT * FROM categories');

$filter = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;
if($filter > 0) {
    $stmt = $pdo->prepare('SELECT prompts.*,
    users.username AS author,
    categories.name AS category
    FROM prompts
    INNER JOIN users ON prompts.user_id = users.id
    INNER JOIN categories ON prompts.category_id = categories.id
    WHERE prompts.category_id = ?
    ORDER BY prompts.created_at DESC
    ');
    $stmt->execute([$filter]); 

} else {
    $stmt = $pdo->query('SELECT prompts.*,
        users.username AS author,
        categories.name AS category
        FROM prompts
        INNER JOIN users ON prompts.user_id = users.id
        INNER JOIN categories ON prompts.category_id = categories.id
        ORDER BY prompts.created_at DESC
    ');
}

$prompts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PromptVault — Browse Prompts</title>
 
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
      --text:     #e8eaf0;
      --muted:    #5a6380;
      --danger:   #ef476f;
      --warning:  #ffd166;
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
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(var(--border) 1px, transparent 1px),
        linear-gradient(90deg, var(--border) 1px, transparent 1px);
      background-size: 50px 50px;
      opacity: .18;
      pointer-events: none;
      z-index: 0;
    }
 
    /* ── NAVBAR ── */
    .navbar {
      background: rgba(10,13,20,.92);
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
 
    .nav-user {
      font-family: 'Space Mono', monospace;
      font-size: .78rem;
      color: var(--muted);
      display: flex;
      align-items: center;
      gap: .4rem;
    }
    .nav-user i { color: var(--accent); }
 
    .btn-new {
      background: var(--accent);
      color: #000;
      font-weight: 700;
      font-size: .85rem;
      padding: .45rem 1.1rem;
      border-radius: 7px;
      border: none;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      transition: opacity .2s, transform .2s;
    }
    .btn-new:hover { opacity: .85; transform: translateY(-1px); color: #000; }
 
    .btn-logout {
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
      transition: border-color .2s, color .2s;
    }
    .btn-logout:hover { border-color: var(--danger); color: var(--danger); }
 
    /* ── PAGE HEADER ── */
    .page-header {
      padding: 2.5rem 0 1.5rem;
      position: relative;
      z-index: 1;
    }
 
    .page-header h1 {
      font-size: 2rem;
      font-weight: 800;
      letter-spacing: -1px;
    }
 
    .page-header h1 span {
      background: linear-gradient(90deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
 
    .page-header p {
      color: var(--muted);
      font-size: .9rem;
      margin-top: .3rem;
    }
 
    /* ── FILTER BAR ── */
    .filter-bar {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 1rem 1.2rem;
      margin-bottom: 2rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      flex-wrap: wrap;
      position: relative;
      z-index: 1;
    }
 
    .filter-label {
      font-family: 'Space Mono', monospace;
      font-size: .75rem;
      color: var(--muted);
      white-space: nowrap;
    }
 
    .filter-pills {
      display: flex;
      gap: .5rem;
      flex-wrap: wrap;
      flex: 1;
    }
 
    .pill {
      display: inline-block;
      padding: .35rem .9rem;
      border-radius: 100px;
      font-size: .8rem;
      font-weight: 600;
      border: 1px solid var(--border);
      color: var(--muted);
      text-decoration: none;
      transition: all .2s;
      cursor: pointer;
    }
    .pill:hover { border-color: var(--accent); color: var(--accent); }
    .pill.active {
      background: rgba(0,245,160,.12);
      border-color: var(--accent);
      color: var(--accent);
    }
 
    .results-count {
      font-family: 'Space Mono', monospace;
      font-size: .75rem;
      color: var(--muted);
      white-space: nowrap;
      margin-left: auto;
    }
    .results-count span { color: var(--accent); }
 
    /* ── PROMPT CARDS ── */
    .prompt-card {
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 1.5rem;
      height: 100%;
      display: flex;
      flex-direction: column;
      transition: border-color .25s, transform .25s, box-shadow .25s;
      position: relative;
      overflow: hidden;
      animation: fadeUp .4s ease both;
    }
 
    .prompt-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--accent), var(--accent2));
      opacity: 0;
      transition: opacity .25s;
    }
 
    .prompt-card:hover {
      border-color: rgba(0,245,160,.3);
      transform: translateY(-3px);
      box-shadow: 0 16px 40px rgba(0,0,0,.3);
    }
    .prompt-card:hover::before { opacity: 1; }
 
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }
 
    /* stagger animation */
    .prompt-card:nth-child(1) { animation-delay: .05s; }
    .prompt-card:nth-child(2) { animation-delay: .1s; }
    .prompt-card:nth-child(3) { animation-delay: .15s; }
    .prompt-card:nth-child(4) { animation-delay: .2s; }
    .prompt-card:nth-child(5) { animation-delay: .25s; }
    .prompt-card:nth-child(6) { animation-delay: .3s; }
 
    .card-category {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      background: rgba(0,245,160,.08);
      border: 1px solid rgba(0,245,160,.2);
      color: var(--accent);
      font-size: .73rem;
      font-weight: 700;
      font-family: 'Space Mono', monospace;
      padding: .25rem .7rem;
      border-radius: 100px;
      margin-bottom: .9rem;
      width: fit-content;
      text-transform: uppercase;
      letter-spacing: .5px;
    }
 
    .card-title {
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: .6rem;
      line-height: 1.35;
      flex-shrink: 0;
    }
 
    .card-content {
      color: var(--muted);
      font-size: .85rem;
      line-height: 1.65;
      flex: 1;
      margin-bottom: 1rem;
    }
 
    .card-meta {
      display: flex;
      align-items: center;
      gap: .8rem;
      font-size: .75rem;
      color: var(--muted);
      font-family: 'Space Mono', monospace;
      padding-top: .9rem;
      border-top: 1px solid var(--border);
      flex-wrap: wrap;
    }
 
    .meta-item {
      display: flex;
      align-items: center;
      gap: .3rem;
    }
    .meta-item i { font-size: .8rem; }
 
    /* card actions */
    .card-actions {
      display: flex;
      gap: .5rem;
      margin-top: .9rem;
    }
 
    .btn-edit {
      flex: 1;
      padding: .45rem;
      background: transparent;
      border: 1px solid var(--border);
      border-radius: 7px;
      color: var(--warning);
      font-size: .82rem;
      font-weight: 600;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .35rem;
      transition: background .2s, border-color .2s;
    }
    .btn-edit:hover {
      background: rgba(255,209,102,.08);
      border-color: var(--warning);
      color: var(--warning);
    }
 
    .btn-delete {
      flex: 1;
      padding: .45rem;
      background: transparent;
      border: 1px solid var(--border);
      border-radius: 7px;
      color: var(--danger);
      font-size: .82rem;
      font-weight: 600;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .35rem;
      transition: background .2s, border-color .2s;
    }
    .btn-delete:hover {
      background: rgba(239,71,111,.08);
      border-color: var(--danger);
      color: var(--danger);
    }
 
    /* ── EMPTY STATE ── */
    .empty-state {
      text-align: center;
      padding: 5rem 2rem;
      position: relative;
      z-index: 1;
    }
 
    .empty-icon {
      width: 72px;
      height: 72px;
      background: rgba(0,245,160,.07);
      border: 1px solid rgba(0,245,160,.15);
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      color: var(--accent);
      margin: 0 auto 1.5rem;
    }
 
    .empty-state h4 {
      font-weight: 700;
      font-size: 1.2rem;
      margin-bottom: .5rem;
    }
 
    .empty-state p {
      color: var(--muted);
      font-size: .9rem;
      margin-bottom: 1.5rem;
    }
 
    /* ── COPY BUTTON ── */
    .btn-copy {
      position: absolute;
      top: 1rem;
      right: 1rem;
      background: rgba(255,255,255,.05);
      border: 1px solid var(--border);
      color: var(--muted);
      border-radius: 6px;
      padding: .25rem .55rem;
      font-size: .75rem;
      cursor: pointer;
      transition: all .2s;
      display: flex;
      align-items: center;
      gap: .3rem;
    }
    .btn-copy:hover { background: rgba(0,245,160,.08); color: var(--accent); border-color: var(--accent); }
 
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
      margin-top: 4rem;
    }
  </style>
</head>
<body>
 
  <!-- ═══════════ NAVBAR ═══════════ -->
  <nav class="navbar">
    <div class="container d-flex align-items-center gap-3">
 
      <a class="navbar-brand me-auto" href="index.php">
        <i class="bi bi-braces-asterisk me-2"></i>Prompt<span>Vault</span>
      </a>
 
      <div class="nav-user d-none d-md-flex">
        <i class="bi bi-person-circle"></i>
        <?= htmlspecialchars($_SESSION['username']) ?>
      </div>
 
      <a href="create.php" class="btn-new">
        <i class="bi bi-plus-lg"></i> New Prompt
      </a>
 
      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="../admin/dashboard.php" class="btn-logout">
          <i class="bi bi-speedometer2"></i> Admin
        </a>
      <?php endif; ?>
 
      <a href="../auth/log out.php">
        <button type="button" class="btn btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</button> 
      </a>
 
    </div>
  </nav>
 
  <div class="container" style="position:relative; z-index:1;">
 
    <!-- ═══════════ PAGE HEADER ═══════════ -->
    <div class="page-header">
      <h1>Prompt <span>Library</span></h1>
      <p>Browse, filter, and reuse your team's best AI prompts</p>
    </div>
 
    <!-- ═══════════ FILTER BAR ═══════════ -->
    <div class="filter-bar">
      <span class="filter-label">
        <i class="bi bi-funnel me-1"></i> Filter:
      </span>
      <div class="filter-pills">
        <a href="index.php"
           class="pill <?= $filter === 0 ? 'active' : '' ?>">
          All
        </a>
        <?php foreach ($categories as $cat): ?>
          <a href="index.php?category_id=<?= $cat['id'] ?>"
            class="pill <?= $filter === (int)$cat['id'] ? 'active' : '' ?>">
            <?= htmlspecialchars($cat['name']) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="results-count">
        <span><?= count($prompts) ?></span> result<?= count($prompts) !== 1 ? 's' : '' ?>
      </div>
    </div>
 
    <!-- ═══════════ PROMPTS GRID ═══════════ -->
    <?php if (empty($prompts)): ?>
 
      <div class="empty-state">
        <div class="empty-icon">
          <i class="bi bi-inbox"></i>
        </div>
        <h4>No prompts found</h4>
        <p>
          <?= $filter > 0
            ? 'No prompts in this category yet.'
            : 'No prompts saved yet. Be the first to add one!' ?>
        </p>
        <a href="create.php" class="btn-new" style="display:inline-flex;">
          <i class="bi bi-plus-lg"></i> Add First Prompt
        </a>
      </div>
 
    <?php else: ?>
 
      <div class="row g-3 pb-4">
        <?php foreach ($prompts as $prompt): ?>
          <div class="col-sm-6 col-lg-4">
            <div class="prompt-card">
 
              <!-- Copy button -->
              <button class="btn-copy" onclick="copyPrompt(this, `<?= addslashes(htmlspecialchars($prompt['content'])) ?>`)">
                <i class="bi bi-clipboard"></i> Copy
              </button>
 
              <!-- Category badge -->
              <div class="card-category">
                <i class="bi bi-tag"></i>
                <?= htmlspecialchars($prompt['category']) ?>
              </div>
 
              <!-- Title -->
              <div class="card-title">
                <?= htmlspecialchars($prompt['title']) ?>
              </div>
 
              <!-- Content preview -->
              <div class="card-content">
                <?= htmlspecialchars(mb_substr($prompt['content'], 0, 120)) ?>
                <?= mb_strlen($prompt['content']) > 120 ? '…' : '' ?>
              </div>
 
              <!-- Meta -->
              <div class="card-meta">
                <div class="meta-item">
                  <i class="bi bi-person"></i>
                  <?= htmlspecialchars($prompt['author']) ?>
                </div>
                <div class="meta-item">
                  <i class="bi bi-calendar3"></i>
                  <?= date('d M Y', strtotime($prompt['created_at'])) ?>
                </div>
              </div>
 
              <!-- Edit / Delete — only for owner -->
              <?php if ($_SESSION['user_id'] == $prompt['user_id'] || $_SESSION['role'] === 'admin'): ?>
                <div class="card-actions">
                  <a href="edit.php?id=<?= $prompt['id'] ?>" class="btn-edit">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <a href="delete.php?id=<?= $prompt['id'] ?>"
                     class="btn-delete"
                     onclick="return confirm('Delete this prompt? This cannot be undone.')">
                    <i class="bi bi-trash"></i> Delete
                  </a>
                </div>
              <?php endif; ?>
 
            </div>
          </div>
        <?php endforeach; ?>
      </div>
 
    <?php endif; ?>
 
  </div>
 
  <!-- FOOTER -->
  <footer>
    PromptVault &nbsp;·&nbsp; DevGenius Solutions &nbsp;·&nbsp; 2026
  </footer>
 
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 
  <script>
    // Copy prompt content to clipboard
    function copyPrompt(btn, text) {
      navigator.clipboard.writeText(text).then(() => {
        const icon = btn.querySelector('i');
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Copied!';
        btn.style.color = 'var(--accent)';
        btn.style.borderColor = 'var(--accent)';
        setTimeout(() => {
          btn.innerHTML = '<i class="bi bi-clipboard"></i> Copy';
          btn.style.color = '';
          btn.style.borderColor = '';
        }, 2000);
      });
    }
  </script>
 
</body>
</html>
 