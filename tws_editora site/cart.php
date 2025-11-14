<?php
session_start();
require_once 'db.php';

// 🔒 Verifica login obrigatório
if (!isset($_SESSION['usuario_id'])) {
  header('Location: login.php?next=cart.php');
  exit;
}

require 'includes/header.php';

// 🛒 Inicializa carrinho
$cart = $_SESSION['cart'] ?? [];
$total = 0;

// ➖ Remover item completamente
if (isset($_GET['remove'])) {
  $key = $_GET['remove'];
  if (isset($_SESSION['cart'][$key])) {
    unset($_SESSION['cart'][$key]);
  }
  header('Location: cart.php');
  exit;
}

// ➖ Remover uma unidade
if (isset($_GET['remove_one'])) {
  $key = $_GET['remove_one'];
  if (isset($_SESSION['cart'][$key])) {
    $_SESSION['cart'][$key]['qtd']--;
    if ($_SESSION['cart'][$key]['qtd'] <= 0) {
      unset($_SESSION['cart'][$key]);
    }
  }
  header('Location: cart.php');
  exit;
}

// -------------------------------
// 💰 Frete e cupom
// -------------------------------
$frete = 12.00;
$prazo = rand(3, 10); // 3 a 10 dias úteis
$cupomAplicado = '';
$desconto = 0;

// Lista de cupons válidos (poderia vir do BD)
$cuponsValidos = [
  'BEMVINDO5' => 0.05,
  'DESCONTO10' => 0.10,
  'FRETEGRATIS' => 0.00,
  'PROMO15' => 0.15,
  'VIP20' => 0.20
];

// Verifica cupom enviado
if (isset($_POST['cupom']) && !empty($_POST['cupom'])) {
  $cupom = strtoupper(trim($_POST['cupom']));
  if (array_key_exists($cupom, $cuponsValidos)) {
    $cupomAplicado = $cupom;
    $desconto = $cuponsValidos[$cupom];
  } else {
    $cupomAplicado = 'INVALIDO';
  }
}

// 🎁 Cupom automático de primeira compra
if (!isset($_SESSION['jaComprou']) || $_SESSION['jaComprou'] === false) {
  $desconto = max($desconto, 0.05);
  $_SESSION['jaComprou'] = true;
  if (!$cupomAplicado) $cupomAplicado = 'PRIMEIRACOMPRA';
}
?>

<section style="max-width:900px;margin:60px auto;">
  <h1 style="text-align:center; margin-bottom: 20px; color: var(--azul);">Carrinho</h1>

  <?php if (empty($cart)): ?>
    <div style="text-align:center;">
      <p>Seu carrinho está vazio.</p>
      <a href="loja.php" class="cta" style="margin-top:15px; display:inline-block; padding:12px 24px; text-decoration:none;">
        Ir para Loja
      </a>
    </div>

  <?php else: ?>
    <div style="display:flex; flex-direction:column; gap:20px;">
      <?php foreach ($cart as $key => $item): 
        $subtotal = $item['preco'] * $item['qtd'];
        $total += $subtotal;
      ?>
      <div style="display:flex; align-items:center; background:var(--branco); padding:15px; border-radius:12px; gap:15px; box-shadow:0 8px 20px var(--sombra);">
        <img src="img/<?php echo htmlspecialchars($item['Imagem'] ?? 'placeholder.jpg'); ?>" alt="" style="width:100px; height:140px; object-fit:cover; border-radius:8px;">
        <div style="flex:1;">
          <h3 style="margin:0; color:var(--azul);"><?php echo htmlspecialchars($item['titulo']); ?></h3>
          <p style="margin:5px 0;">Opção: <?php echo htmlspecialchars($item['opcao']); ?></p>
          <p style="margin:5px 0;">Preço unitário: R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></p>
          <p style="margin:5px 0;">Quantidade: <?php echo (int)$item['qtd']; ?></p>
          <p style="margin:5px 0; font-weight:600;">Subtotal: R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></p>
        </div>
        <div style="display:flex; flex-direction:column; justify-content:center; gap:10px;">
          <a href="cart.php?remove_one=<?php echo urlencode($key); ?>" style="color:orange; font-weight:bold; text-decoration:none;">Remover 1</a>
          <a href="cart.php?remove=<?php echo urlencode($key); ?>" style="color:red; font-weight:bold; text-decoration:none;">Remover item</a>
        </div>
      </div>
      <?php endforeach; ?>

      <?php
      // Frete grátis acima de R$100
      if ($total >= 100) {
        $frete = 0;
      }

      $valorDesconto = $total * $desconto;
      $totalFinal = $total - $valorDesconto + $frete;
      ?>

      <div style="margin-top:20px; background:#f8f8f8; padding:15px; border-radius:10px;">
        <h3 style="color: var(--azul);">Calcular Frete</h3>
        <form method="post" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
          <input type="text" name="cep" placeholder="CEP" required style="padding:8px; border-radius:8px; border:1px solid #ccc;">
          <input type="text" name="cidade" placeholder="Cidade" required style="padding:8px; border-radius:8px; border:1px solid #ccc;">
          <input type="text" name="estado" placeholder="Estado" required style="padding:8px; border-radius:8px; border:1px solid #ccc;">
          <button type="submit" class="cta">Calcular</button>
        </form>

        <p style="margin-top:10px;">Frete: <?php echo $frete == 0 ? 'Grátis' : 'R$ ' . number_format($frete, 2, ',', '.'); ?></p>
        <p>Prazo estimado: <?php echo $prazo; ?> dias úteis</p>
      </div>

      <div style="margin-top:20px; background:#f8f8f8; padding:15px; border-radius:10px;">
        <h3 style="color: var(--azul);">Cupom de Desconto</h3>
        <form method="post" style="display:flex; gap:10px;">
          <input type="text" name="cupom" placeholder="Digite seu cupom" style="padding:8px; border-radius:8px; border:1px solid #ccc;">
          <button type="submit" class="cta">Aplicar</button>
        </form>
        <?php if ($cupomAplicado): ?>
          <p style="margin-top:10px;">
            <?php
              if ($cupomAplicado == 'INVALIDO') {
                echo '<span style="color:red;">Cupom inválido.</span>';
              } elseif ($cupomAplicado == 'PRIMEIRACOMPRA') {
                echo '<span style="color:green;">Cupom automático de primeira compra (5%) aplicado!</span>';
              } else {
                echo '<span style="color:green;">Cupom ' . htmlspecialchars($cupomAplicado) . ' aplicado!</span>';
              }
            ?>
          </p>
        <?php endif; ?>
      </div>

      <div style="text-align:right; margin-top:15px; font-size:18px; font-weight:600; color:var(--azul);">
        Subtotal: R$ <?php echo number_format($total, 2, ',', '.'); ?><br>
        Desconto: R$ <?php echo number_format($valorDesconto, 2, ',', '.'); ?><br>
        Frete: <?php echo $frete == 0 ? 'Grátis' : 'R$ ' . number_format($frete, 2, ',', '.'); ?><br>
        <hr>
        Total Final: R$ <?php echo number_format($totalFinal, 2, ',', '.'); ?>
      </div>

      <div style="display:flex; flex-wrap:wrap; justify-content:space-between; margin-top:20px; gap:10px;">
        <a href="loja.php" class="cta" style="text-decoration:none; padding:10px 20px;">Continuar comprando</a>
        <form action="pagamento.php" method="post" style="margin:0;">
          <input type="hidden" name="totalFinal" value="<?php echo htmlspecialchars($totalFinal); ?>">
          <button class="cta" type="submit">Finalizar compra</button>
        </form>
      </div>
    </div>
  <?php endif; ?>
</section>

<?php require 'includes/footer.php'; ?>
