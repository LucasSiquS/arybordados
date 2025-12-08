
<?php
if (!isset($_SESSION)) {
    session_start();
}

// Inicializar carrinho se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Impedir acesso ao carrinho sem login
if (empty($_SESSION['usuario'])) {
    header('Location: /aryloja/public/login.php');
    exit;
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total += $item['preco'] * $item['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/aryloja/public/assets/css/index.css">
    <link rel="stylesheet" href="/aryloja/public/assets/css/carrinho.css">
    <title>Carrinho de Compras - Ary Bordados</title>
</head>
<body>
    <?php include __DIR__ . '/../view/helpers/header.php'; ?>

    <main class="carrinho-container">
        <h1>Seu Carrinho de Compras</h1>

        <?php if (count($_SESSION['carrinho']) > 0): ?>
            <?php foreach ($_SESSION['carrinho'] as $index => $item): ?>
                <div class="carrinho-item" data-index="<?php echo $index; ?>" data-preco="<?php echo $item['preco']; ?>" data-estoque="<?php echo $item['estoque'] ?? 999999; ?>">
                    <div class="carrinho-item-imagem">
                        <?php if (!empty($item['imagem'])): ?>
                            <img src="/aryloja/public/uploads/<?php echo $item['imagem']; ?>" alt="<?php echo htmlspecialchars($item['nome']); ?>">
                        <?php else: ?>
                            <div class="placeholder-imagem-carrinho">Sem imagem</div>
                        <?php endif; ?>
                    </div>

                    <div class="carrinho-item-info">
                        <div class="carrinho-item-nome"><?php echo htmlspecialchars($item['nome']); ?></div>
                        <div class="carrinho-item-preco">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?> cada</div>
                        <div class="carrinho-item-subtotal">
                            Subtotal: R$ <?php echo number_format($item['preco'] * $item['quantidade'], 2, ',', '.'); ?>
                        </div>
                        <div style="color: #666; font-size: 0.9em; margin-top: 0.5rem;">
                            Disponível em estoque: <?php echo $item['estoque'] ?? 'ilimitado'; ?>
                        </div>

                        <div class="carrinho-controles">
                            <div class="quantidade-controle">
                                <label for="quantidade_<?php echo $index; ?>">Quantidade:</label>
                                <input type="number" id="quantidade_<?php echo $index; ?>" value="<?php echo $item['quantidade']; ?>" min="1" max="<?php echo $item['estoque'] ?? 999999; ?>">
                            </div>
                            <button type="button" class="btn-atualizar" onclick="atualizarQuantidade('<?php echo $index; ?>', parseInt(document.getElementById('quantidade_<?php echo $index; ?>').value))">Atualizar</button>
                        </div>
                    </div>

                    <button type="button" class="btn-remover" onclick="removerDoCarrinho('<?php echo $index; ?>')">Remover</button>
                </div>
            <?php endforeach; ?>

            <div class="carrinho-total">
                <h2>Resumo do Pedido</h2>
                <div class="resumo-valores">
                    <div class="linha-resumo total-geral">
                        <span><strong>Total dos produtos:</strong></span>
                        <span><strong>R$ <?php echo number_format($total, 2, ',', '.'); ?></strong></span>
                    </div>
                </div>

                <div class="instrucoes-finalizacao">
                    <p>💳 <strong>Formas de pagamento aceitas:</strong> PIX, Cartão de Crédito/Débito ou Dinheiro</p>
                    <p>📦 <strong>Frete e prazo de entrega:</strong> Serão combinados diretamente no WhatsApp</p>
                    <p>🎁 <strong>Embalagem especial:</strong> Todos os produtos são entregues com cuidado e carinho</p>
                </div>

                <div class="acoes-carrinho">
                    <a href="/aryloja/index.php" class="btn-continuar">Continuar Comprando</a>
                    <button onclick="finalizarPedidoWhatsApp()" class="btn-finalizar">
                        <span class="whatsapp-icon">📱</span> Finalizar Pedido via WhatsApp
                    </button>
                </div>
            </div>
        <?php else: ?>
            <div class="carrinho-vazio">
                <h2>Seu carrinho está vazio</h2>
                <p>Que tal dar uma olhada nos nossos produtos?</p>
                <a href="/aryloja/index.php" class="btn-continuar" style="margin-top: 1rem;">Ver Produtos</a>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../view/helpers/footer.php'; ?>
</body>
</html>
<script src="/aryloja/public/assets/js/app.js"></script>
<script src="/aryloja/public/assets/js/carrinho.js"></script>

