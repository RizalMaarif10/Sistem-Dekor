<!DOCTYPE html>
<html lang="id">

<head>
    <link rel="icon" type="image/x-icon" href="{{ asset('asset/letsgo.png') }}" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Eval Sanggar</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #000;
            /* Latar belakang hitam */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        .login-container {
            background-color: rgba(24, 24, 24, 0.95);
            /* Warna hitam transparan */
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 0px 20px rgba(255, 193, 7, 0.4);
            max-width: 900px;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        @media (min-width: 768px) {
            .login-container {
                flex-direction: row;
            }
        }

        .login-form {
            padding: 40px;
            color: #ffc107;
            width: 100%;
        }

        .login-form h3 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .form-control {
            background-color: #222;
            border: 1px solid #ffc107;
            color: #fff;
        }

        .form-control:focus {
            background-color: #222;
            color: #ffc107;
            border-color: #e0a800;
            box-shadow: none;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            font-weight: bold;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .image-container {
            display: none;
            /* Default disembunyikan untuk tampilan kecil */
            width: 50%;
        }

        @media (min-width: 768px) {
            .image-container {
                display: block;
                /* Ditampilkan pada layar lebih besar */
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Bagian Kiri: Gambar -->
        <div class="image-container">
            <img src="/asset/dekor.jpg" alt="Gambar Login">
        </div>

        <!-- Bagian Kanan: Form Login -->
        <div class="login-form">
            <h3>Login Admin</h3>
            @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif
            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf  <!-- Token CSRF Laravel -->

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Masukkan email Anda" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-warning w-100 mt-3">Login</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
