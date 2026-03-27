<?php

session_start();
require_once '../db.php';
// $userId = $_SESSION['user_id']['id'] ?? null;

$error   = '';
$success = '';
$categories = []; // will be fetched from DB


if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/log in.php');
    exit;
}


if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'] ?? null;
    $categoryId = $_POST['category_id'] ?? null;
    $content = $_POST['content'] ?? null;

    

    if(empty($title) || empty($categoryId) || empty($content)){
        $error = 'All inputs requered';
} else {
    $stmt = $pdo->prepare('INSERT INTO prompts (title, content, user_id, category_id) VALUES (?, ?, ?, ?)');
    $stmt->execute([$title, $content, $_SESSION['user_id'], $categoryId]);
    header('location: ../Prompts/index.php');
    exit;
}


}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PromptVault — New Prompt</title>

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

    /* ── grid background ── */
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

    /* ── blob ── */
    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(130px);
      opacity: .08;
      pointer-events: none;
      z-index: 0;
    }
    .blob-1 { width: 400px; height: 400px; background: var(--accent);  top: -80px;   right: -80px; }
    .blob-2 { width: 300px; height: 300px; background: var(--accent2); bottom: -60px; left: -60px; }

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

    /* ── MAIN LAYOUT ── */
    .main-wrap {
      flex: 1;
      position: relative;
      z-index: 1;
      padding: 3rem 0 5rem;
    }

    /* ── PAGE TITLE ── */
    .page-title {
      margin-bottom: 2.5rem;
      animation: fadeUp .5s ease both;
    }

    .page-title .eyebrow {
      font-family: 'Space Mono', monospace;
      font-size: .72rem;
      color: var(--accent);
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: .5rem;
    }

    .page-title h1 {
      font-size: 2rem;
      font-weight: 800;
      letter-spacing: -1px;
    }

    .page-title h1 span {
      background: linear-gradient(90deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .page-title p {
      color: var(--muted);
      font-size: .9rem;
      margin-top: .4rem;
    }

    /* ── FORM CARD ── */
    .form-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      animation: fadeUp .5s .1s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .form-card-header {
      background: var(--surface2);
      border-bottom: 1px solid var(--border);
      padding: 1.2rem 1.8rem;
      display: flex;
      align-items: center;
      gap: .8rem;
    }

    .form-card-header .header-icon {
      width: 36px;
      height: 36px;
      background: rgba(0,245,160,.1);
      border: 1px solid rgba(0,245,160,.2);
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent);
      font-size: 1rem;
      flex-shrink: 0;
    }

    .form-card-header h5 {
      font-size: 1rem;
      font-weight: 700;
      margin: 0;
    }

    .form-card-header p {
      font-size: .8rem;
      color: var(--muted);
      margin: 0;
    }

    .form-card-body {
      padding: 2rem 1.8rem;
    }

    /* ── FORM FIELDS ── */
    .field-group {
      margin-bottom: 1.6rem;
    }

    .field-label {
      font-size: .85rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: .5rem;
      display: flex;
      align-items: center;
      gap: .45rem;
    }
    .field-label i { color: var(--accent); font-size: .9rem; }

    .field-required {
      color: var(--danger);
      font-size: .8rem;
      margin-left: auto;
      font-weight: 400;
    }

    /* text input */
    .field-input {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 9px;
      color: var(--text);
      padding: .8rem 1rem;
      font-size: .95rem;
      font-family: 'Syne', sans-serif;
      transition: border-color .2s, box-shadow .2s;
      outline: none;
    }
    .field-input::placeholder { color: var(--muted); }
    .field-input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(0,245,160,.08);
    }

    /* select */
    .field-select {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 9px;
      color: var(--text);
      padding: .8rem 1rem;
      font-size: .95rem;
      font-family: 'Syne', sans-serif;
      transition: border-color .2s, box-shadow .2s;
      outline: none;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%235a6380' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 1rem center;
      cursor: pointer;
    }
    .field-select:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(0,245,160,.08);
    }
    .field-select option { background: var(--surface); }

    /* textarea */
    .field-textarea {
      width: 100%;
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-radius: 9px;
      color: var(--text);
      padding: .9rem 1rem;
      font-size: .9rem;
      font-family: 'Space Mono', monospace;
      line-height: 1.7;
      transition: border-color .2s, box-shadow .2s;
      outline: none;
      resize: vertical;
      min-height: 200px;
    }
    .field-textarea::placeholder { color: var(--muted); font-family: 'Syne', sans-serif; }
    .field-textarea:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(0,245,160,.08);
    }

    /* character counter */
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

    /* ── SUBMIT BUTTON ── */
    .btn-submit {
      width: 100%;
      padding: .95rem;
      background: var(--accent);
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
      letter-spacing: .3px;
      transition: opacity .2s, transform .2s, box-shadow .2s;
      box-shadow: 0 0 28px rgba(0,245,160,.2);
    }
    .btn-submit:hover {
      opacity: .88;
      transform: translateY(-2px);
      box-shadow: 0 0 44px rgba(0,245,160,.35);
    }

    /* ── TIPS SIDEBAR ── */
    .tips-card {
      background: var(--surface2);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem;
      position: sticky;
      top: 90px;
      animation: fadeUp .5s .2s ease both;
    }

    .tips-card .tips-title {
      font-family: 'Space Mono', monospace;
      font-size: .75rem;
      color: var(--accent);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-bottom: 1.2rem;
      display: flex;
      align-items: center;
      gap: .5rem;
    }

    .tip-item {
      display: flex;
      gap: .75rem;
      margin-bottom: 1.1rem;
      padding-bottom: 1.1rem;
      border-bottom: 1px solid var(--border);
    }
    .tip-item:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }

    .tip-num {
      width: 24px;
      height: 24px;
      background: rgba(0,245,160,.1);
      border: 1px solid rgba(0,245,160,.2);
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Space Mono', monospace;
      font-size: .7rem;
      color: var(--accent);
      flex-shrink: 0;
      margin-top: .1rem;
    }

    .tip-text {
      font-size: .83rem;
      color: var(--muted);
      line-height: 1.6;
    }

    .tip-text strong { color: var(--text); font-weight: 600; }

    /* ── CATEGORY PREVIEW ── */
    .cat-preview {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem;
      margin-top: 1.2rem;
      animation: fadeUp .5s .3s ease both;
    }

    .cat-preview .tips-title { margin-bottom: 1rem; }

    .cat-pill {
      display: inline-flex;
      align-items: center;
      gap: .35rem;
      background: rgba(0,245,160,.06);
      border: 1px solid rgba(0,245,160,.15);
      color: var(--accent);
      font-size: .75rem;
      font-weight: 600;
      padding: .3rem .75rem;
      border-radius: 100px;
      margin: .25rem;
      font-family: 'Space Mono', monospace;
    }

    /* ── ALERT ── */
    .alert-custom {
      border-radius: 9px;
      padding: .85rem 1.1rem;
      font-size: .88rem;
      display: flex;
      align-items: center;
      gap: .6rem;
      margin-bottom: 1.5rem;
      border: 1px solid;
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
        <!-- <?= htmlspecialchars($_SESSION['username']) ?> -->
        john_dev
      </div>
      <a href="index.php" class="btn-back">
        <i class="bi bi-arrow-left"></i> Back to Library
      </a>
    </div>
  </nav>

  <!-- ═══════════ MAIN ═══════════ -->
  <div class="main-wrap">
    <div class="container">
      <div class="row g-4">

        <!-- LEFT — FORM -->
        <div class="col-lg-8">

          <!-- Page title -->
          <div class="page-title">
            <div class="eyebrow">// New Entry</div>
            <h1>Save a <span>Prompt</span></h1>
            <p>Add a tested and approved prompt to the team library</p>
          </div>

          <!-- Alert messages (shown by PHP later) -->
          <!-- ERROR example -->
          <!--
          <div class="alert-custom alert-danger-custom">
            <i class="bi bi-exclamation-circle-fill"></i>
            Please fill in all fields.
          </div>
          -->

          <!-- SUCCESS example -->
          
          <!-- <div class="alert-custom alert-success-custom">
            <i class="bi bi-check-circle-fill"></i>
            Prompt saved successfully!
            <a href="index.php" style="color:var(--accent); margin-left:.5rem;">View all →</a>
          </div>
          -->

          <!-- Form card -->
          <div class="form-card">

            <!-- Card header -->
            <div class="form-card-header">
              <div class="header-icon">
                <i class="bi bi-plus-lg"></i>
              </div>
              <div>
                <h5>New Prompt</h5>
                <p>Fill in all fields — every prompt must have a title, category and content</p>
              </div>
            </div>

            <!-- Card body -->
            <div class="form-card-body">
              <form method="POST" action="" id="createForm">

                <!-- Title -->
                <div class="field-group">
                  <label class="field-label">
                    <i class="bi bi-fonts"></i>
                    Prompt Title
                    <span class="field-required">* required</span>
                  </label>
                  <input
                    type="text"
                    name="title"
                    class="field-input"
                    placeholder="e.g. Python DB Connection Generator"
                    maxlength="150"
                    id="titleInput"
                  />
                  <div class="field-hint">
                    <span class="hint-text">
                      <i class="bi bi-info-circle"></i>
                      A short, descriptive title for easy searching
                    </span>
                    <span class="char-count" id="titleCount">0 / 150</span>
                  </div>
                </div>

                <!-- Category -->
                <div class="field-group">
                  <label class="field-label">
                    <i class="bi bi-tag"></i>
                    Category
                    <span class="field-required">* required</span>
                  </label>
                  <select name="category_id" class="field-select" id="categorySelect">
                    <option value="0">-- Select a category --</option>
                    <!-- PHP will loop categories here -->
                    <option value="1">Code</option>
                    <option value="2">SQL</option>
                    <option value="3">Marketing</option>
                    <option value="4">DevOps</option>
                    <option value="5">Documentation</option>
                  </select>
                  <div class="field-hint">
                    <span class="hint-text">
                      <i class="bi bi-info-circle"></i>
                      Choose the topic that best matches your prompt
                    </span>
                  </div>
                </div>

                <!-- Prompt Content -->
                <div class="field-group">
                  <label class="field-label">
                    <i class="bi bi-textarea-t"></i>
                    Prompt Content
                    <span class="field-required">* required</span>
                  </label>
                  <textarea
                    name="content"
                    class="field-textarea"
                    placeholder="Write your full prompt here...&#10;&#10;e.g. Act as a senior Python developer. Write a clean, well-commented function that..."
                    id="contentInput"
                  ></textarea>
                  <div>
                    <p style='color: red'><?php echo $error ?></p>
                  </div>
                  <div class="field-hint">
                    <span class="hint-text">
                      <i class="bi bi-info-circle"></i>
                      Paste the exact prompt that gave you the best results
                    </span>
                    <span class="char-count" id="contentCount">0 chars</span>
                  </div>
                </div>

                <div class="form-divider"></div>

                <!-- Submit -->
                <button type="submit" class="btn-submit">
                  <i class="bi bi-save-fill"></i>
                  Save Prompt to Library
                </button>

              </form>
            </div>
          </div>
        </div>

        <!-- RIGHT — SIDEBAR -->
        <div class="col-lg-4">

          <!-- Tips -->
          <div class="tips-card">
            <div class="tips-title">
              <i class="bi bi-lightbulb-fill"></i> Tips for great prompts
            </div>

            <div class="tip-item">
              <div class="tip-num">1</div>
              <div class="tip-text">
                <strong>Be specific</strong> — start with a role like
                <em>"Act as a senior developer..."</em>
              </div>
            </div>

            <div class="tip-item">
              <div class="tip-num">2</div>
              <div class="tip-text">
                <strong>Only save tested prompts</strong> — prompts that
                gave you a perfect result at least once
              </div>
            </div>

            <div class="tip-item">
              <div class="tip-num">3</div>
              <div class="tip-text">
                <strong>Clear title</strong> — your teammates should
                understand what the prompt does just by reading the title
              </div>
            </div>

            <div class="tip-item">
              <div class="tip-num">4</div>
              <div class="tip-text">
                <strong>Right category</strong> — correct categorization
                helps everyone find prompts faster
              </div>
            </div>
          </div>

          <!-- Category preview -->
          <div class="cat-preview">
            <div class="tips-title">
              <i class="bi bi-grid-3x3-gap-fill"></i> Available categories
            </div>
            <div>
              <span class="cat-pill"><i class="bi bi-code-slash"></i> Code</span>
              <span class="cat-pill"><i class="bi bi-database"></i> SQL</span>
              <span class="cat-pill"><i class="bi bi-megaphone"></i> Marketing</span>
              <span class="cat-pill"><i class="bi bi-cloud-upload"></i> DevOps</span>
              <span class="cat-pill"><i class="bi bi-file-text"></i> Documentation</span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    PromptVault &nbsp;·&nbsp; DevGenius Solutions &nbsp;·&nbsp; 2026
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- <script>
    // Character counters
    const titleInput   = document.getElementById('titleInput');
    const contentInput = document.getElementById('contentInput');
    const titleCount   = document.getElementById('titleCount');
    const contentCount = document.getElementById('contentCount');

    titleInput.addEventListener('input', () => {
      const len = titleInput.value.length;
      titleCount.textContent = `${len} / 150`;
      titleCount.style.color = len > 130 ? 'var(--warning)' : 'var(--muted)';
    });

    contentInput.addEventListener('input', () => {
      const len = contentInput.value.length;
      contentCount.textContent = `${len} chars`;
    });
  </script> -->

</body>
</html>