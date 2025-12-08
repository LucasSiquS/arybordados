<?php

// Segurança e saída JSON garantida
if (!isset($_SESSION)) {
    session_start();
}

// Não mostrar erros para o cliente; registrar em log
ini_set('display_errors', 0);
ini_set('log_errors', 1);
// Opcional: definir arquivo de log específico
// ini_set('error_log', __DIR__ . '/../../logs/php-error.log');

// Ativar buffer para capturar qualquer saída inesperada (warnings/echo acidental)
ob_start();

/**
 * Envia uma resposta JSON e encerra a execução.
 * Limpa qualquer saída gerada anteriormente para não corromper o JSON.
 */
function send_json($data, $http_code = 200)
{
    // Captura e limpa buffer
    $extra = '';
    if (ob_get_length() !== false) {
        $extra = ob_get_clean();
    }

    if (!empty($extra)) {
        // Logar saída inesperada (limitar tamanho)
        error_log('usuario_ajax output before JSON: ' . substr($extra, 0, 2000));
    }

    http_response_code($http_code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

try {
    require_once __DIR__ . '/../controllers/usuario_controller.php';

    $controller = new UsuarioController();
    $acao = $_POST['acao'] ?? '';

    switch ($acao) {
        case 'login':
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $usuario = $controller->login($email, $senha);
            if ($usuario) {
                // popular sessão
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $_SESSION['usuario'] = [
                    'id' => $usuario['id_usuario'],
                    'nome' => $usuario['nome'],
                    'email' => $usuario['email'],
                    'permissao' => $usuario['permissao']
                ];
                send_json(['success' => true, 'usuario' => $usuario]);
            } else {
                send_json(['success' => false, 'error' => 'Credenciais inválidas'], 401);
            }
            break;

        case 'cadastrar':
            $resultado = $controller->cadastrar($_POST);
            if ($resultado) {
                send_json(['success' => true, 'message' => 'Cadastro realizado com sucesso!']);
            } else {
                send_json(['success' => false, 'error' => 'Email já existe ou erro ao cadastrar'], 400);
            }
            break;

        default:
            send_json(['error' => 'Ação inválida'], 400);
    }
} catch (Throwable $e) {
    // Logar detalhe do erro e enviar mensagem genérica ao cliente
    error_log('usuario_ajax exception: ' . $e->getMessage());
    send_json(['success' => false, 'error' => 'Erro interno do servidor'], 500);
}

