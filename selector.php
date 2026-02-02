<?php
$page = isset($_GET["page"]) ? $_GET["page"] : "home";


switch ($page) {
    
    case "producto":
        require_once("modules/producto/controller/producto.php");
        break;
    case "cliente":
        require_once("modules/cliente/controller/cliente.php");
        break;
    case "pedido":
        require_once("modules/pedido/controller/pedido.php");
        break;
    case "categoria":
        require_once("modules/categoria/controller/categoria.php");
        break;
}


?>