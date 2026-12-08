<?php

namespace Morainstein\Mvc\Controllers;

use Morainstein\Mvc\Models\Entities\User;
use Morainstein\Mvc\Models\Repositories\UserRepository;
use Ramsey\Uuid\Uuid;

class UsuarioController implements Controller
{

  public function index() {
    # Busca dos usuários no banco de dados

    $usuarios = UserRepository::all();

    # Visualização dos usuários

    view('listaUsuarios', ['usuarios' => $usuarios]);
  }

  public function formCreateUsuario() {

    view('formCreateUsuario');

  }

  public function show() {
    echo "Detalhes do usuário " . $_GET['id'] . "...";
  }

  public function store() {

    $id = Uuid::uuid4()->toString();

    $user = new User($id, $_POST['nome'], $_POST['email'], $_POST['senha']);

    UserRepository::create($user);

    header("Location: /users");
  }

  public function update() {
    echo "Atualizando o usuário " . $_GET['id'] . "...";
  }

  public function exemplo() {
  
    $id = Uuid::uuid4()->toString();

    $user = new User($id,'que não existe', 'quenao@existe.com', '123');

    $result = UserRepository::create($user);

    dd($result);


  }
}