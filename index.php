<?php
/*
|--------------------------------------------------------------------------
| REINO DAS CARTAS - Página principal
|--------------------------------------------------------------------------
| Este arquivo é responsável por:
| - Exibir todas as cartas
| - Aplicar filtros (nome e jogo)
| - Ordenar (preço e nome)
| - Paginar os resultados
| - Redirecionar para página de produto
|
| Fluxo:
| dados -> filtro -> ordenação -> paginação -> exibição
|
| Autor: Carlos Vinicius
| Data: 2026
*/
include "dados.php";
 // ----funções----

 /*
| Função: buscarCartas
| Filtra cartas por nome e jogo
| Retorna: array filtrado
*/
$cartasFiltradas = [];

  function buscarCartas($cartas, $busca, $jogo, ) {
    $resultado = [];
    foreach ($cartas as $carta) {

    $matchNome = ($busca == "" || strripos($carta["nome"], $busca) !== false);
    $matchJogo = ($jogo == "" || $carta["jogo"] == $jogo);

    if ($matchNome && $matchJogo) {
        $resultado[] = $carta;
    }
    }

    return $resultado;

 }

 // pagina 2 para acessar a compra

$id = isset($_GET["id"]) ? $_GET["id"] : 0;

/*
| Função: ordenarCartas
|Ordena cartas por preco e nome(A-Z)
| Retorna: array filtrado
*/

function ordenarCartas($cartas, $ordem) {

if ($ordem == "preco_menor") {
    usort($cartas, function($a, $b) {
         return $a["preco"] <=> $b["preco"];
    });
}
if ($ordem == "preco_maior") {
    usort($cartas, function($a, $b) {
        return $b["preco"] <=> $a["preco"];
    });
}
if ($ordem == "nome") {
    usort($cartas, function($a, $b) {
        return strcmp($a["nome"], $b["nome"]);
    });
}

return $cartas;

}

$busca = isset($_GET["busca"]) ? $_GET["busca"] : "";
$jogo = isset($_GET["jogo"]) ? $_GET["jogo"] : "";
$ordem = isset($_GET["ordem"]) ? $_GET["ordem"] : "";

$cartasFiltradas = buscarCartas($cartas, $busca, $jogo);

if ($ordem != "") {
    $cartasFiltradas = ordenarCartas($cartasFiltradas, $ordem);
}


 if ($busca == "" && $jogo == "" && $ordem == "") {
    shuffle($cartasFiltradas);
 }

// paginação 

$limite = 12;

 $pagina = isset($_GET["pagina"]) ? (int)$_GET["pagina"] : 1;

 $inicio = ($pagina - 1) * $limite;

 $cartasPagina = array_slice($cartasFiltradas, $inicio, $limite);

 $totalCartas = count($cartasFiltradas);
 $totalPaginas = ceil($totalCartas / $limite);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Reino das Cartas</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>🏰🃏 Reino das Cartas 🏰🃏</h1>

    <!-- FILTROS -->

    <div class="filtros">
        <form method="GET">

        <input type="text" name="busca" placeholder="Digite o nome de uma carta...">

        <select name="jogo">
            <option value="">Todos</option>
            <option value="Pokémon">Pokémon</option>
            <option value="Yu-Gi-Oh">Yu-Gi-Oh</option>
        </select>

        <select name="ordem">
            <option value="">Ordenar</option>
            <option value="preco_menor">Menor preço</option>
            <option value="preco_maior">Maior preço</option>
            <option value="nome">A-Z</option>
        </select>

        <button type="submit">🔍</button>
   </form>

    </div>
    <div class="catalogo">

        <?php foreach ($cartasPagina as $itens): ?>
            <!-- Pagina de compra -->
             <a href="produtos.php?id=<?php echo $itens['id']; ?>">

            <!-- CARD -->
             <div class="cards">
                <!-- IMAGEM + INFOS -->

                    <img src="<?php echo $itens["foto"]; ?>">

                    <?php if ($itens["quantidade"] == 0 ): ?>
                        <alert style="background-color: red; color: white;">Esgotado</alert>
                        <?php else: ?> 

                            <alert style="background-color: green; color: white;">Disponivel</alert>

                        <?php endif ?>

                    <h3>
                        <?php echo $itens["nome"]; ?>
                    </h3>

                    <h3 style="color: green;">
                        R$: <?php echo number_format($itens["preco"], 2, ",", "."); ?>
                    </h3>

                </div>
        </a>

        <?php endforeach; ?>
        </div>
<div class="paginacao">
    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <a class="<?php echo ($i == $pagina) ? 'ativo' : ''; ?>" href="?pagina=<?php echo $i; ?>&busca=<?php echo $busca; ?>&jogo=<?php echo $jogo; ?>">
            <?php echo $i; ?>
    </a>
    <?php endfor; ?>
</div>
</body>

</html>

<?php

 ?>