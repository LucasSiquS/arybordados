<?php
/**
 * Página de erro padrão
 * Exibida quando uma rota não é encontrada ou acesso é negado
 */

$code = $_GET['code'] ?? 404;
$messages = [
    403 => 'Acesso Negado',
    404 => 'Página Não Encontrada',
];
$message = $messages[$code] ?? 'Erro';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro <?= $code ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .error-container {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #667eea;
            margin: 0;
        }
        .error-message {
            font-size: 24px;
            color: #333;
            margin: 20px 0;
        }
        .error-description {
            font-size: 16px;
            color: #666;
            margin: 15px 0;
        }
        .btn-home {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn-home:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-code"><?= $code ?></h1>
        <p class="error-message"><?= $message ?></p>
        <p class="error-description">
            <?php if ($code === 404): ?>
                A página que você procura não foi encontrada.
            <?php elseif ($code === 403): ?>
                Você não tem permissão para acessar esta página.
            <?php else: ?>
                Ocorreu um erro ao processar sua requisição.
            <?php endif; ?>
        </p>
        <a href="/" class="btn-home">Voltar à Página Inicial</a>
    </div>
</body>
</html>
