<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fdf6ec;
            /* cream hangat */
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            background: linear-gradient(135deg, #f5eee0, #fdf6ec);
        }

        .card-header {
            border-radius: 15px 15px 0 0;
            background-color: #c9a66b;
            color: #fff;
            font-weight: 600;
            font-size: 1.2rem;
        }

        .btn-success {
            background-color: #c9a66b;
            border-color: #c9a66b;
            color: #fff;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-success:hover {
            background-color: #b7954f;
            border-color: #b7954f;
        }

        .form-label,
        label {
            font-weight: 500;
            color: #4a3f2b;
        }

        a {
            color: #c9a66b;
            text-decoration: none;
        }

        a:hover {
            color: #b7954f;
            text-decoration: underline;
        }

        .text-primary {
            color: #c9a66b !important;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="card col-md-5 mx-auto shadow">
            <div class="card-header text-center">
                <h4>Login Admin Gudang</h4>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach

                <form method="POST" action="/login">
                    @csrf
                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" class="form-control" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control" required
                            autocomplete="new-password">
                    </div>
                    <button class="btn btn-success w-100">Login</button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('password.request') }}">Lupa Password?</a>
                </div>
                <p class="text-center mt-2">
                    Belum punya akun? <a href="/register">Daftar Baru</a>
                </p>
                <p class="text-center mt-2">
                    Belum menerima email aktivasi?
                    <a href="{{ route('activation.resend.form') }}">Kirim ulang email aktivasi</a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>