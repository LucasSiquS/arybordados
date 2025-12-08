<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ary Bordados e Costuras Criativas</title>
    <?php
    // Calcula um base path robusto usado tanto em ambientes locais
    // quanto em deploys via GitHub/cPanel (subdiretórios ou DocumentRoot=/public)
    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
    // dirname('/index.php') => '/', dirname('/public/index.php') => '/public'
    $dir = rtrim(dirname($scriptName), "\\/");
    // Normaliza: dirname may return '.' on some setups
    if ($dir === '.' || $dir === '\\' || $dir === '') {
        $base = '';
    } else {
        $base = $dir;
    }
    // Ensure leading slash for non-empty base
    if ($base !== '' && strpos($base, '/') !== 0) {
        $base = '/' . ltrim($base, '/');
    }
    ?>
    <link rel="icon" href="<?php echo $base; ?>/assets/img/logoarybordados.jpeg?v=2">
    <link rel="stylesheet" href="<?php echo $base; ?>/assets/css/style.css">
    <?php
    if (!isset($_SESSION)) {
        session_start();
    }
    // Garantir que exista um CSRF token na sessão para formulários/AJAX
    if (empty($_SESSION['csrf_token'])) {
        try {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (Exception $e) {
            // fallback simples
            if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
        }
    }
    ?>
    <meta name="csrf-token" content="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
</head>
<body>

<!-- Navbar -->
<header class="navbar">
    <a href="<?php echo $base; ?>/index.php" class="navbar-brand">Ary Bordados e Costuras Criativas</a>
    <nav>
        <ul>
            <li><a href="<?php echo $base; ?>/index.php">Home</a></li>
            <li><a href="<?php echo $base; ?>/carrinho.php">Carrinho</a></li>
            <?php
            if (!isset($_SESSION)) {
                session_start();

                }
            if(isset($_SESSION['usuario'])):

                if(trim($_SESSION['usuario']['permissao']) === 'admin'): ?>
                    <li><a href="<?php echo $base; ?>/admin.php">Admin</a></li>
                <?php endif; ?>
                <li><span class="user-welcome">Olá, <?php echo htmlspecialchars(explode(' ', $_SESSION['usuario']['nome'])[0]); ?>!</span></li>
                    <li><a href="/app/routes/logout.php" class="btn-logout">Sair</a></li>
            <?php else: ?>
                    <li><a href="<?php echo $base; ?>/login.php" class="btn-login">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<?php
// Mostrar jumbotron apenas na index (não no login nem no carrinho)
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page === 'index.php'):
?>
<section class="jumbotron">
    <div class="jumbotron-text">
        <h2>Costuras criativas e bordados personalizados para você!</h2>
        <p>Explore nossa coleção e encontre peças únicas feitas com carinho.</p>
    </div>
    <img src="<?php echo $base; ?>/assets/img/logoarybordados.jpeg" alt="Logo Ary Bordados" class="jumbotron-img">
</section>
<?php else: ?>
<hr style="margin: 2rem 0;">
<?php endif; ?>