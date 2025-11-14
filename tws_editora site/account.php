<?php
session_start();
if(!isset($_SESSION['usuario_id'])) {
  header('Location: login.php');
  exit;
}
require_once 'db.php';

// Ajuste das colunas conforme seu banco
$stmt = $pdo->prepare("
    SELECT u.*, c.* 
    FROM Usuarios u 
    LEFT JOIN Clientes c ON u.IdUsuarios = c.IdUsuarios 
    WHERE u.IdUsuarios = ?
");
$stmt->execute([$_SESSION['usuario_id']]);
$dados = $stmt->fetch(PDO::FETCH_ASSOC);

require 'includes/header.php';
?>

<section style="max-width: 500px; margin: 100px auto 40px;">
  <div style="background: var(--branco); padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px var(--sombra); text-align: center;">
    <h1 style="color: var(--azul); margin-bottom: 20px;">Sua Conta</h1>
    
    <p><strong>Usuário:</strong> <?= htmlspecialchars($dados['Nome_Usu'] ?? '') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($dados['Email_Usu'] ?? '') ?></p>
    <p><strong>Nome:</strong> <?= htmlspecialchars($dados['Nome_Cli'] ?? '') ?></p>
    <p><strong>Telefone:</strong> <?= htmlspecialchars($dados['Telefone_Cli'] ?? '') ?></p>
    
    <a class="cta" href="loja.php" style="margin-top:20px; display:inline-block;">Voltar à Loja</a>
    <br>
    <a href="logout.php" class="cta" style="margin-top:15px; display:inline-block; background:red; color:white; padding:10px 20px; border-radius:8px; text-decoration:none;">
        Sair da Conta
    </a>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
