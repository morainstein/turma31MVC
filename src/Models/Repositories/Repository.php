<?php

namespace Morainstein\Mvc\Models\Repositories;

use Morainstein\Mvc\DatabaseHandler\DB;
use Morainstein\Mvc\Models\Entities\Entity;

abstract class Repository
{
    static public function create(Entity $entity) : bool
    { 
        $properties = $entity->getProperties();
            
        $columns = implode(", ", array_keys($properties));
        $placeholders = implode(", ", array_map(fn($key) => "?", array_keys($properties)));
        
        $tableName = $entity->getTableName();

        $sql ="INSERT INTO $tableName ($columns) VALUES ($placeholders)";

        $stmt = DB::getPDO()->prepare($sql);
        $i = 1;

        foreach ($properties as $value) {
            $stmt->bindValue($i, $value);
            $i++;
        }

        return $stmt->execute();

    }

    // static public function all() : ?array;

    // static public function find(string $entityId) : ?Entity;

    // static public function update(string $entityId) : bool;

    // static public function delete(string $entityId) : bool;
}
