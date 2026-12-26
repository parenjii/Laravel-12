
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | My Website</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #dce6f5, #aebfd8);
            padding: 20px;
        }

        .login-container {
            width: 400px;
            background: #ffffff;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(15, 35, 65, 0.15);
            animation: fadeIn 0.7s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 65px;
            height: 65px;
            background: #142b4a;
            color: white;
            border-radius: 18px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            font-weight: bold;
            margin: 0 auto 15px;
            box-shadow: 0 5px 15px rgba(20, 43, 74, 0.2);
        }

        .login-header h2 {
            color: #142b4a;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #8994a5;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #243b59;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #d5deea;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #244b79;
            box-shadow: 0 0 0 3px rgba(36, 75, 121, 0.12);
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 70px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #244b79;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .show-password:hover {
            color: #142b4a;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #68778b;
            cursor: pointer;
        }

        .remember input {
            accent-color: #142b4a;
            cursor: pointer;
        }

        .form-options a {
            color: #244b79;
            text-decoration: none;
            font-weight: 600;
        }

        .form-options a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #142b4a;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #244b79;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(20, 43, 74, 0.25);
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .error-message {
            background: #fff0f0;
            color: #c0392b;
            border: 1px solid #f3caca;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            animation: fadeIn 0.3s ease;
        }

        .error-message ul {
            padding-left: 18px;
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
            font-size: 12px;
            color: #a0aaba;
        }

        @media (max-width: 450px) {
            .login-container {
                width: 100%;
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-header">
            <div class="logo">W</div>
            <h2>Selamat Datang!</h2>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            {{-- Pesan kesalahan login --}}
            @if ($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email Anda"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="password-box">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()"
                        id="toggleText">
                        Lihat
                    </button>
                </div>
            </div>

            <div class="form-options">

                <label class="remember">
                    <input type="checkbox" name="remember" value="1">
                    Ingat Saya
                </label>

                <a href="#"
                   onclick="alert('Silakan hubungi admin untuk reset password'); return false;">
                    Lupa Password?
                </a>

            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>

        </form>

        <div class="login-footer">
            &copy; 2026 My Website. All Rights Reserved.
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById("password");
            const toggleText = document.getElementById("toggleText");

            if (password.type === "password") {
                password.type = "text";
                toggleText.textContent = "Sembunyi";
            } else {
                password.type = "password";
                toggleText.textContent = "Lihat";
            }
        }
    </script>

</body>
</html>
