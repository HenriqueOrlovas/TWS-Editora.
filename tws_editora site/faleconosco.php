<?php
session_start();

$sucesso = '';
$erro = '';

// Se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? 'Contato via site');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if (!$nome || !$email || !$mensagem) {
        $erro = 'Preencha todos os campos.';
    } else {
        // Registra no arquivo de log
        $log = date('Y-m-d H:i:s') 
               . " | user:" . ($_SESSION['usuario_id'] ?? 'Não logado') 
               . " | nome: $nome | email: $email | assunto: $assunto | mensagem: $mensagem" 
               . PHP_EOL;

        file_put_contents(__DIR__ . '/contatos_log.txt', $log, FILE_APPEND);

        $sucesso = 'Mensagem registrada com sucesso!';
    }
}

require 'includes/header.php';
?>

<section style="display:flex; justify-content:center; margin-top:80px;">
    <div style="background: var(--branco); padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px var(--sombra); width:100%; max-width:500px; text-align:center;">
        <h1 style="color: var(--azul); margin-bottom: 20px;">Fale Conosco</h1>

        <?php if ($sucesso): ?>
            <p style="color: green; font-weight: 600; margin-bottom: 15px;"><?php echo htmlspecialchars($sucesso); ?></p>
        <?php endif; ?>
        <?php if ($erro): ?>
            <p style="color: red; font-weight: 600; margin-bottom: 15px;"><?php echo htmlspecialchars($erro); ?></p>
        <?php endif; ?>

        <form method="post" style="display:flex; flex-direction:column; gap:12px; text-align:left;">
            <input class="input" name="nome" placeholder="Seu nome" value="<?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? ''); ?>" required>
            <input class="input" name="email" placeholder="Seu email" required>
            <input class="input" name="assunto" placeholder="Assunto">
            <textarea class="input" name="mensagem" placeholder="Mensagem" rows="6" required></textarea>
            <button class="cta" type="submit" style="width:100%;">Enviar</button>
        </form>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
