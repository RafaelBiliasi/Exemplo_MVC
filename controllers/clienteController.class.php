<?php

    class clienteController{
  
        function inserir()
        {

        }

        function alterar()
        {

        }

        function listarClientes()
        {
            require_once "models/cliente.class.php";
            $cliente = new Cliente();
            $retorno = $cliente->clientes;
            require_once "Views/listar_clientes.php";
        }

    }

