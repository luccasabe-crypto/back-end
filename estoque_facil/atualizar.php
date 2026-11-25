<?php
include "config/conexao.php";
$id = $_POST["id"];
$nome = $_POST["nome"];
$categoria = $_POST["categoria"];
$preco = $_POST["preco"];
$qnt = $_POST["quantidade"];
$sql="UPDATE produtos SET nome='$nome', 
categoria='$categoria',
preco='$preco',
qtd='$qnt'
WHERE id=$id";
if($conexao->query($sql)){
    echo "<br>","Produto alterado com sucesso";
}else{
    echo "<br>","erro";
}
echo '<br><a href="lista.php">voltar</a>';