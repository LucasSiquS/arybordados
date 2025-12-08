<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Teste 1: Session\n";
if (!isset($_SESSION)) {
    session_start();
}
echo "OK\n";

echo "Teste 2: Include UsuarioController\n";
try {
    require_once __DIR__ . '/../controllers/usuario_controller.php';
    echo "OK\n";
} catch (Throwable $e) {
    echo "ERRO: " . $e->getMessage() . "\n";
    echo $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "Teste 3: Instanciar controller\n";
try {
    $controller = new UsuarioController();
    echo "OK\n";
} catch (Throwable $e) {
    echo "ERRO: " . $e->getMessage() . "\n";
}
?>
