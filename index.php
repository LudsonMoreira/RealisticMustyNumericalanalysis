<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Aplicação PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background: #f0f2f5;
        }
        .container {
            background: white;
            padding: 2rem 3rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 { color: #4F5B93; }
        p { color: #555; }
        .info { background: #f0f2f5; padding: 1rem; border-radius: 8px; margin-top: 1rem; }
        .info span { font-weight: bold; color: #4F5B93; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Olá, PHP!</h1>
        <p>Sua aplicação PHP está funcionando com Apache.</p>
        <div class="info">
            <p>Versão do PHP: <span><?php echo phpversion(); ?></span></p>
            <p>Data e hora: <span><?php echo date('d/m/Y H:i:s'); ?></span></p>
            <p>Servidor: <span><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Apache'; ?></span></p>
        </div>
    </div>
</body>
</html>
