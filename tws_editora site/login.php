<?php
session_start();
require_once 'db.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_usuario = trim($_POST['nome_usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome_usuario && $senha) {
        // Corrigido os nomes das colunas
        $stmt = $pdo->prepare("SELECT * FROM Usuarios WHERE Nome_Usu = ?");
        $stmt->execute([$nome_usuario]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($senha, $user['Senha_Usu'])) {
            $_SESSION['usuario_id'] = $user['IdUsuarios'];
            $_SESSION['usuario_nome'] = $user['Nome_Usu'];
            $_SESSION['usuario_tipo'] = $user['Tipo'] ?? 'user';

            // Redireciona para página desejada ou home.php
            $next = $_GET['next'] ?? 'home.php';
            header("Location: $next");
            exit;
        } else {
            $erro = 'Usuário ou senha inválidos.';
        }
    } else {
        $erro = 'Preencha todos os campos.';
    }
}

require 'includes/header.php';
?>

<section class="container" style="margin-top: 60px; max-width: 420px; text-align: center;">
    <h1 style="color: var(--azul); margin-bottom: 20px;">Login</h1>

    <?php if ($erro): ?>
        <p style="color: red; font-weight: 600; margin-bottom: 15px;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="post">
        <input class="input" name="nome_usuario" placeholder="Usuário" value="<?= htmlspecialchars($_POST['nome_usuario'] ?? '') ?>" required>
        <input class="input" name="senha" placeholder="Senha" type="password" required>
        <button class="cta" type="submit" style="width: 100%;">Entrar</button>
    </form>

    <div style="margin-top: 20px;">
        <p style="margin-bottom: 8px;">Não tem conta?</p>
        <button class="cta" style="width: 100%;" onclick="location.href='cadastro.php'">Cadastre-se</button>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
