<?php
$id = '';
$resultado = [];

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $stmt = $pdo->prepare('select * from usuarios where id_usu=' . $id);
    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<form action="usuario/salvar_cadastro.php" method="post">
  <label for="nome">Nome</label>
  <input type="text" id="nome" name="nome" required placeholder="Digite o nome" value="<?php
  echo $resultado[0]['nome'] ?? ''; ?>">
  
  <label for="email">E-mail</label>
  <input type="email" id="email" name="email" required placeholder="Digite o email" value="<?php
  echo $resultado[0]['email'] ?? ''; ?>">
  
  <label for="senha">Senha</label>
  <input type="password" id="senha" name="senha" required placeholder="Digite a senha" value="<?php
  echo $resultado[0]['senha'] ?? ''; ?>">
  
  <label for="contato">Contato</label>
  <input type="text" id="contato" name="contato" required placeholder="Digite o telefone nome" value="<?php
  echo $resultado[0]['contato'] ?? ''; ?>">
  
  <input id="id" name="id" value="<?= $id ?>" />
  
  <input id="salvar" name="salvar" type="submit" value="Salvar">
</form>