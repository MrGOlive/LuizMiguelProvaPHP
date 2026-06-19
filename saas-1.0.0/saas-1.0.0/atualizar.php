<?php
if(!empty($_GET['id']))
   { 
    include('conexao.php');
$codigo = $_GET['id'];
$sql = "select * from produtos where id=$codigo";
$res = $pdo->query($sql);
if($res == true){
while($row = $res->fetch(PDO::FETCH_ASSOC))
{
    $nome = $row['nome'];
    $tipo = $row['tipo'];
    $qtde = $row['qtde'];
    $cat = $row['cat'];
    $data = $row['data'];
}
}else{
    print "<script>alert('Registro nao localizado');</script>";
}}
?> 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<body>
    <div class="container">
<h2>Atualizar Produto</h2>
<br><br>
<form class="row g-3" action="update.php" method="post">
    <div class="col-md-6">
    <label for="nome" class="form-label">Nome</label>
    <input type="text" class="form-control" name="nome" value="<?php echo $nome ?>" >
  </div>

  <div class="col-12">
    <label for="inputAddress" class="form-label">tipo</label>
    <input type="text" class="form-control" name="tipo" value="<?php echo $tipo ?>">
  </div>

  <div class="col-md-6">
    <label for="inputCity" class="form-label">Quantidade</label>
    <input type="text" class="form-control" name="qtde" value="<?php echo $qtde ?>">
  </div>
 
  <div class="col-md-4">
    <label for="inputState" class="form-label">Categoria</label>
    <select id="inputState" class="form-select" name="categoria" value="<?php echo $cat ?>">
       <option selected>Selecione Categoria</option>
      <option>Alimenticio</option>
      <option>Enlatados</option>
      <option>Cereais</option>
    </select>
  </div>
     <div class="col-md-6">
    <label for="inputCity" class="form-label">Data de Cadastro</label>
    <input type="date" class="form-control" name="data_cadastro" value="<?php echo $data ?>">
  </div>
  <div class="col-12">
    <button type="reset" class="btn btn-danger">Limpar</button>
    <button type="submit" class="btn btn-primary" name='update' >Atualizar</button>
    <input type="hidden" name="id" value="<?php echo $codigo ?>">
  </div>
</form>
    </div>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>   
</body>
</html>