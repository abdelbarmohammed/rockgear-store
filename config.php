<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "rockgear_store";
$dbtype = "mysql";
$dbport = 3306;


try {

    $db = new PDO($dbtype . ':host=' . $dbhost . ';dbname=' . $dbname . ';port=' . $dbport, $dbuser, $dbpass);

} catch (Exception $e) {
    die("Error 444 No hay conexión a la bbdd");
}

;
?>