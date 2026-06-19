<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista de Produtos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<?php

include("conexao.php");

echo "<h2>Lista de Produtos</h2>";
echo "<hr>";

$sql = "SELECT * FROM produtos";
$res = $pdo->query($sql);

if ($res->rowCount() > 0) {

    echo "<table class='table table-dark table-hover'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>Nome</th>";
    echo "<th>Tipo</th>";
    echo "<th>Quantidade</th>";
    echo "<th>Categoria</th>";
    echo "<th>Data Cadastro</th>";
    echo "<th>Ações</th>";
    echo "</tr>";
    echo "</thead>";

    echo "<tbody>";

    while ($row = $res->fetch(PDO::FETCH_OBJ)) {

        echo "<tr>";

        echo "<td>{$row->id}</td>";
        echo "<td>{$row->nome}</td>";
        echo "<td>{$row->tipo}</td>";
        echo "<td>{$row->qtde}</td>";
        echo "<td>{$row->cat}</td>";
        echo "<td>{$row->data}</td>";

        echo "<td>

            <button class='btn btn-primary btn-sm'
            onclick=\"location.href='atualizar.php?id={$row->id}'\">
            Atualizar
            </button>

            <button class='btn btn-danger btn-sm'
            onclick=\"if(confirm('Tem certeza que deseja excluir este registro?')){
                location.href='delete.php?id={$row->id}'
            }\">
            Excluir
            </button>

        </td>";

        echo "</tr>";
    }

    echo "</tbody>";
    echo "</table>";

} else {

    echo "<div class='alert alert-warning'>";
    echo "Nenhum produto encontrado!";
    echo "</div>";
}

?>

<a href="cadastro.php" class="btn btn-success">
    Novo Produto
</a>

<a href="painel.php" class="btn btn-warning">
    Voltar ao menu 
</a>

<a href="gerar_pdf.php" class="btn btn-success">
    gerar pdf 
</a>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
