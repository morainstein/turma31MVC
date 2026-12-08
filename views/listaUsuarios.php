<?php component('header', ['title' => 'Listagem de usuários']); ?>

<header>
  <h1>Listagem de usuários</h1>
</header>

<?php foreach($usuarios as $usuario): ?>
  <ul>
    <li><b>Usuário</b>: <?= $usuario['name'] ?>
    <b>Email</b>: <?= $usuario['email'] ?></li>
    <hr>
  </ul>
<?php endforeach; ?>

<?php component('footer'); ?>
