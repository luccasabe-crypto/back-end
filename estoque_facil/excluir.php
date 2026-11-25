<?php

include "config/conexao.php";

$id= $_GET["id"];

$sql = "DELETE FROM produtos
            WHERE id = $id";

if($conexao->query($sql)){
    echo "✅ Produto excluido com sucesso";
}
else{
    echo "❌ Erro ao excluir";
}
echo "<br> <a href='lista.php'>Voltar</a>";