<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Laundry App</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <div class="container" style="max-width: 400px; margin-top: 100px; margin-left: auto; margin-right: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <header>
            <h1>Daftar Akun</h1>
            <p>Silakan buat akun baru</p>
        </header>

        <section class="form-section">
            @if($errors->any())
                <div style="color: red; margin-bottom: 15px; font-weight: bold;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register.proses') }}" method="POST">
                @csrf
                <div style="margin-bottom: 15px;">
                    <label>Nama Lengkap</label><br>
                    <input type="text" name="name" required style="width: 100%; padding: 8px; margin-top: 5px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Email</label><br>
                    <input type="email" name="email" required style="width: 100%; padding: 8px; margin-top: 5px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label>Password</label><br>
                    <input type="password" name="password" required style="width: 100%; padding: 8px; margin-top: 5px;">
                </div>

                <button type="submit" style="width: 100%; padding: 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">
                    Daftar
                </button>
            </form>

            <div style="margin-top: 15px; text-align: center;">
                <p>Sudah punya akun? <a href="{{ route('login') }}" style="color: #007bff; text-decoration: none;">Masuk di sini</a></p>
            </div>
        </section>
    </div>
</body>
</html>
