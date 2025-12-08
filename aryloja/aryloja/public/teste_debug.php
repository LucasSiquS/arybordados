<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/plain');

echo "=== TESTE DE CARREGAMENTO ===\n\n";

echo "1. Verificando includes...\n";
$files = [
    __DIR__ . '/../config/Database.php',
    __DIR__ . '/../app/controllers/usuario_controller.php',
    __DIR__ . '/../app/models/Usuario.php',
];

foreach ($files as $file) {
    echo "  - " . basename($file) . ": ";
    if (file_exists($file)) {
        echo "EXISTS ";
        if (is_readable($file)) {
            echo "READABLE\n";
        } else {
            echo "NOT READABLE\n";
        }
    } else {
        echo "NOT FOUND\n";
    }
}

echo "\n2. Iniciando session...\n";
if (!isset($_SESSION)) {
    session_start();
}
echo "  - OK\n";

echo "\n3. Incluindo UsuarioController...\n";
try {
    require_once __DIR__ . '/../app/controllers/usuario_controller.php';
    echo "  - OK\n";
} catch (Throwable $e) {
    echo "  - ERRO: " . $e->getMessage() . "\n";
    echo "  - Arquivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "  - Trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n4. Criando instância de UsuarioController...\n";
try {
    $controller = new UsuarioController();
    echo "  - OK\n";
} catch (Throwable $e) {
    echo "  - ERRO: " . $e->getMessage() . "\n";
    echo "  - Arquivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "  - Trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n=== FIM DO TESTE ===\n";
?>
