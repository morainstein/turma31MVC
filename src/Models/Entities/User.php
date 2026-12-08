<?php

namespace Morainstein\Mvc\Models\Entities;

class User extends Entity
{
    protected string $tableName = 'users';

    private string $name;
    private string $email;
    private string $senha;

    public function __construct($id = null, $name, $email, $senha)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->senha = $senha;
    }

    public function getProperties() : array
    {
        return [
            '`id`' => $this->id(),
            '`name`' => $this->name,
            '`email`' => $this->email,
            '`password_hash`' => $this->senha
        ];
    }

    public function getTableName() : string
    {
        return $this->tableName;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getSenha()
    {
        return $this->senha;
    }

    public function getPasswordHash()
    {
        return password_hash($this->senha, PASSWORD_DEFAULT);
    }
}
