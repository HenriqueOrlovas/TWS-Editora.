<?php
session_start();
require_once 'db.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $nome_usuario = trim($_POST['nome_usuario'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (!$nome || !$nome_usuario || !$email || !$senha) {
        $erro = 'Preencha todos os campos.';
    } else {
        // Verifica se já existe o usuário ou email
        $stmt = $pdo->prepare("SELECT IdUsuarios FROM Usuarios WHERE Nome_Usu = ? OR Email_Usu = ?");
        $stmt->execute([$nome_usuario, $email]);

        if ($stmt->fetch()) {
            $erro = 'Usuário ou e-mail já cadastrado.';
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $pdo->beginTransaction();
            try {
                // Inserir na tabela Usuarios (removido Tipo)
                $s1 = $pdo->prepare("INSERT INTO Usuarios (Nome_Usu, Senha_Usu, Email_Usu) VALUES (?, ?, ?)");
                $s1->execute([$nome_usuario, $hash, $email]);
                $id_usuario = $pdo->lastInsertId();

                // Inserir na tabela Clientes
                $s2 = $pdo->prepare("INSERT INTO Clientes (Nome_Cli, Telefone_Cli, Email_Cli, IdUsuarios) VALUES (?, ?, ?, ?)");
                $s2->execute([$nome, $telefone, $email, $id_usuario]);

                $pdo->commit();
                header('Location: login.php');
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $erro = 'Erro ao criar conta: ' . $e->getMessage();
            }
        }
    }
}

require 'includes/header.php';
?>

<section class="container" style="max-width: 420px; text-align: center; margin-top: 80px;">
    <div style="background: var(--branco); padding: 30px; border-radius: 12px; box-shadow: 0 8px 20px var(--sombra);">
        <h1 style="color: var(--azul); margin-bottom: 20px;">Cadastro</h1>

        <?php if ($erro): ?>
            <p style="color: red; font-weight: 600; margin-bottom: 15px;"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <form method="post">
            <input class="input" name="nome" placeholder="Nome completo" required>
            <input class="input" name="nome_usuario" placeholder="Usuário / login" required>
            <input class="input" name="email" placeholder="E-mail" type="email" required>
            <input class="input" name="telefone" placeholder="Telefone">
            <input class="input" name="senha" placeholder="Senha" type="password" required>
            <button class="cta" type="submit" style="width: 100%; margin-top: 10px;">Criar conta</button>
        </form>

        <div style="margin-top: 20px;">
            <p style="margin-bottom: 8px;">Já tem conta?</p>
            <button class="cta" style="width: 100%;" onclick="location.href='login.php'">Entrar</button>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
