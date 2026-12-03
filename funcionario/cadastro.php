<form action="usuario/salvar_cadastro.php" method="post">
  <label for="nome">Nome</label>
  <input type="text" id="nome" name="nome" placeholder="Digite o nome" required>
  
  <label for="email">E-mail</label>
  <input type="email" id="email" name="email" placeholder="Digite o email" required>
  
  <label for="senha">Senha</label>
  <input type="password" id="senha" name="senha" placeholder="Digite a senha" required>
  
  <label for="contato">Contato</label>
  <input type="text" id="contato" name="contato" placeholder="Digite o telefone nome" required>
  
  <input id="salvar" name="salvar" type="submit" value="Salvar">
</form>