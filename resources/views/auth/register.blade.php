<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-container">
    <h2>Register</h2>

    <form method="POST" action="{{ route('register.proses') }}">
        @csrf

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" placeholder="Nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn">Daftar</button>

        <p class="text">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </p>
    </form>
</div>

</body>
</html>
