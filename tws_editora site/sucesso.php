<?php
session_start();
require 'includes/header.php';
?>

<section style="max-width:600px;margin:100px auto;text-align:center;">
  <h1 style="color:var(--azul);">✅ Pagamento Concluído!</h1>
  <p style="margin:15px 0;">Sua compra foi processada com sucesso.</p>
  <a href="loja.php" class="cta" style="padding:10px 20px;">Voltar à Loja</a>
</section>

<?php require 'includes/footer.php'; ?>
