<?php
/**
 * Configuração principal da aplicação
 * Define caminhos, mapeamento de URIs e outras configurações globais
 */

return [
    'path' => [
        'baseDir' => __DIR__ . '/..',
        'viewDir' => __DIR__ . '/../view',
        'publicDir' => __DIR__ . '/../public',
    ],
    
    // Mapeamento de URIs customizadas para nomes de rotas
    'pathMap' => [
        '/' => 'home',
        '/home' => 'home',
        '/login' => 'login',
        '/cadastrar' => 'cadastrar',
        '/carrinho' => 'carrinho',
        '/feedback' => 'feedback',
        '/admin' => 'admin',
        '/admin/feedbacks' => 'admin/feedbacks',
        '/admin/produtos' => 'admin/produtos',
        '/admin/usuarios' => 'admin/usuarios',
        // AJAX endpoints
        '/api/usuario' => 'api/usuario',
        '/api/produto' => 'api/produto',
        '/api/carrinho' => 'api/carrinho',
        '/api/feedback' => 'api/feedback',
        '/api/admin' => 'api/admin',
        '/api/logout' => 'api/logout',
        '/api/pedido-whatsapp' => 'api/pedido-whatsapp',
    ],
];
