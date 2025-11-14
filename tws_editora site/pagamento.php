<?php
session_start();
require_once 'db.php';
require 'includes/header.php';

// Usuário precisa estar logado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php?next=pagamento.php');
    exit;
}

// Carrinho precisa ter itens
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    echo "<section style='text-align:center; margin-top:100px;'>
            <h2>Seu carrinho está vazio!</h2>
            <a href='loja.php' class='cta' style='margin-top:15px;'>Voltar à loja</a>
          </section>";
    require 'includes/footer.php';
    exit;
}

// Cálculo total
$total = 0;
foreach ($cart as $item) {
    $total += $item['preco'] * $item['qtd'];
}
?>

<style>
.payment-container {
  max-width: 550px;
  margin: 100px auto;
  background: var(--branco);
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 4px 15px var(--sombra);
  text-align: center;
}
.payment-container h1 {
  color: var(--azul);
  margin-bottom: 20px;
}
.payment-options form {
  margin: 10px 0;
}
.payment-options button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  color: white;
  font-size: 1.1rem;
  transition: .3s;
}
.payment-options button:hover { transform: scale(1.05); }
.btn-card { background: #007bff; }
.btn-pix { background: #28a745; }
.btn-boleto { background: #f1c40f; color: #000; }
</style>

<section class="payment-container">
  <h1>Escolha a forma de pagamento</h1>
  <p style="font-size:1.2rem; margin-bottom:15px;">Total: <b>R$ <?php echo number_format($total, 2, ',', '.'); ?></b></p>

  <div class="payment-options">
    <form action="processar_pagamento.php" method="POST">
      <input type="hidden" name="forma" value="Cartão de Crédito">
      <button class="btn-card">💳 Cartão de Crédito</button>
    </form>
    <form action="processar_pagamento.php" method="POST">
      <input type="hidden" name="forma" value="PIX">
      <button class="btn-pix">⚡ PIX</button>
    </form>
    <form action="processar_pagamento.php" method="POST">
      <input type="hidden" name="forma" value="Boleto">
      <button class="btn-boleto">📄 Boleto Bancário</button>
    </form>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
