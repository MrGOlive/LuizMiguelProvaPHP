<?php

require('conexao.php');
$nome = $_POST['nome'];
$tipo = $_POST['tipo'];
$qtde = $_POST['qtde'];
$cat = $_POST['categoria'];
$data = $_POST['data_cadastro'];
$sql = "insert into produtos values(null,'{$nome}','{$tipo}','{$qtde}','{$cat}','{$data}')";
$resp = $pdo->query($sql);
if ($resp == true){
    print"<script> alert('Cadastro efetuado com sucesso!')</script>";
    print"<script> location.href='lista.php';</script>";
}else{
    print"<script> alert('ERRO!!')</script>";
    print"<script> location.href='cadastrar_produto.html';</script>";
}