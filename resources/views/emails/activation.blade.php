<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Aktivasi Akun</title>
</head>

<body>
    <p>Halo {{ $user->name ?? 'Pengguna' }},</p>
    <p>Terima kasih telah mendaftar di Gudang Management.</p>
    <p>Silakan klik link berikut untuk mengaktifkan akun Anda:</p>
    <a href="{{ $activationLink }}">Aktifkan Akun</a>
</body>

</html>