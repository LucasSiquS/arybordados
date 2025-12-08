<?php
/**
 * Configuração de rotas para o aplicativo
 * Define as rotas disponíveis, seus caminhos, validações e permissões
 */

return [
    // Rota padrão (home)
    'home' => [
        'path' => 'public/index.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [],
    ],
    
    // Páginas públicas
    'login' => [
        'path' => 'public/login.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [],
    ],
    
    'cadastrar' => [
        'path' => 'public/cadastrar.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [],
    ],
    
    'carrinho' => [
        'path' => 'public/carrinho.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [['usuario' => true]], // Precisa estar logado
        'errorPath' => 'public/login.php',
    ],
    
    // Rotas de feedback
    'feedback' => [
        'path' => 'public/feedback/sistemas_feedbacks.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [],
    ],
    
    // Rotas admin
    'admin' => [
        'path' => 'public/admin/admin.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [['usuario' => true], ['admin' => true]], // Precisa ser admin
        'errorPath' => 'public/login.php',
    ],
    
    'admin/feedbacks' => [
        'path' => 'public/admin/feedbacks.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [['usuario' => true], ['admin' => true]],
        'errorPath' => 'public/login.php',
    ],
    
    'admin/produtos' => [
        'path' => 'public/admin/produtos.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [['usuario' => true], ['admin' => true]],
        'errorPath' => 'public/login.php',
    ],
    
    'admin/usuarios' => [
        'path' => 'public/admin/usuarios.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [['usuario' => true], ['admin' => true]],
        'errorPath' => 'public/login.php',
    ],
    
    // Rotas AJAX
    'api/usuario' => [
        'path' => 'app/routes/usuario_ajax.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [],
    ],
    
    'api/produto' => [
        'path' => 'app/routes/produto_ajax.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [],
    ],
    
    'api/carrinho' => [
        'path' => 'app/routes/carrinho_ajax.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [],
    ],
    
    'api/feedback' => [
        'path' => 'app/routes/feedback_ajax.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [],
    ],
    
    'api/admin' => [
        'path' => 'app/routes/admin_ajax.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [['usuario' => true], ['admin' => true]],
        'errorPath' => 'public/login.php',
    ],
    
    'api/logout' => [
        'path' => 'app/routes/logout.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [['usuario' => true]],
    ],
    
    'api/pedido-whatsapp' => [
        'path' => 'app/routes/gerar_pedido_whatsapp.php',
        'sanitize' => ['requestVars' => true],
        'sessionKey' => [['usuario' => true]],
    ],
];
