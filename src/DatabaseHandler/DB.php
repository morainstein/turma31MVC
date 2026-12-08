<?php

namespace Morainstein\Mvc\DatabaseHandler;

class DB
{
  private static $pdo = null;

  public static function getPDO()
  {
      if (self::$pdo === null) {
        $host = '0.0.0.0';
        $db   = 'mvc';
        $user = 'root';
        $pass = '123';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        self::$pdo = new \PDO($dsn, $user, $pass);
      }

      return self::$pdo;
  }

  public static function migrate($sql)
  {
      $pdo = self::getPDO();
      $stmt = $pdo->prepare($sql);
      return $stmt->execute();
  }
}