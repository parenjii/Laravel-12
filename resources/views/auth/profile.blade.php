
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | My Website</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f1f4f9;
            color: #243b59;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #142b4a;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 10px 35px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: white;
            color: #142b4a;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        .brand h2 {
            font-size: 19px;
        }

        .menu-title {
            color: #9eafc5;
            font-size: 11px;
            margin: 15px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 15px;
            margin-bottom: 8px;
            color: #d4deeb;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.3s;
        }

        .menu a:hover,
        .menu a.active {
            background: #29466b;
            color: white;
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .sidebar-bottom a {
            display: block;
            padding: 12px 15px;
            color: #ffcccc;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.3s;
        }

        .sidebar-bottom a:hover {
            background: #29466b;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(20, 43, 74, 0.04);
            margin-bottom: 30px;
        }

        .topbar h3 {
            color: #142b4a;
            font-size: 18px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #e2eaf5;
            color: #142b4a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-info p {
            font-size: 13px;
            font-weight: 600;
        }

        .user-info small {
            color: #8994a5;
            font-size: 11px;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(120deg, #142b4a, #294d78);
            color: white;
            padding: 35px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 8px 20px rgba(20, 43, 74, 0.12);
        }

        .welcome h1 {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #d1deee;
            font-size: 14px;
        }

        /* STATISTIC CARDS */
        .section-title {
            font-size: 17px;
            color: #142b4a;
            margin-bottom: 18px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(20, 43, 74, 0.04);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(20, 43, 74, 0.08);
        }

        .card-icon {
            width: 43px;
            height: 43px;
            background: #e8eef7;
            color: #244b79;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .card p {
            color: #8994a5;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .card h3 {
            color: #142b4a;
            font-size: 17px;
            word-break: break-word;
        }

        /* PROFILE DETAIL */
        .profile-box {
            background: white;
            padding: 25px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(20, 43, 74, 0.04);
        }

        .profile-box h3 {
            color: #142b4a;
            margin-bottom: 20px;
            font-size: 17px;
        }

        .profile-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item {
            padding: 15px;
            background: #f5f7fb;
            border-radius: 9px;
        }

        .detail-item small {
            color: #8994a5;
            display: block;
            margin-bottom: 7px;
        }

        .detail-item p {
            color: #243b59;
            font-weight: 600;
            font-size: 14px;
            word-break: break-word;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #a0aaba;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 65px;
                padding: 20px 8px;
            }

            .brand {
                padding: 5px 2px 30px;
            }

            .brand h2,
            .menu-title,
            .menu a span,
            .sidebar-bottom a span {
                display: none;
            }

            .menu a,
            .sidebar-bottom a {
                text-align: center;
                padding: 13px 5px;
                font-size: 17px;
            }

            .main-content {
                margin-left: 65px;
                padding: 15px;
            }

            .topbar {
                padding: 15px;
            }

            .topbar h3 {
                font-size: 15px;
            }

            .user-info p,
            .user-info small {
                display: none;
            }

            .welcome {
                padding: 25px 20px;
            }

            .welcome h1 {
                font-size: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .profile-detail {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-logo">W</div>
            <h2>My Website</h2>
        </div>

        <p class="menu-title">Menu Utama</p>

        <nav class="menu">
            <a href="{{ url('/profile') }}" class="active">
                <span>▦ &nbsp; Dashboard</span>
            </a>

            <a href="#profile">
                <span>👤 &nbsp; Profile Saya</span>
            </a>

            <a href="#informasi">
                <span>📋 &nbsp; Informasi Akun</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" style="
                    width: 100%;
                    background: transparent;
                    border: none;
                    text-align: left;
                    cursor: pointer;
                    color: #ffcccc;
                    padding: 12px 15px;
                    border-radius: 9px;
                    font-size: 14px;
                ">
                    <span>↪ &nbsp; Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">
            <h3>Dashboard</h3>

            <div class="user-info">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <p>{{ auth()->user()->name }}</p>
                    <small>Pengguna</small>
                </div>
            </div>
        </header>

        <!-- WELCOME -->
        <section class="welcome">
            <h1>Halo, {{ auth()->user()->name }}! 👋</h1>
            <p>
                Selamat datang kembali di My Website.
                Senang melihat kamu kembali!
            </p>
        </section>

        <!-- ACCOUNT INFORMATION -->
        <h3 class="section-title">Ringkasan Akun</h3>

        <section class="cards">

            <div class="card">
                <div class="card-icon">👤</div>
                <p>Nama Pengguna</p>
                <h3>{{ auth()->user()->name }}</h3>
            </div>

            <div class="card">
                <div class="card-icon">✉</div>
                <p>Email Pengguna</p>
                <h3>{{ auth()->user()->email }}</h3>
            </div>

            <div class="card">
                <div class="card-icon">✓</div>
                <p>Status Akun</p>
                <h3>Aktif</h3>
            </div>

        </section>

        
<!-- EDIT PROFILE -->
<section class="profile-box" id="profile">

    <h3>Edit Informasi Profil</h3>

    {{-- Pesan berhasil --}}
    @if (session('success'))
        <div style="
            background: #e5f5eb;
            color: #237a45;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        ">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error --}}
    @if ($errors->any())
        <div style="
            background: #fff0f0;
            color: #c0392b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        ">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama Pengguna</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', auth()->user()->name) }}"
                required
                style="
                    width: 100%;
                    padding: 13px;
                    border: 1px solid #d5deea;
                    border-radius: 9px;
                    margin-top: 8px;
                    margin-bottom: 18px;
                "
            >
        </div>

        <div class="form-group">
            <label for="email">Alamat Email</label>

            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', auth()->user()->email) }}"
                required
                style="
                    width: 100%;
                    padding: 13px;
                    border: 1px solid #d5deea;
                    border-radius: 9px;
                    margin-top: 8px;
                    margin-bottom: 20px;
                "
            >
        </div>

        <button type="submit" style="
            background: #142b4a;
            color: white;
            padding: 13px 25px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        ">
            Simpan Perubahan
        </button>

    </form>

</section>


        <div class="footer">
            &copy; 2026 My Website. All Rights Reserved.
        </div>

    </main>

</body>
</html>
