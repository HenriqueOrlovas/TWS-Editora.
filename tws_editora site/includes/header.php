  <?php
  if (session_status() === PHP_SESSION_NONE) session_start();
  ?>
  <!doctype html>
  <html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <title>TWS Editora</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
  <header class="header">
    <div class="logo-container">
      <div class="logo" onclick="location.href='home.php'">
        <img src="img/slogan Tws.jpg" alt="TWS Logo">
        <span class="brand">TWS EDITORA</span>
      </div>
      <nav class="nav">
        <a href="home.php">Sobre nós</a>
        <a href="servicos.php">Serviços</a>
        <a href="blog.php">Blog TWS</a>
        <a href="loja.php">Loja</a>
        <a href="trabalhe.php">Trabalhe conosco</a>
        <a href="faleconosco.php">Fale Conosco</a>
      </nav>
    </div>

<div class="right-menu" style="display: flex; align-items: center; gap: 15px;">
  <a href="cart.php" class="icon-link" style="display: flex; align-items: center;">
    <img src="img/cart-icon.png" alt="Carrinho" style="width: 30px; height: 30px; filter: brightness(0) invert(1);">
  </a>

  <?php if(isset($_SESSION['usuario_id'])): ?>
    <a href="account.php" class="icon-link" style="display: flex; align-items: center;">
      <img src="img/user-icon.png" alt="Conta" style="width: 30px; height: 30px; filter: brightness(0) invert(1);">
    </a>
  <?php else: ?>
    <a href="login.php" class="icon-link" style="display: flex; align-items: center;">
      <img src="img/user-icon.png" alt="Entrar" style="width: 30px; height: 30px; filter: brightness(0) invert(1);">
    </a>
  <?php endif; ?>
</div>



    <button class="menu-toggle" id="menuToggle">☰</button>
  </header>

  <script>
    const menuToggle = document.getElementById('menuToggle');
    const nav = document.querySelector('.nav');
    menuToggle.addEventListener('click', () => nav.classList.toggle('ativa'));
  </script>
