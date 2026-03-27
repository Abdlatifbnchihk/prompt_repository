<?php

session_start();
require_once '../db.php';

$email = $_POST["email"] ?? null;
$password = $_POST["password"] ?? null;

$errorMessageEmpty = '';
$errorPassVerify = '';
$role = '';



if($_SERVER['REQUEST_METHOD'] === "POST") {
    if(empty($email) || empty($password)){
        $errorMessageEmpty = "Pleace filde the requre inputs";
    } 

    // $isEmailExist = 
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user || !password_verify($password, $user['password'])) {
        $errorPassVerify  ="Invalid email or password.";
    } else{
        $_SESSION['user_id'] = $user['id'] ?? null;
        $_SESSION['username'] = $user['username'] ?? null ;
        $_SESSION['role'] = $user['role'] ?? null;
        

        if($user['role'] === 'admin'){
            header('location: ../Admin/dashboard.php');
            
        } else{
            header('location: ../Prompts/index.php');
            echo $_SESSION['user_id'];
        }
        exit;
    }


}



?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>PromptVault — Login</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;800&display=swap" rel="stylesheet"/>

  <style>
    :root {
      --bg:       #0a0d14;
      --surface:  #111520;
      --border:   #1e2535;
      --accent:   #00f5a0;
      --accent2:  #00b4d8;
      --text:     #e8eaf0;
      --muted:    #5a6380;
      --input-bg: #0d1021;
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
    .blob-1 { width: 400px; height: 400px; background: var(--accent2); top: -80px; right: -80px; }
    .blob-2 { width: 300px; height: 300px; background: var(--accent);  bottom: -60px; left: -60px; }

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
    .login-card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 2.5rem 2.2rem;
      max-width: 440px;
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
      background: rgba(0,180,216,.1);
      border: 1px solid rgba(0,180,216,.25);
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: var(--accent2);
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

    /* labels */
    .form-label {
      font-size: .85rem;
      font-weight: 600;
      color: var(--text);
      margin-bottom: .4rem;
      display: flex;
      align-items: center;
      gap: .4rem;
    }
    .form-label i { color: var(--accent2); font-size: .9rem; }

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
      border-color: var(--accent2) !important;
      box-shadow: 0 0 0 3px rgba(0,180,216,.1) !important;
      outline: none !important;
    }

    /* input group */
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
      border-color: var(--accent2) !important;
      color: var(--accent2) !important;
    }
    .input-group:focus-within .form-control {
      border-color: var(--accent2) !important;
    }

    /* password toggle */
    .btn-toggle {
      background: var(--input-bg);
      border: 1px solid var(--border);
      border-left: none;
      color: var(--muted);
      border-radius: 0 8px 8px 0 !important;
      padding: 0 .9rem;
      cursor: pointer;
      transition: color .2s;
    }
    .btn-toggle:hover { color: var(--accent2); }
    .input-group:focus-within .btn-toggle {
      border-color: var(--accent2);
    }

    /* remember me & forgot */
    .form-check-input {
      background-color: var(--input-bg) !important;
      border-color: var(--border) !important;
      cursor: pointer;
    }
    .form-check-input:checked {
      background-color: var(--accent2) !important;
      border-color: var(--accent2) !important;
    }
    .form-check-label {
      font-size: .85rem;
      color: var(--muted);
      cursor: pointer;
    }

    .forgot-link {
      font-size: .85rem;
      color: var(--muted);
      text-decoration: none;
      transition: color .2s;
    }
    .forgot-link:hover { color: var(--accent2); }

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
      background: var(--accent2);
      color: #fff;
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
      box-shadow: 0 0 25px rgba(0,180,216,.2);
      font-family: 'Syne', sans-serif;
    }
    .btn-submit:hover {
      opacity: .88;
      transform: translateY(-2px);
      box-shadow: 0 0 40px rgba(0,180,216,.35);
    }

    /* register link */
    .register-link {
      text-align: center;
      margin-top: 1.5rem;
      font-size: .88rem;
      color: var(--muted);
    }
    .register-link a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }
    .register-link a:hover { text-decoration: underline; }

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
    <div class="login-card">

      <!-- Header -->
      <div class="card-header-custom">
        <div class="brand-icon">
          <i class="bi bi-box-arrow-in-right"></i>
        </div>
        <h2>Welcome back</h2>
        <p>Log in to access your prompt library</p>
      </div>

      <!-- FORM — design only, no action/method yet -->
      <form method="POST">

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
              placeholder="Enter your password"
              id="password"
              name="password"
            />
            <button type="button" class="btn-toggle" onclick="togglePassword()">
              <i class="bi bi-eye" id="eye-icon"></i>
            </button>
          </div>
        </div>

        <!-- Remember me + Forgot password -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" id="remember"/>
            <label class="form-check-label" for="remember">Remember me</label>
          </div>
          <a href="#" class="forgot-link">Forgot password?</a>
        </div>

        <div class="section-divider"></div>

        <!-- Error message -->
         <div>
            <p style="color: red;"><?php echo $errorMessageEmpty ?></p>
            <p style="color: red;"><?php echo $errorPassVerify ?></p>
         </div>

        <!-- Submit -->
        <button type="submit" class="btn-submit">
          <i class="bi bi-box-arrow-in-right"></i>
          Log In
        </button>

      </form>

      <!-- Register link -->
      <div class="register-link">
        Don't have an account?
        <a href="register.php">Create one here</a>
      </div>

    </div>
  </div>

  <div>
    <p><?php echo $role ?></p>
  </div>

  <!-- FOOTER -->
  <footer>
    PromptVault &nbsp;·&nbsp; DevGenius Solutions &nbsp;·&nbsp; 2026
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function togglePassword() {
      const input   = document.getElementById('password');
      const icon    = document.getElementById('eye-icon');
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