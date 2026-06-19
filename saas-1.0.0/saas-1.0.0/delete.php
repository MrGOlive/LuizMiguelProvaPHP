<?php
if (!empty($_GET['id'])){
    require('conexao.php');
    $codigo = $_GET['id'];
    $sql = "select * from produtos where id=$codigo";
    $res = $pdo->query($sql);

    if ($res==True)
        {
        $sql2 = "delete from produtos where id=$codigo";
        $resultado = $pdo->query($sql2);
        
        }
    } header ("Location:lista.php");

    ?>