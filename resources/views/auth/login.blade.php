<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Loud CRM</title>

  <!-- Font Awesome & Bootstrap -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="assets/img/dloud.png" type="image/x-icon">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", Roboto, Arial, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 15px;
      position: relative;
    }

    .powered-by {
      position: fixed;
      top: 20px;
      right: 20px;
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.95);
      padding: 8px 16px;
      border-radius: 30px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
      font-size: 12px;
      color: #6c757d;
      font-weight: 500;
      text-decoration: none;
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .powered-by:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
      color: #aec736;
    }

    .powered-by img {
      width: 20px;
      height: 20px;
      object-fit: contain;
    }

    .powered-by-text {
      display: flex;
      align-items: center;
      gap: 4px;
    }

    .powered-by-text span {
      color: #aec736;
      font-weight: 600;
    }

    .login-container {
      width: 100%;
      max-width: 460px;
    }

    .login-card {
      background: #fff;
      border: 1px solid #e8ecf1;
      border-radius: 16px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
      padding: 50px 40px;
      position: relative;
      overflow: hidden;
    }

    .login-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #aec736 0%, #8bc34a 100%);
    }

    .logo {
      text-align: center;
      margin-bottom: 24px;
    }

    .logo img {
      width: 100px;
      height: auto;
      max-width: 100%;
      object-fit: contain;
      display: inline-block;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    }

    .title {
      text-align: center;
      font-size: 28px;
      font-weight: 700;
      color: #2c3e50;
      margin-bottom: 8px;
      letter-spacing: -0.5px;
      line-height: 1.2;
    }

    .subtitle {
      text-align: center;
      font-size: 15px;
      color: #6c757d;
      margin-bottom: 32px;
      font-weight: 400;
      line-height: 1.5;
    }

    .form-group {
      margin-bottom: 24px;
    }

    .form-label {
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 10px;
      font-size: 14px;
      letter-spacing: 0.2px;
      display: block;
    }

    .input-group {
      position: relative;
      display: flex;
      align-items: stretch;
      border-radius: 10px;
      overflow: visible;
      transition: all 0.3s ease;
    }

    .input-group:focus-within {
      box-shadow: 0 4px 12px rgba(174, 199, 54, 0.15);
    }

    .input-group-text {
      background: #f8f9fa;
      border: 1px solid #e0e6ed;
      border-right: none;
      border-radius: 10px 0 0 10px;
      color: #6c757d;
      padding: 13px 16px;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      min-width: 50px;
    }

    .form-control {
      flex: 1;
      border: 1px solid #e0e6ed;
      border-left: none;
      border-radius: 0 10px 10px 0;
      font-size: 15px;
      padding: 13px 16px;
      background: #fff;
      transition: all 0.3s ease;
      color: #2c3e50;
      line-height: 1.5;
    }

    .form-control::placeholder {
      color: #adb5bd;
      font-size: 14px;
    }

    .form-control:focus {
      border-color: #aec736;
      box-shadow: none;
      background: #fafbfc;
      outline: none;
    }

    .input-group:focus-within .input-group-text {
      border-color: #aec736;
      background: #f8faf5;
      color: #aec736;
    }

    .password-toggle {
      border: 1px solid #e0e6ed;
      border-left: none;
      border-radius: 0 10px 10px 0;
      background: #f8f9fa;
      color: #6c757d;
      cursor: pointer;
      padding: 13px 16px;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      min-width: 50px;
    }

    .password-toggle:hover {
      color: #aec736;
      background: #f8faf5;
    }

    .password-toggle:focus {
      outline: none;
    }

    .options-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 28px;
      gap: 16px;
      min-height: 24px;
    }

    .form-check {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 0;
      margin: 0;
      line-height: 1;
      flex-direction: row-reverse;
    }

    .form-check-input {
      width: 18px;
      height: 18px;
      margin: 0;
      cursor: pointer;
      border: 2px solid #d1d7dc;
      border-radius: 4px;
      flex-shrink: 0;
    }

    .form-check-input:checked {
      background-color: #aec736;
      border-color: #aec736;
    }

    .form-check-input:focus {
      box-shadow: 0 0 0 0.2rem rgba(174, 199, 54, 0.25);
      outline: none;
    }

    .form-check-label {
      font-size: 14px;
      color: #495057;
      font-weight: 500;
      cursor: pointer;
      margin: 0;
      line-height: 1;
      user-select: none;
      padding-top: 1px;
    }

    .forgot-link {
      font-size: 14px;
      text-decoration: none;
      color: #aec736;
      font-weight: 600;
      transition: all 0.3s ease;
      white-space: nowrap;
      line-height: 1;
      padding-top: 1px;
    }

    .forgot-link:hover {
      color: #8bc34a;
    }

    .submit-btn {
      width: 100%;
      padding: 14px 24px;
      border-radius: 10px;
      border: none;
      background: linear-gradient(135deg, #aec736 0%, #8bc34a 100%);
      color: #fff;
      font-weight: 700;
      font-size: 16px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      letter-spacing: 0.3px;
      box-shadow: 0 4px 12px rgba(174, 199, 54, 0.3);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .submit-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s ease;
    }

    .submit-btn:hover::before {
      left: 100%;
    }

    .submit-btn:hover {
      background: linear-gradient(135deg, #9ab32f 0%, #7ba03d 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(174, 199, 54, 0.4);
    }

    .submit-btn:active {
      transform: translateY(0);
    }

    .submit-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
      transform: none;
    }

    .register-link {
      text-align: center;
      margin-top: 28px;
      font-size: 14px;
      color: #6c757d;
      font-weight: 500;
      line-height: 1.5;
    }

    .register-link a {
      color: #aec736;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.3s ease;
      position: relative;
    }

    .register-link a::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: #aec736;
      transition: width 0.3s ease;
    }

    .register-link a:hover::after {
      width: 100%;
    }

    .register-link a:hover {
      color: #8bc34a;
    }

    .session-status {
      background: linear-gradient(135deg, #e6f4ea 0%, #d4edda 100%);
      color: #2c662d;
      padding: 14px 16px;
      border-left: 4px solid #28a745;
      border-radius: 8px;
      font-size: 14px;
      margin-bottom: 28px;
      font-weight: 500;
      box-shadow: 0 2px 6px rgba(40, 167, 69, 0.1);
      line-height: 1.5;
    }

    .error-message {
      color: #e74c3c;
      font-size: 13px;
      margin-top: 10px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 6px;
      line-height: 1.5;
    }

    /* Responsive tweaks */
    @media (max-width: 576px) {
      .powered-by {
        top: 10px;
        right: 10px;
        padding: 6px 12px;
        font-size: 11px;
      }

      .powered-by img {
        width: 16px;
        height: 16px;
      }

      .login-card {
        padding: 40px 30px;
      }

      .logo img {
        width: 80px;
      }

      .title {
        font-size: 24px;
      }

      .subtitle {
        font-size: 14px;
        margin-bottom: 28px;
      }

      .form-group {
        margin-bottom: 20px;
      }

      .options-row {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 24px;
      }

      .forgot-link {
        align-self: flex-end;
      }

      .submit-btn {
        font-size: 15px;
        padding: 13px 20px;
      }

      .form-label,
      .form-check-label,
      .forgot-link,
      .register-link {
        font-size: 13px;
      }

      .form-control,
      .input-group-text,
      .password-toggle {
        padding: 12px 14px;
        font-size: 14px;
      }
    }

    /* Extra small devices */
    @media (max-width: 400px) {
      body {
        padding: 10px;
      }

      .powered-by {
        padding: 5px 10px;
        font-size: 10px;
      }

      .powered-by img {
        width: 14px;
        height: 14px;
      }

      .login-card {
        padding: 35px 25px;
      }

      .logo {
        margin-bottom: 20px;
      }

      .logo img {
        width: 70px;
      }

      .title {
        font-size: 22px;
      }

      .subtitle {
        font-size: 13px;
        margin-bottom: 24px;
      }

      .form-group {
        margin-bottom: 18px;
      }
    }

    /* Medium to large devices */
    @media (min-width: 768px) {
      .logo img {
        max-width: 120px;
      }
    }
    
  </style>
</head>
<body>
  <!-- Powered By Badge -->
  <a href="https://loudimc.com" target="_blank" class="powered-by">
    <img src="/assets/img/dloud.png" alt="Loud IMC Logo">
    <div class="powered-by-text">
      Powered by <span>loudimc.com</span>
    </div>
  </a>

  <div class="login-container">
    <div class="login-card">
      <!-- Logo -->
      <div class="logo">
        <img src="/assets/img/dloud2.png" alt="Logo">
      </div>
      <h1 class="title">Welcome Back</h1>
      <p class="subtitle">Sign in to continue to your account</p>

      <!-- Session Status -->
      @if (session('status'))
        <div class="session-status">
          {{ session('status') }}
        </div>
      @endif

      <!-- Login Form -->
      <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Email -->
        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus
                   autocomplete="username"
                   class="form-control"
                   placeholder="Enter your email">
          </div>
          @error('email')
            <div class="error-message">
              <i class="fas fa-exclamation-circle"></i>
              <span>{{ $message }}</span>
            </div>
          @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" id="password" name="password"
                   required autocomplete="current-password"
                   class="form-control"
                   placeholder="Enter your password">
            <button type="button" class="password-toggle" onclick="togglePassword()">
              <i class="fas fa-eye" id="toggleIcon"></i>
            </button>
          </div>
          @error('password')
            <div class="error-message">
              <i class="fas fa-exclamation-circle"></i>
              <span>{{ $message }}</span>
            </div>
          @enderror
        </div>

        <!-- Options -->
        <div class="options-row">
          <div class="form-check">
            <label for="remember_me" class="form-check-label">Remember me</label>
            <input type="checkbox" id="remember_me" name="remember" class="form-check-input">
          </div>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
          @endif
        </div>

        <!-- Submit -->
        <button type="submit" class="submit-btn" id="submitBtn">
          <i class="fas fa-sign-in-alt"></i> Sign In
        </button>

        <!-- Register -->
        <!-- <div class="register-link">
          Don't have an account? <a href="{{ route('register') }}">Create Account</a>
        </div> -->
      </form>
    </div>
  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('password');
      const icon = document.getElementById('toggleIcon');
      input.type = input.type === 'password' ? 'text' : 'password';
      icon.classList.toggle('fa-eye');
      icon.classList.toggle('fa-eye-slash');
    }

    // Add loading state
    document.getElementById('loginForm').addEventListener('submit', function() {
      const btn = document.getElementById('submitBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing in...';
    });
  </script>
</body>
</html>