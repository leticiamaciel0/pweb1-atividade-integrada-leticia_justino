<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechEdu - Contato</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: #f4f6f9; color: #333; }
        nav { background-color: #2c3e50; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        nav a:hover { color: #1abc9c; }
        .container { max-width: 800px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; text-align: center; }
        p { font-size: 1.1em; line-height: 1.6; color: #555; text-align: center; }
        ul { list-style: none; padding: 0; text-align: center; font-size: 1.1em; }
        ul li { margin: 10px 0; color: #2c3e50; font-weight: bold; }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('sobre') }}">Sobre</a>
        <a href="{{ route('contato') }}">Contato</a>
    </nav>

    <div class="container">
        <h1>Fale Conosco ✉️</h1>
        <p>Dúvidas, sugestões ou feedbacks? Entre em contato com a equipe de desenvolvimento da atividade integrada.</p>
        <ul>
            <li> Email: suporte@techedu.com.br</li>
            <li> Telefone: (88) 99999-9999</li>
        </ul>
    </div>

</body>
</html>