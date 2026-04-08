<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Register | EtherealPro</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: #fff;
        }

        .page {
            display: flex;
            justify-content: center;
            min-height: 100vh;
        }



        /* RIGHT FORM */
        .right {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-y: none;
        }

        .form-box {
            width: 100%;
            max-width: 420px;
            background: #fff;
            padding: 1rem 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .form-box h1 {
            font-size: 1.8rem;
            margin-bottom: 5px;
            color: #1a1a1a;
        }

        .form-box .sub {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 20px;
        }

        .field {
            margin-bottom: 12px;
            position: relative;
        }

        label {
            display: block;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #555;
            margin-bottom: 4px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            font-size: 0.85rem;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #2d6a4f;
            box-shadow: 0 0 5px rgba(45, 106, 79, 0.1);
        }

        input.is-invalid {
            border-color: #dc3545;
        }

        .error-msg {
            color: #dc3545;
            font-size: 0.7rem;
            margin-top: 3px;
            font-weight: 500;
        }

        .gender-btns {
            display: flex;
            gap: 8px;
            margin-top: 5px;
        }

        .gender-btns button {
            flex: 1;
            padding: 8px;
            border: 1.5px solid #ddd;
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
            font-size: 0.8rem;
            transition: 0.3s;
        }

        .gender-btns button.active {
            background: #1a1a1a;
            color: #fff;
            border-color: #1a1a1a;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: #1a1a1a;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
        }

        .btn:hover {
            background: #333;
        }

        .login-text {
            text-align: center;
            margin-top: 15px;
            font-size: 0.85rem;
            color: #777;
        }

        .login-text a {
            color: #2d6a4f;
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 800px) {
            .left {
                display: none;
            }

            .right {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        <div class="right">
            <div class="form-box">
                <h1>Create Account</h1>
                <p class="sub">Start your journey with us today.</p>

                <form action="/register" method="POST">
                    @csrf

                    <div class="field">
                        <label>Full Name</label>
                        <input type="text" name="fullname" placeholder="Alexander McQueen" value="{{ old('fullname') }}" class="@error('fullname') is-invalid @enderror">
                        @error('fullname') <div class="error-msg">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="alex_style" value="{{ old('username') }}" class="@error('username') is-invalid @enderror">
                        @error('username') <div class="error-msg">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="alex@example.com" value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
                        @error('email') <div class="error-msg">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label>Identity</label>
                        <div class="gender-btns">
                            <button type="button" onclick="selectGender(this, 'Male')" class="{{ old('identity') == 'Male' ? 'active' : '' }}">Male</button>
                            <button type="button" onclick="selectGender(this, 'Female')" class="{{ old('identity') == 'Female' ? 'active' : '' }}">Female</button>
                            <button type="button" onclick="selectGender(this, 'Other')" class="{{ old('identity') == 'Other' ? 'active' : '' }}">Other</button>
                        </div>
                        <input type="hidden" name="identity" id="gender_input" value="{{ old('identity') }}">
                        @error('identity') <div class="error-msg">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label>Password</label>
                        <input name="password" type="password" placeholder="••••••••" class="@error('password') is-invalid @enderror">
                        @error('password') <div class="error-msg">{{ $message }}</div> @enderror
                    </div>

                    <button class="btn" type="submit">Create Account</button>
                </form>

                <p class="login-text">Already have an account? <a href="/login">Sign In</a></p>
            </div>
        </div>
    </div>
    <x-footer />
    <script>
        function selectGender(btn, val) {
            document.querySelectorAll('.gender-btns button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('gender_input').value = val;
        }
    </script>

</body>

</html>