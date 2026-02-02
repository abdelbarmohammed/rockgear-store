<?php
// Include the model
require_once("modules/producto/model/producto.php");

// Create Producto object with database connection
$objProducto = new Producto($db);

// Get action from URL (default to "listar" if not provided)
$action = isset($_GET["action"]) ? $_GET["action"] : "listar";

// Handle different actions
switch ($action) {
    case "listar":
        // Get all products from model
        $data = $objProducto->getAllProducts();
        
        // Include view to display them
        require_once("modules/producto/view/listar.php");
        break;
        
    case "crear":
        // TODO: Handle creating new product
        break;
        
    case "modificar":
        // TODO: Handle editing product
        break;
        
    case "borrar":
        // TODO: Handle deleting product
        break;
}
?>