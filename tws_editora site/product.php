<?php
session_start();
require_once 'db.php';
require 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Busca o livro pelo ID
$stmt = $pdo->prepare("SELECT * FROM Livros WHERE IdLivros = ?");
$stmt->execute([$id]);
$livro = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    echo "<p style='text-align:center; margin-top:50px;'>Livro não encontrado.</p>";
    require 'includes/footer.php';
    exit;
}

// Adicionar ao carrinho
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['usuario_id'])) {
        header('Location: login.php?next=product.php?id=' . $id);
        exit;
    }

    $opcao = $_POST['opcao'] ?? 'fisico';
    $qtd = max(1, (int)($_POST['quantidade'] ?? 1));
    $qtd = min($qtd, $livro['Estoque_Liv']); // evita comprar mais que o estoque

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    $key = $id . '_' . $opcao;

    if (isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key]['qtd'] = min($_SESSION['cart'][$key]['qtd'] + $qtd, $livro['Estoque_Liv']);
    } else {
        $_SESSION['cart'][$key] = [
            'IdLivros' => $id,
            'titulo' => $livro['Titulo_Liv'],
            'opcao' => $opcao,
            'qtd' => $qtd,
            'preco' => $livro['Preco_Liv'],
            'Imagem' => $livro['ImagemPrincipal'] ?? 'placeholder.jpg'
        ];
    }

    header('Location: cart.php');
    exit;
}
?>

<section style="max-width:900px; margin:60px auto; display:flex; flex-direction:column; gap:20px;">
    <h1 style="color: var(--azul); margin-bottom:10px;"><?php echo htmlspecialchars($livro['Titulo_Liv']); ?></h1>
    <h3 style="color:#555; font-weight:500;">Autor(a): 
    <?php
        $autorStmt = $pdo->prepare("
            SELECT A.Nome_Aut
            FROM Autores A
            JOIN Autores_Has_Livros AL ON A.IdAutores = AL.IdAutores
            WHERE AL.IdLivros = ?
        ");
        $autorStmt->execute([$id]);
        $autor = $autorStmt->fetchColumn();
        echo htmlspecialchars($autor ?? 'Autor desconhecido');
    ?>
    </h3>

    <div style="display:flex; gap:20px; flex-wrap:wrap;">
        <!-- GALERIA DE IMAGENS -->
        <div style="position:relative; width:260px; overflow:hidden; border-radius:8px;">
            <div class="slider" style="display:flex; transition:transform 0.5s ease;">
                <?php
                    $imagens = [];
                    if(!empty($livro['ImagemPrincipal'])) $imagens[] = $livro['ImagemPrincipal'];
                    if(!empty($livro['Imagem2'])) $imagens[] = $livro['Imagem2'];
                    if(!empty($livro['Imagem3'])) $imagens[] = $livro['Imagem3'];

                    foreach($imagens as $img){
                        echo '<img src="img/' . htmlspecialchars($img) . '" style="width:260px; border-radius:8px;">';
                    }
                ?>
            </div>
        </div>

        <div style="flex:1; display:flex; flex-direction:column; gap:10px;">
            <p><strong>Preço:</strong> R$ <?php echo number_format($livro['Preco_Liv'], 2, ',', '.'); ?></p>
            <p><strong>Estoque:</strong> <?php echo (int)$livro['Estoque_Liv']; ?></p>

            <p><strong>Descrição:</strong> 
                <?php echo htmlspecialchars($livro['Descricao'] ?? 'Um clássico imperdível da literatura.'); ?>
            </p>

            <?php if ($livro['Estoque_Liv'] == 0): ?>
                <p style="color:red; font-weight:bold;">Produto esgotado</p>
            <?php else: ?>
                <form method="post" style="display:flex; flex-direction:column; gap:10px;">
                    <label>Versão</label>
                    <select name="opcao" class="input">
                        <?php if ($livro['Formato'] === 'fisico' || $livro['Formato'] === 'ambos'): ?>
                            <option value="fisico">Físico</option>
                        <?php endif; ?>
                        <?php if ($livro['Formato'] === 'ebook' || $livro['Formato'] === 'ambos'): ?>
                            <option value="ebook">E-book</option>
                        <?php endif; ?>
                    </select>

                    <label>Quantidade</label>
                    <input class="input" type="number" name="quantidade" value="1" min="1" max="<?php echo (int)$livro['Estoque_Liv']; ?>">

                    <button class="cta" type="submit" style="width:150px;">Adicionar ao carrinho</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
// ======== SLIDER AUTOMÁTICO ========
const slider = document.querySelector('.slider');
const totalImgs = slider.children.length;
let index = 0;
setInterval(() => {
    index = (index + 1) % totalImgs; // pega o total de imagens dinamicamente
    slider.style.transform = `translateX(-${index * 260}px)`;
}, 3000);
</script>

<?php require 'includes/footer.php'; ?>
