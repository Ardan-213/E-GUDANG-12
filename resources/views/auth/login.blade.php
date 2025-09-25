<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-GUDANG | Login</title>

    <!-- Fonts & Icons -->
    <link href="{{ asset('adminasset/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('adminasset/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: row;
            background: #121212; /* background utama gelap */
            color: #f1f1f1;
        }

        /* Left side (background image) */
        .left-side {
            flex: 1;
            background: url('{{ asset('images/39387.jpg') }}') no-repeat center center;
            background-size: cover;
            filter: brightness(0.7); /* bikin gambar lebih gelap */
        }

        /* Right side (login form) */
        .right-side {
            flex: 0 0 450px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1e1e1e; /* kanan full gelap */
            position: relative;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            border-radius: 1rem;
            background: #2b2b2b;
            color: #f1f1f1;
            padding: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
            position: relative;
        }

        .form-control {
            border-radius: 50px;
            padding: 15px 20px;
            background: #3a3a3a;
            border: none;
            color: #fff;
        }

        .form-control::placeholder {
            color: #bbb;
        }

        .btn-login {
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .toggle-dark {
            position: absolute;
            top: 15px;
            right: 20px;
            cursor: pointer;
            font-size: 20px;
            color: #f1f1f1;
        }

        .text-muted {
            color: #aaa !important;
        }
    </style>
</head>

<body>

    <!-- Left background -->
    <div class="left-side"></div>

    <!-- Right form -->
    <div class="right-side">
        <div class="login-card">
            <!-- Dark Mode Toggle -->
            <div class="toggle-dark" onclick="toggleDarkMode()">
                <i class="fas fa-moon"></i>
            </div>

            <div class="text-center mb-4">
                <h2 class="font-weight-bold text-primary">E-GUDANG</h2>
                <p class="text-muted">Silakan login untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('loginProses') }}">
                @csrf
                <div class="form-group mb-3">
                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                        placeholder="Masukkan Email" name="email" value="{{ old('email') }}">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="form-group mb-4">
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan Password" name="password">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="text-center mt-4">
                <small class="text-muted"> {{ date('Y') }} E-Gudang</small>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('adminasset/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminasset/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    <script>
        function toggleDarkMode() {
            document.body.classList.toggle('light-mode');
            const card = document.querySelector('.login-card');
            const right = document.querySelector('.right-side');

            if (document.body.classList.contains('light-mode')) {
                right.style.background = "#f8f9fc";
                card.style.background = "#fff";
                card.style.color = "#333";
            } else {
                right.style.background = "#1e1e1e";
                card.style.background = "#2b2b2b";
                card.style.color = "#f1f1f1";
            }
        }
    </script>

    @session('success')
        <script>
            Swal.fire({
                title: "Sukses",
                text: "{{ session('success') }}",
                icon: "success"
            });
        </script>
    @endsession

    @session('error')
        <script>
            Swal.fire({
                title: "Gagal",
                text: "{{ session('error') }}",
                icon: "error"
            });
        </script>
    @endsession
</body>

</html>
