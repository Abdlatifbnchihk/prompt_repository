<?php

session_start();
require_once '../db.php';
$id = $_GET['id'];
$idFromSession = $_SESSION['user_id'];

if(!isset($idFromSession)){
    header('location: ../Auth/log in.php');
    exit;
}

$error = '';
$success = '';

$stmt = $pdo->prepare('SELECT * FROM prompts WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $idFromSession]);
$prompt = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$prompt) {
    header('location: ../Prompts/index.php');
    exit;
}

$categories = $pdo->query('SELECT * FROM categories')
->fetchAll(PDO::FETCH_ASSOC);

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];


    if(empty($title) || empty($content) || $category_id === 0){
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare('UPDATE prompts SET title = ?, content = ?, category_id = ? WHERE id = ? AND user_id = ?');
        $stmt->execute([$title, $content, $category_id, $id, $idFromSession]);
        $success = "Prompt updated successfully!";

        $stmt = $pdo->prepare('SELECT * FROM prompts WHERE id = ?');
        $stmt->execute([$id]);
        $prompt = $stmt->fetch(PDO::FETCH_ASSOC);

        header('location: ./index.php');
        exit;
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PromptVault — Edit Prompt</title>
 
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
      --text:     #e8eaf0;
      --muted:    #5a6380;
      --input-bg: #0d1021;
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
 
    /* blobs */
    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(130px);
      opacity: .09;
      pointer-events: none;
      z-index: 0;
    }
    .blob-1 {
      width: 420px; height: 420px;
      background: var(--warning);
      top: -100px; left: -100px;
    }
    .blob-2 {
      width: 320px; height: 320px;
      background: var(--accent2);
      bottom: -80px; right: -80px;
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
    .nav-user i { color: var(--warning); }
 
    .btn-back {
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
    .btn-back:hover { border-color: var(--accent2); color: var(--accent2); }
 
    /* ── MAIN ── */
    .main-wrap {
      flex: 1;
      position: relative;
      z-index: 1;
      padding: 3rem 0 5rem;
    }
 
    /* ── PAGE TITLE ── */
    .page-title {
      margin-bottom: 2rem;
      animation: fadeUp .5s ease both;
    }
 
    .eyebrow {
      font-family: 'Space Mono', monospace;
      font-size: .72rem;
      color: var(--warning);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: .5rem;
    }
 
    .page-title h1 {
      font-size: 2rem;
      font-weight: 800;
      letter-spacing: -1px;
      line-height: 1.1;
    }
 
    .page-title h1 span {
      background: linear-gradient(90deg, var(--warning), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
 
    .page-title p {
      color: var(--muted);
      font-size: .9rem;
      margin-top: .4rem;
    }
 
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
 
    /* ── BREADCRUMB ── */
    .breadcrumb-custom {
      display: flex;
      align-items: center;
      gap: .5rem;
      font-family: 'Space Mono', monospace;
      font-size: .75rem;
      color: var(--muted);
      margin-bottom: 1.5rem;
      animation: fadeUp .4s ease both;
    }
    .breadcrumb-custom a {
      color: var(--muted);
      text-decoration: none;
      transition: color .2s;
    }
    .breadcrumb-custom a:hover { color: var(--accent); }
    .breadcrumb-custom .sep { color: var(--border); }
    .breadcrumb-custom .current { color: var(--warning); }
 
    /* ── ALERT ── */
    .alert-custom {
      border-radius: 10px;
      padding: .9rem 1.1rem;
      font-size: .88rem;
      display: flex;
      align-items: center;
      gap: .6rem;
      margin-bottom: 1.5rem;
      border: 1px solid;
      animation: fadeUp .4s ease both;
    }
    .alert-danger-custom {
      background: rgba(239,71,111,.08);
      border-color: rgba(239,71,111,.3);
      color: #ff8fab;
    }
    .alert-success-custom {
      background: rgba(0,245,160,.08);
      border-color: rgba(0,245,160,.3);
      color: var(--accent);
    }
    .alert-success-custom a {
      color: var(--accent);
      font-weight: 700;
      margin-left: .5rem;
      text-decoration: underline;
    }
 
    /* ── FORM CARD ── */
    .form-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      animation: fadeUp .5s .1s ease both;
      position: relative;
    }
 
    /* top accent line */
    .form-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--warning), var(--accent2));
    }
 
    .form-card-header {
      background: var(--surface2);
      border-bottom: 1px solid var(--border);
      padding: 1.3rem 1.8rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-top: 3px;
    }
 
    .header-icon {
      width: 42px;
      height: 42px;
      background: rgba(255,209,102,.1);
      border: 1px solid rgba(255,209,102,.25);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.1rem;
      color: var(--warning);
      flex-shrink: 0;
    }
 
    .header-text h5 {
      font-size: 1rem;
      font-weight: 700;
      margin: 0 0 .15rem;
    }
 
    .header-text p {
      font-size: .8rem;
      color: var(--muted);
      margin: 0;
    }
 
    /* prompt meta pill */
    .prompt-meta-pill {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: .5rem;
      background: rgba(255,255,255,.04);
      border: 1px solid var(--border);
      border-radius: 100px;
      padding: .35rem .85rem;
      font-family: 'Space Mono', monospace;
      font-size: .72rem;
      color: var(--muted);
    }
    .prompt-meta-pill i { color: var(--warning); }
 
    .form-card-body { padding: 2rem 1.8rem; }
 
    /* ── FIELDS ── */
    .field-group { margin-bottom: 1.6rem; }
 
    .field-label {
      font-size: .85rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: .5rem;
      display: flex;
      align-items: center;
      gap: .45rem;
    }
    .field-label i { color: var(--warning); }
 
    .field-required {
      margin-left: auto;
      font-size: .75rem;
      color: var(--danger);
      font-weight: 400;
    }
 
    .field-input {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 9px;
      color: var(--text);
      padding: .85rem 1rem;
      font-size: .95rem;
      font-family: 'Syne', sans-serif;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }
    .field-input::placeholder { color: var(--muted); }
    .field-input:focus {
      border-color: var(--warning);
      box-shadow: 0 0 0 3px rgba(255,209,102,.08);
    }
 
    .field-select {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 9px;
      color: var(--text);
      padding: .85rem 1rem;
      font-size: .95rem;
      font-family: 'Syne', sans-serif;
      outline: none;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%235a6380' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 1rem center;
      cursor: pointer;
      transition: border-color .2s, box-shadow .2s;
    }
    .field-select:focus {
      border-color: var(--warning);
      box-shadow: 0 0 0 3px rgba(255,209,102,.08);
    }
    .field-select option { background: var(--surface); }
 
    .field-textarea {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 9px;
      color: var(--text);
      padding: .9rem 1rem;
      font-size: .88rem;
      font-family: 'Space Mono', monospace;
      line-height: 1.75;
      outline: none;
      resize: vertical;
      min-height: 220px;
      transition: border-color .2s, box-shadow .2s;
    }
    .field-textarea:focus {
      border-color: var(--warning);
      box-shadow: 0 0 0 3px rgba(255,209,102,.08);
    }
 
    .field-hint {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: .4rem;
    }
    .hint-text {
      font-size: .77rem;
      color: var(--muted);
      display: flex;
      align-items: center;
      gap: .3rem;
    }
    .char-count {
      font-family: 'Space Mono', monospace;
      font-size: .72rem;
      color: var(--muted);
    }
 
    /* ── DIVIDER ── */
    .form-divider {
      height: 1px;
      background: var(--border);
      margin: 1.8rem 0;
    }
 
    /* ── ACTIONS ROW ── */
    .actions-row {
      display: flex;
      gap: .8rem;
    }
 
    .btn-submit {
      flex: 1;
      padding: .95rem;
      background: var(--warning);
      color: #000;
      font-weight: 800;
      font-size: 1rem;
      border: none;
      border-radius: 9px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      font-family: 'Syne', sans-serif;
      transition: opacity .2s, transform .2s, box-shadow .2s;
      box-shadow: 0 0 28px rgba(255,209,102,.2);
    }
    .btn-submit:hover {
      opacity: .88;
      transform: translateY(-2px);
      box-shadow: 0 0 44px rgba(255,209,102,.35);
    }
 
    .btn-cancel {
      padding: .95rem 1.5rem;
      background: transparent;
      color: var(--muted);
      font-weight: 600;
      font-size: 1rem;
      border: 1px solid var(--border);
      border-radius: 9px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: .5rem;
      font-family: 'Syne', sans-serif;
      text-decoration: none;
      transition: border-color .2s, color .2s;
    }
    .btn-cancel:hover {
      border-color: var(--danger);
      color: var(--danger);
    }
 
    /* ── SIDEBAR ── */
    .info-card {
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem;
      position: sticky;
      top: 90px;
      animation: fadeUp .5s .2s ease both;
    }
 
    .info-card-title {
      font-family: 'Space Mono', monospace;
      font-size: .73rem;
      color: var(--warning);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-bottom: 1.2rem;
      display: flex;
      align-items: center;
      gap: .5rem;
    }
 
    .info-row {
      display: flex;
      align-items: flex-start;
      gap: .75rem;
      padding: .9rem 0;
      border-bottom: 1px solid var(--border);
    }
    .info-row:last-child { border-bottom: none; padding-bottom: 0; }
    .info-row:first-of-type { padding-top: 0; }
 
    .info-icon {
      width: 30px;
      height: 30px;
      background: rgba(255,209,102,.08);
      border: 1px solid rgba(255,209,102,.15);
      border-radius: 7px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--warning);
      font-size: .85rem;
      flex-shrink: 0;
    }
 
    .info-content .info-label {
      font-size: .72rem;
      color: var(--muted);
      font-family: 'Space Mono', monospace;
      text-transform: uppercase;
      letter-spacing: .5px;
    }
 
    .info-content .info-value {
      font-size: .88rem;
      font-weight: 600;
      color: var(--text);
      margin-top: .15rem;
    }
 
    /* danger zone */
    .danger-card {
      background: rgba(239,71,111,.04);
      border: 1px solid rgba(239,71,111,.2);
      border-radius: 14px;
      padding: 1.2rem 1.5rem;
      margin-top: 1.2rem;
      animation: fadeUp .5s .3s ease both;
    }
 
    .danger-title {
      font-family: 'Space Mono', monospace;
      font-size: .73rem;
      color: var(--danger);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: .5rem;
    }
 
    .btn-danger-delete {
      width: 100%;
      padding: .75rem;
      background: transparent;
      color: var(--danger);
      font-weight: 700;
      font-size: .88rem;
      border: 1px solid rgba(239,71,111,.35);
      border-radius: 9px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      font-family: 'Syne', sans-serif;
      text-decoration: none;
      transition: background .2s, border-color .2s;
    }
    .btn-danger-delete:hover {
      background: rgba(239,71,111,.1);
      border-color: var(--danger);
      color: var(--danger);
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
    }
  </style>
</head>
<body>
 
  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>
 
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
      <a href="index.php" class="btn-back">
        <i class="bi bi-arrow-left"></i> Back to Library
      </a>
    </div>
  </nav>
 
  <!-- ═══════════ MAIN ═══════════ -->
  <div class="main-wrap">
    <div class="container">
 
      <!-- Breadcrumb -->
      <div class="breadcrumb-custom">
        <a href="index.php"><i class="bi bi-house"></i> Library</a>
        <span class="sep">/</span>
        <span class="current">
          <i class="bi bi-pencil-square me-1"></i>
          Edit Prompt
        </span>
      </div>
 
      <div class="row g-4">
 
        <!-- ── LEFT: FORM ── -->
        <div class="col-lg-8">
 
          <!-- Page title -->
          <div class="page-title">
            <div class="eyebrow">// Editing Entry</div>
            <h1>Edit <span>Prompt</span></h1>
            <p>Update your prompt — the team will see your changes instantly</p>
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
              <a href="index.php">View library →</a>
            </div>
          <?php endif; ?>
 
          <!-- Form card -->
          <div class="form-card">
 
            <div class="form-card-header">
              <div class="header-icon">
                <i class="bi bi-pencil-square"></i>
              </div>
              <div class="header-text">
                <h5>Editing: <?= htmlspecialchars(mb_substr($prompt['title'], 0, 40)) ?><?= mb_strlen($prompt['title']) > 40 ? '…' : '' ?></h5>
                <p>Fields are pre-filled with the current data — change what you need</p>
              </div>
              <div class="prompt-meta-pill d-none d-md-flex">
                <i class="bi bi-clock"></i>
                <?= date('d M Y', strtotime($prompt['created_at'])) ?>
              </div>
            </div>
 
            <div class="form-card-body">
              <form method="POST" action="">
 
                <!-- Title -->
                <div class="field-group">
                  <label class="field-label">
                    <i class="bi bi-fonts"></i>
                    Title
                    <span class="field-required">* required</span>
                  </label>
                  <input
                    type="text"
                    name="title"
                    class="field-input"
                    value="<?= htmlspecialchars($prompt['title']) ?>"
                    maxlength="150"
                    id="titleInput"
                    required
                  />
                  <div class="field-hint">
                    <span class="hint-text">
                      <i class="bi bi-info-circle"></i>
                      Keep it short and descriptive
                    </span>
                    <span class="char-count" id="titleCount">
                      <?= mb_strlen($prompt['title']) ?> / 150
                    </span>
                  </div>
                </div>
 
                <!-- Category -->
                <div class="field-group">
                  <label class="field-label">
                    <i class="bi bi-tag"></i>
                    Category
                    <span class="field-required">* required</span>
                  </label>
                  <select name="category_id" class="field-select" required>
                    <option value="0">-- Select a category --</option>
                    <?php foreach ($categories as $cat): ?>
                      <option
                        value="<?= $cat['id'] ?>"
                        <?= $cat['id'] == $prompt['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
 
                <!-- Content -->
                <div class="field-group">
                  <label class="field-label">
                    <i class="bi bi-textarea-t"></i>
                    Prompt Content
                    <span class="field-required">* required</span>
                  </label>
                  <textarea
                    name="content"
                    class="field-textarea"
                    id="contentInput"
                    required
                  ><?= htmlspecialchars($prompt['content']) ?></textarea>
                  <div class="field-hint">
                    <span class="hint-text">
                      <i class="bi bi-info-circle"></i>
                      Paste the exact prompt that gave you the best results
                    </span>
                    <span class="char-count" id="contentCount">
                      <?= mb_strlen($prompt['content']) ?> chars
                    </span>
                  </div>
                </div>
 
                <div class="form-divider"></div>
 
                <!-- Actions -->
                <div class="actions-row">
                  <a href="index.php" class="btn-cancel">
                    <i class="bi bi-x-lg"></i> Cancel
                  </a>
                  <button type="submit" class="btn-submit">
                    <i class="bi bi-pencil-square"></i>
                    Save Changes
                  </button>
                </div>
 
              </form>
            </div>
          </div>
        </div>
 
        <!-- ── RIGHT: SIDEBAR ── -->
        <div class="col-lg-4">
 
          <!-- Prompt info -->
          <div class="info-card">
            <div class="info-card-title">
              <i class="bi bi-info-circle-fill"></i> Prompt Info
            </div>
 
            <div class="info-row">
              <div class="info-icon"><i class="bi bi-person"></i></div>
              <div class="info-content">
                <div class="info-label">Author</div>
                <div class="info-value"><?= htmlspecialchars($_SESSION['username']) ?></div>
              </div>
            </div>
 
            <div class="info-row">
              <div class="info-icon"><i class="bi bi-tag"></i></div>
              <div class="info-content">
                <div class="info-label">Current Category</div>
                <div class="info-value">
                  <?php
                    foreach ($categories as $cat) {
                      if ($cat['id'] == $prompt['category_id']) {
                        echo htmlspecialchars($cat['name']);
                      }
                    }
                  ?>
                </div>
              </div>
            </div>
 
            <div class="info-row">
              <div class="info-icon"><i class="bi bi-calendar3"></i></div>
              <div class="info-content">
                <div class="info-label">Created On</div>
                <div class="info-value">
                  <?= date('d M Y · H:i', strtotime($prompt['created_at'])) ?>
                </div>
              </div>
            </div>
 
            <div class="info-row">
              <div class="info-icon"><i class="bi bi-textarea-t"></i></div>
              <div class="info-content">
                <div class="info-label">Content Length</div>
                <div class="info-value" id="sidebarCharCount">
                  <?= mb_strlen($prompt['content']) ?> characters
                </div>
              </div>
            </div>
 
          </div>
 
          <!-- Danger zone -->
          <div class="danger-card">
            <div class="danger-title">
              <i class="bi bi-exclamation-triangle-fill"></i> Danger Zone
            </div>
            <a
              href="delete.php?id=<?= $prompt['id'] ?>"
              class="btn-danger-delete"
              onclick="return confirm('Delete this prompt permanently? This cannot be undone.')"
            >
              <i class="bi bi-trash3"></i>
              Delete this Prompt
            </a>
          </div>
 
        </div>
      </div>
    </div>
  </div>
 
  <!-- FOOTER -->
  <footer>
    PromptVault &nbsp;·&nbsp; DevGenius Solutions &nbsp;·&nbsp; 2026
  </footer>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 
  <script>
    const titleInput    = document.getElementById('titleInput');
    const contentInput  = document.getElementById('contentInput');
    const titleCount    = document.getElementById('titleCount');
    const contentCount  = document.getElementById('contentCount');
    const sidebarCount  = document.getElementById('sidebarCharCount');
 
    // Title counter
    titleInput.addEventListener('input', () => {
      const len = titleInput.value.length;
      titleCount.textContent = `${len} / 150`;
      titleCount.style.color = len > 130 ? 'var(--warning)' : 'var(--muted)';
    });
 
    // Content counter
    contentInput.addEventListener('input', () => {
      const len = contentInput.value.length;
      contentCount.textContent  = `${len} chars`;
      sidebarCount.textContent  = `${len} characters`;
    });
  </script>
 
</body>
</html>