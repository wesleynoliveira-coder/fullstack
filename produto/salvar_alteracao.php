<?php
include "../conexao.php";

if(isset($_POST["salvar"])){
    $nome=$_POST["nome"];
    $email=$_POST["email"];
    $senha=$_POST["senha"];
    $contato=$_POST["contato"];
    $i=0;
    $id=$_POST["id"];

    if(strlen($nome) < 3){
        echo "Digite um nome válido";
        $i++;
    }else if($email==""){
        echo "Digite um e-mail válido";
        $i++;
    }else if($contato==""){
        echo "Digite um contato válido";
        $i++;
    }else if(strlen($senha) < 8){
        echo "Digite uma senha com mais de 8 caracteres válido";
        $i++;

    } else{
        $sql="UPDATE USUARIOS SET 
        nome=?,
        email=?, 
        senha=?,
        contato=? WHERE id_usu=?";
        $stmt = $pdo->prepare($sql);
        $dados=[$nome, $email, $senha, $contato, $id];
        $stmt->execute($dados);
        if($stmt){
            echo"Dados salvos com sucesso!";
            header("Refresh: 5; url=../dashboard.php?pagina=1");
        }
    }
    if($i>0){
        echo "
            <button onclick='window.history.back()'>
            Retornar
            </button>
            ";
    }
}
?>