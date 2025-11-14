<?php
session_start();
require 'includes/header.php';

$sucesso = '';
$erro = '';

// Processa envio de currículo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if (!$nome || !$email || !$mensagem) {
        $erro = 'Preencha todos os campos.';
    } else {
        // Registra no arquivo de log
        $log = date('Y-m-d H:i:s') 
               . " | user:" . ($_SESSION['usuario_id'] ?? 'Não logado') 
               . " | nome: $nome | email: $email | mensagem: $mensagem" 
               . PHP_EOL;

        file_put_contents(__DIR__ . '/curriculos_log.txt', $log, FILE_APPEND);

        $sucesso = 'Currículo registrado com sucesso!';
    }
}
?>

<section class="container" style="max-width: 600px; margin: 120px auto 60px; text-align: center;">
    <div class="card" style="padding: 30px; background: var(--branco); border-radius: 12px; box-shadow: 0 8px 20px var(--sombra);">
        <h1 style="color: var(--azul); margin-bottom: 20px;">Trabalhe Conosco</h1>
        <p style="margin-bottom: 20px;">Envie seu currículo para <strong>twsdomingos@gmail.com</strong> ou use o formulário abaixo.</p>

        <?php if ($sucesso): ?>
            <p style="color: green; font-weight: 600; margin-bottom: 15px;"><?php echo htmlspecialchars($sucesso); ?></p>
        <?php endif; ?>
        <?php if ($erro): ?>
            <p style="color: red; font-weight: 600; margin-bottom: 15px;"><?php echo htmlspecialchars($erro); ?></p>
        <?php endif; ?>

        <form method="post" style="text-align: center; display:flex; flex-direction:column; gap:12px;">
            <input class="input" name="nome" placeholder="Seu nome" value="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? ''); ?>" required>
            <input class="input" name="email" placeholder="Seu e-mail" type="email" required>
            <textarea class="input" name="mensagem" placeholder="Fale sobre você" rows="5" required></textarea>
            <button class="cta" type="submit" style="width: 100%;">Enviar</button>
        </form>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
