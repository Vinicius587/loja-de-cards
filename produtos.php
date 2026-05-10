<?php
include "dados.php";

$id = isset($_GET["id"]) ? $_GET["id"] : 0;

// lógica (buscar carta)
$cartaSelecionada = null;

foreach ($cartas as $carta) {
    if ($carta["id"] == $id) {
        $cartaSelecionada = $carta;
        break;
    }
}

session_start();

if (isset($_POST["limpar"])) {
    unset($_SESSION["carrinho"]);
}

// Quando clicar no botão
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST["limpar"])) {

    $qtd = (int)$_POST["qtd"];

    $_SESSION["carrinho"][] = [
        "nome" => $cartaSelecionada["nome"],
        "preco" => $cartaSelecionada["preco"],
        "qtd" => $qtd
    ];

    header("Location: " . $_SERVER["REQUEST_URI"]);
    exit;
}
/*
| Função: calcularTotal
| Cacula o valor total dos produtos no carrinho
| Retorna: o resultado da soma
*/
function calcularTotal ($carrinho) {
    $total = 0;

    foreach ($carrinho as $item) {
        $total += $item["preco"] * $item["qtd"];
    }
    return $total;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <title><?php $cartaSelecionada["nome"]; ?> </title>
        <link rel="stylesheet" href="style2.css">
    </head>
    <body>

    <div class="carrinho">

    <h3>Carrinho</h3>

    <?php if (isset($_SESSION["carrinho"])): ?>
        <?php foreach ($_SESSION["carrinho"] as $item): ?>
            <p>
                <?php echo $item["nome"]; ?> 
                (<?php echo $item["qtd"]; ?>x)
            </p>
        <?php endforeach; ?>
        <h4> Total: R$ <?php
        echo number_format(calcularTotal($_SESSION["carrinho"]),2,",","."); ?>
        
    </h4>

        <!-- BOTÃO AQUI 👇 -->
        <form method="POST">
            <button name="limpar">Limpar carrinho</button>
        </form>
          <?php else: ?>

        <p>Seu carrinho está vazio</p>

    <?php endif; ?>

</div>
        <div class="produto">
            
        <img src="<?php echo $cartaSelecionada["foto"]; ?>">

        <h2><?php echo $cartaSelecionada["nome"]; ?></h2>

        <p>R$ <?php echo number_format($cartaSelecionada["preco"],2,",","."); ?></p>

        <form method="POST">
            <label>Quantidade:</label>
            <input type="number" name="qtd" value="1" min="1" max="<?php echo $cartaSelecionada['quantidade']; ?>">

            <button type="submit">Adicionar ao carrinho</button>
        </form>
        </div>
    </body>
</html>