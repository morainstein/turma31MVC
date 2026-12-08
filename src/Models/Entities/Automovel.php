<?php

namespace Morainstein\Mvc\Models\Entities;

class Automovel extends Entity
{
    protected string $tableName = 'automoveis';

    private string $modelo;
    private string $marca;
    private string $plaque;
    private string $cor;
    private string $status;

    public function __construct($id, $modelo, $marca, $plaque, $cor, $status)
    {
        $this->id = $id;
        $this->modelo = $modelo;
        $this->marca = $marca;
        $this->plaque = $plaque;
        $this->cor = $cor;
        $this->status = $status;
    }

    public function getProperties() : array
    {
        return [
            '`id`' => $this->id(),
            '`modelo`' => $this->modelo,
            '`marca`' => $this->marca,
            '`plaque`' => $this->plaque,
            '`cor`' => $this->cor,
            '`status`' => $this->status
        ];
    }

}