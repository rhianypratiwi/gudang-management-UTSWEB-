<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Ulang Email Aktivasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fdf6ec;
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

        .btn-primary {
            background-color: #c9a66b;
            border-color: #c9a66b;
            color: #fff;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-primary:hover {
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
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="card col-md-5 mx-auto shadow">
            <div class="card-header text-center">
                Kirim Ulang Email Aktivasi
            </div>
            <div class="card-body">
                @if(session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach

                <form method="POST" action="{{ route('activation.resend') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email">Masukkan Email Anda</label>
                        <input type="email" name="email" class="form-control" required autocomplete="off">
                    </div>
                    <button class="btn btn-primary w-100">Kirim Ulang Email Aktivasi</button>
                </form>

                <p class="text-center mt-3"><a href="{{ route('login') }}">Kembali ke Login</a></p>
            </div>
        </div>
    </div>
</body>

</html>