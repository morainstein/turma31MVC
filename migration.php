<?php

require_once __DIR__ . '/vendor/autoload.php';

use Morainstein\Mvc\DatabaseHandler\DB;

$sql = "DROP DATABASE IF EXISTS mvc;
CREATE DATABASE  IF NOT EXISTS mvc;
USE mvc;";

$sql .= "CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(36) PRIMARY KEY,
    `name` VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);";

$sql .= "CREATE TABLE automoveis(
	id CHAR(36) NOT NULL PRIMARY KEY,
    modelo VARCHAR(255) NOT NULL,
    marca VARCHAR(255) NOT NULL,
    plaque VARCHAR(255) NOT NULL UNIQUE,
	cor VARCHAR(255) NOT NULL,
	`status` ENUM('LIVRE', 'ALUGADO') NOT NULL
);";

DB::migrate($sql);