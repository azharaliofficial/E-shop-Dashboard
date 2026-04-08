<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login | E-Shop</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html,
    body {
      height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      flex-direction: column;
      background: #f5f5f5;
    }

    .page {
      display: flex;
      flex: 1;
      align-items: center;
      justify-content: center;
    }

    .form-box {
      width: 100%;
      max-width: 420px;
      background: #fff;
      padding: 2.5rem 3rem;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .form-box h1 {
      font-size: 1.8rem;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 0.3rem;
    }

    .form-box .sub {
      font-size: 0.85rem;
      color: #888;
      margin-bottom: 1.5rem;
    }

    .field {
      margin-bottom: 1rem;
    }

    label {
      display: block;
      font-size: 0.65rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: #555;
      margin-bottom: 0.4rem;
    }

    input {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1.5px solid #ddd;
      border-radius: 8px;
      font-size: 0.9rem;
      color: #222;
      outline: none;
      transition: all 0.2s;
    }

    input:focus {
      border-color: #2d6a4f;
    }

    input.is-invalid {
      border-color: #dc3545;
      background-color: #fff8f8;
    }

    .error-msg {
      color: #dc3545;
      font-size: 0.72rem;
      margin-top: 5px;
      font-weight: 500;
    }

    .btn {
      width: 100%;
      padding: 0.85rem;
      background: #1a1a1a;
      color: #fff;
      font-size: 0.95rem;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 1rem;
      transition: background 0.2s;
    }

    .btn:hover {
      background: #333;
    }

    .login-text {
      text-align: center;
      margin-top: 1.2rem;
      font-size: 0.85rem;
      color: #777;
    }

    .login-text a {
      color: #2d6a4f;
      font-weight: 600;
      text-decoration: none;
      margin-left: 5px;
    }

    .login-text a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>

  <div class="page">
    <div class="form-box">
      <h1>Welcome Back</h1>
      <p class="sub">Sign in to access your exclusive drops and early deals.</p>

      <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="field">
          <label>Email Address</label>
          <input name="email" type="email" placeholder="alex@example.com"
            value="{{ old('email') }}"
            class="@error('email') is-invalid @enderror" required />
          @error('email') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="field">
          <label>Password</label>
          <input name="password" type="password"
            class="@error('password') is-invalid @enderror"
            placeholder="••••••••" required />
          @error('password') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <button class="btn" type="submit">Login</button>
      </form>

      <p class="login-text">Don't have an account? <a href="/register">Sign up</a></p>
    </div>
  </div>

  <x-footer />

</body>

</html>