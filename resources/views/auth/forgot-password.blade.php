<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Password Reset - Loud CRM</title>

  <!-- Font Awesome & Bootstrap -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="assets/img/dloud.png" type="image/x-icon">

  <style>
    body {
      font-family: "Segoe UI", Roboto, Arial, sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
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

    .reset-container {
      width: 100%;
      max-width: 440px;
    }

    .reset-card {
      background: #fff;
      border: 1px solid #e8ecf1;
      border-radius: 16px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
      padding: 45px 35px;
      position: relative;
      overflow: hidden;
    }

    .reset-card::before {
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
      margin-bottom: 20px;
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
      font-size: 26px;
      font-weight: 700;
      color: #2c3e50;
      margin-bottom: 12px;
      letter-spacing: -0.5px;
    }

    .description {
      text-align: center;
      font-size: 14px;
      color: #6c757d;
      margin-bottom: 30px;
      line-height: 1.6;
      font-weight: 400;
    }

    .form-label {
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 8px;
      font-size: 14px;
      letter-spacing: 0.2px;
    }

    .input-group {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
      transition: all 0.3s ease;
    }

    .input-group:focus-within {
      box-shadow: 0 4px 12px rgba(174, 199, 54, 0.15);
      transform: translateY(-1px);
    }

    .input-group-text {
      background: #f8f9fa;
      border: 1px solid #e0e6ed;
      border-right: none;
      color: #6c757d;
      padding: 12px 16px;
      font-size: 16px;
    }

    .form-control {
      border: 1px solid #e0e6ed;
      border-left: none;
      border-radius: 0 10px 10px 0;
      font-size: 15px;
      padding: 12px 16px;
      background: #fff;
      transition: all 0.3s ease;
      color: #2c3e50;
    }

    .form-control::placeholder {
      color: #adb5bd;
      font-size: 14px;
    }

    .form-control:focus {
      border-color: #aec736;
      box-shadow: none;
      background: #fafbfc;
    }

    .input-group:focus-within .input-group-text {
      border-color: #aec736;
      background: #f8faf5;
      color: #aec736;
    }

    .submit-btn {
      width: 100%;
      padding: 14px;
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

    .back-link {
      text-align: center;
      margin-top: 25px;
      font-size: 14px;
      color: #6c757d;
      font-weight: 500;
    }

    .back-link a {
      color: #aec736;
      font-weight: 700;
      text-decoration: none;
      transition: all 0.3s ease;
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .back-link a::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: #aec736;
      transition: width 0.3s ease;
    }

    .back-link a:hover::after {
      width: 100%;
    }

    .back-link a:hover {
      color: #8bc34a;
    }

    .session-status {
      background: linear-gradient(135deg, #e6f4ea 0%, #d4edda 100%);
      color: #2c662d;
      padding: 14px 16px;
      border-left: 4px solid #28a745;
      border-radius: 8px;
      font-size: 14px;
      margin-bottom: 25px;
      font-weight: 500;
      box-shadow: 0 2px 6px rgba(40, 167, 69, 0.1);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .error-message {
      color: #e74c3c;
      font-size: 13px;
      margin-top: 8px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 6px;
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

      .reset-card {
        padding: 35px 25px;
      }

      .logo img {
        width: 70px;
        min-width: 60px;
      }

      .title {
        font-size: 22px;
      }

      .description {
        font-size: 13px;
      }

      .submit-btn {
        font-size: 15px;
        padding: 12px;
      }

      .form-label,
      .back-link {
        font-size: 13px;
      }

      .form-control,
      .input-group-text {
        padding: 10px 14px;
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

      .reset-card {
        padding: 30px 20px;
      }

      .logo {
        margin-bottom: 15px;
      }

      .logo img {
        width: 60px;
        min-width: 50px;
      }

      .title {
        font-size: 20px;
      }

      .description {
        font-size: 12px;
        margin-bottom: 20px;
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

  <div class="reset-container">
    <div class="reset-card">
      <!-- Logo -->
      <div class="logo">
        <img src="/assets/img/dloud2.png" alt="Logo">
      </div>
      <h1 class="title">Reset Password</h1>
      <p class="description">
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
      </p>

      <!-- Session Status -->
      @if (session('status'))
        <div class="session-status">
          <i class="fas fa-check-circle"></i>
          <span>{{ session('status') }}</span>
        </div>
      @endif

      <!-- Reset Form -->
      <form method="POST" action="{{ route('password.email') }}" id="resetForm">
        @csrf

        <!-- Email -->
        <div class="mb-4">
          <label for="email" class="form-label">Email Address</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   required autofocus
                   class="form-control"
                   placeholder="Enter your email address">
          </div>
          @error('email')
            <div class="error-message">
              <i class="fas fa-exclamation-circle"></i>
              <span>{{ $message }}</span>
            </div>
          @enderror
        </div>

        <!-- Submit -->
        <button type="submit" class="submit-btn" id="submitBtn">
          <i class="fas fa-paper-plane me-2"></i> Email Password Reset Link
        </button>

        <!-- Back to Login -->
        <div class="back-link">
          <a href="{{ route('login') }}">
            <i class="fas fa-arrow-left"></i> Back to Login
          </a>
        </div>
      </form>
    </div>
  </div>

  <script>
    // Add loading state
    document.getElementById('resetForm').addEventListener('submit', function() {
      const btn = document.getElementById('submitBtn');
      btn.disabled = true;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Sending reset link...';
    });

    // Input focus animations
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.closest('.input-group').style.transform = 'translateY(-1px)';
      });
      
      input.addEventListener('blur', function() {
        this.closest('.input-group').style.transform = 'translateY(0)';
      });
    });
  </script>
</body>
</html>