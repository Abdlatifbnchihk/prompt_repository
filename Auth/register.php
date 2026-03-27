<?php

require_once '../db.php';


$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $role = $_POST["role"] ?? '';

    // Validation
    if (empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email";
    }

    if (empty($errors)) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hashedPassword, $role]);

        header("Location: log in.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PromptVault — Register</title>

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
      --input-bg:#0d1021;
      --error:   #ef476f;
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
      opacity: .2;
      pointer-events: none;
    }

    /* blobs */
    .blob {
      position: fixed;
      border-radius: 50%;
      filter: blur(120px);
      opacity: .1;
      pointer-events: none;
    }
    .blob-1 { width: 400px; height: 400px; background: var(--accent);  top: -80px;   left: -80px; }
    .blob-2 { width: 300px; height: 300px; background: var(--accent2); bottom: -60px; right: -60px; }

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
      font-size: 1.1rem;
      color: var(--accent) !important;
    }
    .navbar-brand span { color: var(--text); }

    .back-link {
      font-size: .85rem;
      color: var(--muted);
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: .4rem;
      transition: color .2s;
    }
    .back-link:hover { color: var(--accent); }

    /* center wrap */
    .center-wrap {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem 1rem;
      position: relative;
      z-index: 2;
    }

    /* card */
    .register-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 2.5rem 2.2rem;
      max-width: 460px;
      width: 100%;
      box-shadow: 0 40px 80px rgba(0,0,0,.4);
      animation: fadeUp .5s ease both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* card header */
    .card-header-custom {
      text-align: center;
      margin-bottom: 2rem;
    }

    .brand-icon {
      width: 56px;
      height: 56px;
      background: rgba(0,245,160,.1);
      border: 1px solid rgba(0,245,160,.25);
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: var(--accent);
      margin: 0 auto 1.2rem;
    }

    .card-header-custom h2 {
      font-size: 1.6rem;
      font-weight: 800;
      letter-spacing: -1px;
      margin-bottom: .4rem;
    }

    .card-header-custom p {
      color: var(--muted);
      font-size: .9rem;
    }

    /* form labels */
    .form-label {
      font-size: .85rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: .4rem;
      display: flex;
      align-items: center;
      gap: .4rem;
    }
    .form-label i { color: var(--accent); font-size: .9rem; }

    /* inputs */
    .form-control {
      background: var(--input-bg) !important;
      border: 1px solid var(--border) !important;
      border-radius: 8px !important;
      color: var(--text) !important;
      padding: .75rem 1rem !important;
      font-size: .95rem;
      font-family: 'Syne', sans-serif;
      transition: border-color .2s, box-shadow .2s !important;
    }
    .form-control::placeholder { color: var(--muted) !important; }
    .form-control:focus {
      border-color: var(--accent) !important;
      box-shadow: 0 0 0 3px rgba(0,245,160,.1) !important;
      outline: none !important;
    }

    /* select dropdown */
    .form-select {
      background: var(--input-bg) !important;
      border: 1px solid var(--border) !important;
      border-radius: 8px !important;
      color: var(--text) !important;
      padding: .75rem 1rem !important;
      font-size: .95rem;
      font-family: 'Syne', sans-serif;
      transition: border-color .2s, box-shadow .2s !important;
    }

    .form-select:focus {
      border-color: var(--accent) !important;
      box-shadow: 0 0 0 3px rgba(0,245,160,.1) !important;
      outline: none !important;
    }

    .form-select option {
      background: var(--input-bg);
      color: var(--text);
    }

    /* input group icon */
    .input-group-text {
      background: var(--input-bg) !important;
      border: 1px solid var(--border) !important;
      border-right: none !important;
      color: var(--muted) !important;
      border-radius: 8px 0 0 8px !important;
    }
    .input-group .form-control {
      border-left: none !important;
      border-radius: 0 8px 8px 0 !important;
    }
    .input-group:focus-within .input-group-text {
      border-color: var(--accent) !important;
      color: var(--accent) !important;
    }
    .input-group:focus-within .form-control {
      border-color: var(--accent) !important;
    }

    /* password toggle */
    .input-group .btn-toggle {
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-left: none;
      color: var(--muted);
      border-radius: 0 8px 8px 0 !important;
      padding: 0 .9rem;
      cursor: pointer;
      transition: color .2s;
    }
    .btn-toggle:hover { color: var(--accent); }
    .input-group:focus-within .btn-toggle {
      border-color: var(--accent);
    }

    /* hint text */
    .field-hint {
      font-size: .78rem;
      color: var(--muted);
      margin-top: .35rem;
      display: flex;
      align-items: center;
      gap: .3rem;
    }

    /* divider */
    .section-divider {
      height: 1px;
      background: var(--border);
      margin: 1.5rem 0;
    }

    /* submit button */
    .btn-submit {
      width: 100%;
      padding: .9rem;
      background: var(--accent);
      color: #000;
      font-weight: 700;
      font-size: 1rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      transition: opacity .2s, transform .2s, box-shadow .2s;
      box-shadow: 0 0 25px rgba(0,245,160,.2);
      font-family: 'Syne', sans-serif;
    }
    .btn-submit:hover {
      opacity: .88;
      transform: translateY(-2px);
      box-shadow: 0 0 40px rgba(0,245,160,.35);
    }

    /* login link */
    .login-link {
      text-align: center;
      margin-top: 1.5rem;
      font-size: .88rem;
      color: var(--muted);
    }
    .login-link a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }
    .login-link a:hover { text-decoration: underline; }

    /* footer */
    footer {
      text-align: center;
      padding: 1rem;
      color: var(--muted);
      font-size: .78rem;
      font-family: 'Space Mono', monospace;
      border-top: 1px solid var(--border);
      position: relative;
      z-index: 2;
    }

    /* mb helper */
    .mb-field { margin-bottom: 1.2rem; }
  </style>
</head>
<body>

  <div class="blob blob-1"></div>
  <div class="blob blob-2"></div>

  <!-- NAVBAR -->
  <nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
      <a class="navbar-brand" href="../index.php">
        <i class="bi bi-braces-asterisk me-2"></i>Prompt<span>Vault</span>
      </a>
      <a href="../index.php" class="back-link">
        <i class="bi bi-arrow-left"></i> Back to Home
      </a>
    </div>
  </nav>

  <!-- MAIN -->
  <div class="center-wrap">
    <div class="register-card">

      <!-- Header -->
      <div class="card-header-custom">
        <div class="brand-icon">
          <i class="bi bi-person-plus-fill"></i>
        </div>
        <h2>Create your account</h2>
        <p>Join your team on PromptVault</p>
      </div>

      <!-- FORM (no action, no method — logic comes later) -->
      <form method="POST">

        <!-- Username -->
        <div class="mb-field">
          <label class="form-label">
            <i class="bi bi-person"></i> Username
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-at"></i></span>
            <input
              type="text"
              class="form-control"
              placeholder="e.g. john_dev"
              maxlength="50"
              name="username"
            />
          </div>
          <div class="field-hint">
            <i class="bi bi-info-circle"></i> Max 50 characters, no spaces
          </div>
        </div>

        <!-- Email -->
        <div class="mb-field">
          <label class="form-label">
            <i class="bi bi-envelope"></i> Email Address
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input
              type="email"
              class="form-control"
              placeholder="e.g. john@devgenius.com"
              name="email"
            />
          </div>
        </div>

        <!-- Role Selection -->
        <div class="mb-field">
          <label class="form-label">
            <i class="bi bi-person-badge"></i> Select Your Role
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
            <select class="form-select" name="role" required>
              <option value="" disabled selected>Choose a role...</option>
              <option value="user">User</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <div class="field-hint">
            <i class="bi bi-info-circle"></i> This determines your access level
          </div>
        </div>

        <!-- Password -->
        <div class="mb-field">
          <label class="form-label">
            <i class="bi bi-lock"></i> Password
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input
              type="password"
              class="form-control"
              placeholder="Create a strong password"
              id="password"
              name="password"
            />
            <button type="button" class="btn-toggle" onclick="togglePassword('password', this)">
              <i class="bi bi-eye"></i>
            </button>
          </div>
          <div class="field-hint">
            <i class="bi bi-info-circle"></i> Minimum 8 characters
          </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-field">
          <label class="form-label">
            <i class="bi bi-lock-fill"></i> Confirm Password
          </label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input
              type="password"
              class="form-control"
              placeholder="Repeat your password"
              id="confirm-password"
              name="confirm-password"
            />
            <button type="button" class="btn-toggle" onclick="togglePassword('confirm-password', this)">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <div class="section-divider"></div>

        <!-- Submit -->
        <button type="submit" class="btn-submit">
          <i class="bi bi-rocket-takeoff-fill"></i>
          Create Account
        </button>

      </form>

      <!-- Login link -->
      <div class="login-link">
        Already have an account?
        <a href="log in.php">Log in here</a>
      </div>

    </div>
  </div>

  <!-- FOOTER -->
  <footer>
    PromptVault &nbsp;·&nbsp; DevGenius Solutions &nbsp;·&nbsp; 2026
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Show / hide password toggle
    function togglePassword(fieldId, btn) {
      const input = document.getElementById(fieldId);
      const icon  = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
      }
    }
  </script>

</body>
</html>