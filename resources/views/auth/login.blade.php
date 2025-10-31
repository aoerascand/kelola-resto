<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - SINI MAMPIR Restaurant</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * { box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #8B4513 0%, #A0522D 25%, #CD853F 50%, #D2691E 75%, #BC8F8F 100%);
      background-size: 400% 400%;
      animation: gradientShift 15s ease infinite;
      height: 100vh;
      margin: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-wrapper {
      width: 90%;
      max-width: 950px;
      height: 550px;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(15px);
      border-radius: 25px;
      overflow: hidden;
      display: flex;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
      animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* LEFT SIDE */
    .login-left {
      flex: 1;
      background: linear-gradient(180deg, rgba(139, 69, 19, 0.9), rgba(205, 133, 63, 0.9));
      color: white;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 2rem;
    }

    .login-left i {
      font-size: 4.5rem;
      margin-bottom: 1rem;
      color: #fff8dc;
    }

    .login-left h1 {
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
      letter-spacing: 1px;
    }

    .login-left p {
      font-size: 1rem;
      color: #f8f9fa;
      max-width: 300px;
    }

    /* RIGHT SIDE */
    .login-right {
      flex: 1.1;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2.5rem;
      position: relative;
    }

    .login-form {
      width: 100%;
      max-width: 340px;
    }

    .login-form h2 {
      text-align: center;
      margin-bottom: 1.5rem;
      font-weight: 700;
      color: #8B4513;
    }

    .form-label {
      font-weight: 600;
      color: #444;
    }

    .input-group-text {
      background: linear-gradient(135deg, #8B4513, #A0522D);
      color: white;
      border: none;
      border-radius: 15px 0 0 15px;
      padding: 0.75rem 1rem;
      width: 50px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-control {
      border: 2px solid #e9ecef;
      border-left: none;
      border-radius: 0 15px 15px 0;
      padding: 0.75rem 1rem;
      background: rgba(255, 255, 255, 0.85);
    }

    .form-control:focus {
      border-color: #8B4513;
      box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
    }

    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, #8B4513, #A0522D);
      border: none;
      border-radius: 25px;
      padding: 0.75rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
      margin-top: 1rem;
    }

    .btn-login:hover {
      box-shadow: 0 8px 20px rgba(139, 69, 19, 0.4);
      transform: translateY(-2px);
    }

    .form-check-label {
      color: #555;
      font-size: 0.9rem;
    }

    .alert-danger {
      background: linear-gradient(135deg, #ff6b6b, #ee5a52);
      color: white;
      border: none;
      border-radius: 12px;
      padding: 0.8rem;
    }

    @media (max-width: 768px) {
      .login-wrapper {
        flex-direction: column;
        height: auto;
      }
      .login-left {
        padding: 2rem 1rem;
      }
      .login-right {
        padding: 2rem 1rem;
      }
    }
  </style>
</head>
<body>
  <div class="login-wrapper">
    <!-- LEFT SIDE -->
    <div class="login-left">
      <i class="fas fa-store"></i>
      <h1>SINI MAMPIR</h1>
      <p>Restaurant Management System<br>Cashier & Ordering Platform</p>
    </div>

    <!-- RIGHT SIDE -->
    <div class="login-right">
      <div class="login-form">
        <h2><i class="fas fa-sign-in-alt me-2"></i>Login</h2>

        @if($errors->any())
          <div class="alert alert-danger">
            @foreach($errors->all() as $error)
              <small>{{ $error }}</small><br>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" id="loginForm">
          @csrf

          <div class="mb-3">
            <label for="namauser" class="form-label">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input id="namauser" type="text"
                class="form-control @error('namauser') is-invalid @enderror"
                name="namauser" value="{{ old('namauser') }}" required autocomplete="username" autofocus>
            </div>
            @error('namauser')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
              <input id="password" type="password"
                class="form-control @error('password') is-invalid @enderror"
                name="password" required autocomplete="current-password">
            </div>
          </div>

          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember"
              {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label" for="remember">Remember Me</label>
          </div>

          <button type="submit" class="btn btn-login">
            <i class="fas fa-arrow-right-to-bracket me-2"></i>Masuk
          </button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
