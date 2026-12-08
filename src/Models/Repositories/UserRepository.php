<?php

namespace Morainstein\Mvc\Models\Repositories;

use Morainstein\Mvc\DatabaseHandler\DB;
use Morainstein\Mvc\Models\Entities\User;

class UserRepository extends Repository
{

  static public function all() : ?array
  {
    $stmt = DB::getPDO()->prepare("SELECT * FROM users");
    $stmt->execute();
    $usuarios = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    foreach ($usuarios as &$usuario) {
      $usuario = new User(
        $usuario['id'],
        $usuario['name'],
        $usuario['email'],
        $usuario['password_hash']
      );
    }

    /**
     * @var User[] $usuarios
     */

    return $usuarios;
  }

}