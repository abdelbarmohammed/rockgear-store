<?php

class Producto
{
    public $id_producto;
    public $id_categoria;
    public $nombre;
    public $descripcion;
    public $precio;
    public $stock;
    public $imagen;
    public $marca;
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAllProducts()
    {
        $stmt = $this->db->prepare('
                                        SELECT id_producto, nombre, descripcion, precio, stock, marca, imagen
                                        FROM producto
                                        ');
        $stmt->execute();
        $datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $datos;


    }


}



?>