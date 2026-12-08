<?php

function dd($data){
  echo "<pre>";
  var_dump($data);
  echo "</pre>";
  die();
}

function dump($data){
  echo "<pre>";
  var_dump($data);
  echo "</pre>";
}

function view($view, $data = []){

  extract($data);

  include_once __DIR__ . "/views/$view.php";

}

function component($component, $data = []){

  extract($data);

  include __DIR__ . "/views/components/$component.php";

}

function redirect($rota, $statusCode = 200){
  
  http_response_code($statusCode);

  header("Location: $rota");
}
