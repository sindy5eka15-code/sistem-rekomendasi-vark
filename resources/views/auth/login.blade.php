<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <style>
        body { font-family: Arial; background: #f4f2fd; padding: 30px; }
        form { max-width: 350px; margin: auto; background: white; padding: 30px; border-radius: 12px; }
        h1 { color: #5142a6; }
        input { width: 100%; padding: 8px; margin: 5px 0 15px; box-sizing: border-box; }
        button { background: #5142a6; color: white; border: 0; padding: 10px 20px; border-radius: 6px; }
    </style>
</head>
<body>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <h1>Login Admin</h1>

    @foreach ($errors->all() as $error)
        <p style="color: red">{{ $error }}</p>
    @endforeach

    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">

    <label>Kata sandi</label>
    <input type="password" name="password">

    <button>Masuk</button>
</form>
</body>
</html>