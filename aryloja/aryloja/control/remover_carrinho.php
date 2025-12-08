<?php
if (!isset($_SESSION)) {
    session_start();
}

$index = $_POST['index'] ?? null;

if ($index !== null) {
    unset($_SESSION['carrinho'][$index]);
}


header('Location: /aryloja/public/carrinho.php');
exit;
