<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            width: 320px;
        }
        .btn-google {
            display: inline-block;
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #4285F4;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            box-sizing: border-box;
        }
        .btn-google:hover {
            background: #3367D6;
        }
        .error {
            color: #c0392b;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Acessar o sistema</h2>

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <a href="{{ route('auth.google') }}" class="btn-google">Entrar com o Google</a>
    </div>
</body>
</html>
