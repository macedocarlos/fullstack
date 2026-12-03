<form action="usuario/salvar_cadastro.php" method="post">
<label>Nome</label>
<input  type="text" id="nome" name="nome" required placeholder="Digite seu nome" >
<label>Email</label>
<input type="email" name="email" id="email" required placeholder="Digite seu e-mail">
<label>Senha</label>
<input type="password" name="senha" id="senha" required>
<label>Contato</label>
<input type="text" name="contato" required placeholder="Digite seu contato">
<input id="salvar" name="salvar" type="submit" value="Salvar">
</form>