<?php
class clienteController{
    function inserir()
    {

    }
    function alterar()
    {

    }
    function listarCliente()
    {
        require_once "Models/Cliente.class.php";
        $clientes = new Cliente();
        $retorno = $clientes->clientes;
        require_once "Views/listarClientes.php";
    }
}
?>