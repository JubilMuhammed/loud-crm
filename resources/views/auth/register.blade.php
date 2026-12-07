<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account</title>

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f7f9fc; /* same as login */
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 15px;
    }

    .register-card {
      background: #fff;
      padding: 40px 35px;
      border-radius: 12px;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 420px;
      text-align: center;
    }

    /* Logo */
    .logo {
      margin-bottom: 15px;
      text-align: center;
    }

    .logo img {
      width: 150px;
      height: auto;
      object-fit: contain;
    }

    h2 {
      font-size: 1.8rem;
      font-weight: 600;
      margin-bottom: 6px;
      color: #333;
    }

    p.subtitle {
      color: #777;
      font-size: 0.9rem;
      margin-bottom: 25px;
    }

    /* Form fields */
    .form-group {
      text-align: left;
      margin-bottom: 18px;
    }

    .form-group label {
      font-size: 0.9rem;
      font-weight: 500;
      margin-bottom: 6px;
      display: block;
      color: #333;
    }

    .input-container {
      position: relative;
      display: flex;
      align-items: center;
      border: 1px solid #dcdcdc;
      border-radius: 8px;
      padding: 0 10px;
      background: #fff;
    }

    .input-container i {
      color: #999;
      font-size: 16px;
    }

    .input-container input {
      flex: 1;
      border: none;
      outline: none;
      padding: 12px 10px;
      font-size: 14px;
      background: transparent;
    }

    /* Remove Chrome autofill background */
    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus,
    input:-webkit-autofill:active {
      -webkit-box-shadow: 0 0 0 1000px #fff inset !important;
      box-shadow: 0 0 0 1000px #fff inset !important;
      -webkit-text-fill-color: #000 !important;
      transition: background-color 5000s ease-in-out 0s;
    }

    .input-container input:focus {
      border: none;
      outline: none;
    }

    .input-container:focus-within {
      border-color: #aec736;
      box-shadow: 0 0 0 3px rgba(174, 199, 54, 0.2);
    }

    .password-toggle {
      border: none;
      background: none;
      cursor: pointer;
      color: #999;
      font-size: 16px;
      margin-left: 8px;
    }

    /* Error messages */
    .error-message {
      color: red;
      font-size: 0.8rem;
      margin-top: 4px;
      display: block;
    }

    /* Button */
    button.submit-btn {
      background: #aec736;
      color: #fff;
      border: none;
      padding: 12px;
      width: 100%;
      font-size: 15px;
      font-weight: 600;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease;
      margin-top: 10px;
    }

    button.submit-btn:hover {
      background: #97b02c;
    }

    /* Auth link */
    .auth-link {
      text-align: center;
      margin-top: 18px;
      font-size: 0.9rem;
      color: #555;
    }

    .auth-link a {
      color: #aec736;
      font-weight: 600;
      text-decoration: none;
    }

    .auth-link a:hover {
      text-decoration: underline;
    }

    /* Mobile responsiveness */
    @media (max-width: 576px) {
      .register-card {
        padding: 30px 20px;
      }

      .logo img {
        width: 100px;
        margin-left: 5px;
      }

      h2 {
        font-size: 1.5rem;
      }

      p.subtitle {
        font-size: 0.85rem;
      }

      .form-group label {
        font-size: 0.85rem;
      }

      .input-container input {
        padding: 10px 8px;
        font-size: 13px;
      }

      button.submit-btn {
        font-size: 14px;
        padding: 10px;
      }

      .auth-link {
        font-size: 0.85rem;
      }
    }
  </style>
</head>
<body>
  <div class="register-card">
    <!-- Logo -->
    <div class="logo">
      <img src="{{ asset('assets/img/dloud1.png') }}" alt="Logo">
    </div>

    <h2>Create Account</h2>
    <p class="subtitle">Register to get started</p>

    <!-- Register Form -->
    <form method="POST" action="{{ route('register') }}">
      @csrf

      <div class="form-group">
        <label for="name">Full Name</label>
        <div class="input-container">
          <i class="bi bi-person"></i>
          <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
        </div>
        @error('name')
          <span class="error-message">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <div class="input-container">
          <i class="bi bi-envelope"></i>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>
        @error('email')
          <span class="error-message">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-container">
          <i class="bi bi-lock"></i>
          <input id="password" type="password" name="password" required>
          <button type="button" class="password-toggle" onclick="togglePassword('password')">
            <i class="bi bi-eye"></i>
          </button>
        </div>
        @error('password')
          <span class="error-message">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <div class="input-container">
          <i class="bi bi-lock"></i>
          <input id="password_confirmation" type="password" name="password_confirmation" required>
          <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
            <i class="bi bi-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="submit-btn">
        <i class="bi bi-person-plus"></i> Create Account
      </button>
    </form>

    <div class="auth-link">
      Already have an account? <a href="{{ route('login') }}">Sign in here</a>
    </div>
  </div>

  <script>
    function togglePassword(id) {
      const input = document.getElementById(id);
      const icon = input.nextElementSibling.querySelector('i');
      if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
      } else {
        input.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
      }
    }
  </script>
</body>
</html>
