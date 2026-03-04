<?php

if($_GET)
{
 $controle = $_GET["controle"];
 $metodo = $_GET["metodo"];
 require_once "controllers/{$controle}.class.php";
 $objeto = new $controle();
 $objeto->$metodo();
}
else
{
//incluindo a classe incio controller que esta na pasta controllers
require_once "controllers/inicioController.class.php";

//criando um objeto usando o modelo (classe) inicioController na memória
$objeto = new inicioController();

//executando o método inicio
$objeto->inicio();
}

