<?php

if(isset($_GET["id"])){
$id=$_GET["id"];}
$stmt = $pdo->prepare('delete from usuarios where id_usu='.$id);
if($stmt->execute()){
    echo "Registro apagado com sucesso!";
}else{
    echo "Houve um erro";
}

?>