<?php

namespace Morainstein\Mvc\Models\Entities;

use Ramsey\Uuid\Uuid;

abstract class Entity
{
  public readonly string|null $id;

  protected string $tableName;

  abstract public function getProperties() : array;

  public function id() : string
  {
    return $this->id ?? Uuid::uuid4()->toString();
  }

  public function getId() : string
  {
    return $this->id;
  }

  public function getTableName() : string
  {
    return $this->tableName;
  }

}