<?php component('header', ['title' => 'Cria usuário']); ?>

<header>
  <h1>Criação de usuário</h1>
</header>

<form action="/user" method="POST">
  <label for="nome">Nome:</label>
  <input type="text" name="nome" id="nome" required>

  <label for="email">Email:</label>
  <input type="email" name="email" id="email" required>

  <label for="senha">Senha:</label>
  <input type="password" name="senha" id="senha" required>

  <button type="submit">Criar usuário</button>
</form>

<?php component('footer'); ?>
