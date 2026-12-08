<?php

namespace Morainstein\Mvc\Controllers;

use Morainstein\Mvc\Models\Entities\Automovel;
use Morainstein\Mvc\Models\Repositories\AutomovelRepository;
use Ramsey\Uuid\Uuid;

class AutomovelController implements Controller
{

  public function index() {
    echo "Lista de automóveis...";
  }

  public function show() {
    echo "Detalhes do automóvel {$_GET['id']}...";
  }

  public function store() {
    echo "Criando um novo automóvel...";
  }

  public function delete() {
    echo "Deletando o automóvel {$_GET['id']}...";
  }

  public function exemplo() {

    $id = Uuid::uuid4()->toString();

    $automovel = new Automovel($id, 'Dolphin', 'BYD', 'ABC-123', 'Prata', 'ALUGADO');

    $result = AutomovelRepository::create($automovel);

    dd($result);
  }
}