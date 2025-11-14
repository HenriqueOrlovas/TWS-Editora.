<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['cart'])) {
    header('Location: loja.php');
    exit;
}

$usuario = $_SESSION['usuario_id'];
$forma = $_POST['forma'] ?? 'Indefinido';
$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['preco'] * $item['qtd'];
}

// Aqui poderíamos registrar o pedido em uma tabela futura.
// Por enquanto, apenas simulamos o pagamento.
unset($_SESSION['cart']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Processando Pagamento...</title>
<style>
body {
  font-family: Arial;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  background: #f4f4f4;
}
.container {
  text-align: center;
  background: white;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.loader span {
  display: inline-block;
  width: 12px;
  height: 12px;
  background: #0096D6;
  border-radius: 50%;
  margin: 0 4px;
  animation: bounce 0.8s infinite alternate;
}
@keyframes bounce { to { transform: translateY(-10px); } }
</style>
</head>
<body>
  <div class="container">
    <h2>Processando pagamento via <?php echo htmlspecialchars($forma); ?>...</h2>
    <div class="loader"><span></span><span></span><span></span></div>
  </div>
  <script>
    setTimeout(() => {
      window.location.href = "sucesso.php";
    }, 3000);
  </script>
</body>
</html>
