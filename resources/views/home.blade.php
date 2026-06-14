<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechEdu - Home</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: #f4f6f9; color: #333; }
        nav { background-color: #2c3e50; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        nav a:hover { color: #1abc9c; }
        .container { max-width: 800px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        h1 { color: #2c3e50; }
        p { font-size: 1.1em; line-height: 1.6; color: #555; }
        .btn { display: inline-block; background-color: #1abc9c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        .btn:hover { background-color: #16a085; }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('sobre') }}">Sobre</a>
        <a href="{{ route('contato') }}">Contato</a>
    </nav>

    <div class="container">
        <h1>Welcome to TechEdu</h1>
        <p>Esta é a estrutura inicial da nossa plataforma integrada de tecnologia e educação desenvolvida em Laravel.</p>
        <a href="{{ route('sobre') }}" class="btn">Conhecer Mais</a>
    </div>

</body>
</html>