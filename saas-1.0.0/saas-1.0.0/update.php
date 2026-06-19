<?php
require ('conexao.php');
if (isset($_POST['update']))
{
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $tipo = $_POST['tipo'];
    $qtde = $_POST['qtde'];
    $cat = $_POST['categoria'];
    $data = $_POST['data_cadastro'];
    $sql = "update produtos set nome='$nome',tipo='$tipo',
    qtde='$qtde',cat='$cat',data='$data' where id='$id'";
    $res = $pdo->query($sql);
} header('Location:lista.php');
