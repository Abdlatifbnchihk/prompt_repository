<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PromptVault</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;800&display=swap" rel="stylesheet"/>

  <style>
    :root {
      --bg:      #0a0d14;
      --surface: #111520;
      --border:  #1e2535;
      --accent:  #00f5a0;
      --accent2: #00b4d8;
      --text:    #e8eaf0;
      --muted:   #5a6380;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      background-color: var(--bg);
      color: var(--text);
      font-family: 'Syne', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* grid background */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image:
        linear-gradient(var(--border) 1px, transparent 1px),
        linear-gradient(90deg, var(--border) 1px, transparent 1px);
      background-size: 50px 50px;
      opacity: .25;
      pointer-events: none;
    }

    /* glow blobs */
    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(120px);
      opacity: .12;
      pointer-events: none;
    }
    .blob-1 { width: 450px; height: 450px; background: var(--accent);  top: -100px; left: -100px; }
    .blob-2 { width: 350px; height: 350px; background: var(--accent2); bottom: -80px; right: -80px; }

    /* navbar */
    .navbar {
      background: rgba(10,13,20,.9);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid var(--border);
      padding: 1rem 0;
      position: relative;
      z-index: 10;
    }

    .navbar-brand {
      font-family: 'Space Mono', monospace;
      font-weight: 700;
      font-size: 1.15rem;
      color: var(--accent) !important;
    }
    .navbar-brand span { color: var(--text); }

    /* center layout */
    .center-wrap {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      position: relative;
      z-index: 2;
    }

    /* card */
    .welcome-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 3rem 2.5rem;
      max-width: 460px;
      width: 100%;
      text-align: center;
      box-shadow: 0 40px 80px rgba(0,0,0,.4);
      animation: fadeUp .6s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .brand-icon {
      width: 64px;
      height: 64px;
      background: rgba(0,245,160,.1);
      border: 1px solid rgba(0,245,160,.25);
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      color: var(--accent);
      margin: 0 auto 1.5rem;
    }

    .welcome-card h1 {
      font-size: 1.8rem;
      font-weight: 800;
      letter-spacing: -1px;
      margin-bottom: .6rem;
    }

    .welcome-card h1 span {
      background: linear-gradient(90deg, var(--accent), var(--accent2));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .welcome-card p {
      color: var(--muted);
      font-size: .95rem;
      line-height: 1.7;
      margin-bottom: 2rem;
    }

    /* divider */
    .divider {
      display: flex;
      align-items: center;
      gap: .8rem;
      margin: 1.2rem 0;
      color: var(--muted);
      font-size: .8rem;
      font-family: 'Space Mono', monospace;
    }
    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    /* buttons */
    .btn-register {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      width: 100%;
      padding: .85rem;
      background: var(--accent);
      color: #000;
      font-weight: 700;
      font-size: 1rem;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      transition: opacity .2s, transform .2s, box-shadow .2s;
      box-shadow: 0 0 30px rgba(0,245,160,.2);
    }
    .btn-register:hover {
      opacity: .88;
      transform: translateY(-2px);
      box-shadow: 0 0 45px rgba(0,245,160,.35);
      color: #000;
    }

    .btn-login {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      width: 100%;
      padding: .85rem;
      background: transparent;
      color: var(--text);
      font-weight: 600;
      font-size: 1rem;
      border: 1px solid var(--border);
      border-radius: 8px;
      text-decoration: none;
      transition: border-color .2s, color .2s, transform .2s;
    }
    .btn-login:hover {
      border-color: var(--accent2);
      color: var(--accent2);
      transform: translateY(-2px);
    }

    /* small features row */
    .features-row {
      display: flex;
      justify-content: center;
      gap: 1.5rem;
      flex-wrap: wrap;
      margin-top: 2rem;
      padding-top: 2rem;
      border-top: 1px solid var(--border);
    }

    .feat-item {
      display: flex;
      align-items: center;
      gap: .4rem;
      font-size: .8rem;
      color: var(--muted);
    }
    .feat-item i { color: var(--accent); font-size: .9rem; }
    .tooltip {
        color: var(--accent);
    }
    /* footer */
    footer {
      text-align: center;
      padding: 1.2rem;
      color: var(--muted);
      font-size: .8rem;
      font-family: 'Space Mono', monospace;
      border-top: 1px solid var(--border);
      position: relative;
      z-index: 2;
    }
  </style>
</head>
<body>

  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand" href="index.php">
        <i class="bi bi-braces-asterisk me-2"></i>Prompt<span>Vault</span>
      </a>
      <span class="tooltip" style="font-family:'Space Mono',monospace; font-size:.75rem;">
        DevGenius Solutions · Internal Tool
      </span>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <div class="center-wrap">
    <div class="welcome-card">

      <!-- Icon -->
      <div class="brand-icon">
        <i class="bi bi-braces-asterisk"></i>
      </div>

      <!-- Title & description -->
      <h1>Welcome to <span>PromptVault</span></h1>
      <p>
        The internal knowledge base where your team saves,
        organizes, and reuses high-performance AI prompts.
        <br/><br/>
        Please create an account or log in to continue.
      </p>

      <!-- Register -->
      <a href="auth/register.php" class="btn-register">
        <i class="bi bi-person-plus-fill"></i>
        Create an Account
      </a>

      <div class="divider">already have an account?</div>

      <!-- Login -->
      <a href="auth/log in.php" class="btn-login">
        <i class="bi bi-box-arrow-in-right"></i>
        Log In
      </a>

      <!-- Feature hints -->
      <div class="features-row">
        <div class="feat-item">
          <i class="bi bi-shield-check"></i> Secure
        </div>
        <div class="feat-item">
          <i class="bi bi-tags"></i> Categorized
        </div>
        <div class="feat-item">
          <i class="bi bi-people"></i> Team Access
        </div>
        <div class="feat-item">
          <i class="bi bi-search"></i> Searchable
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

</body>
</html>