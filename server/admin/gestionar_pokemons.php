<?php

// usar red bean para pedir los pokemons que hay
require "../conexion/conexion.php";

//si he recibido como parametro un id_borrar antes de nada, borro dicho registro
if (isset($_GET["idBorrar"])) {
    //por seguridad voy a comprobar que la id sea un numero para dificultar inyeccion
    $idBorrar = filter_var($_GET["idBorrar"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);
    if ($idBorrar !== false) {
        R::exec(
            "delete from productos where id_producto = ? ",
            [$idBorrar]
        );
        //hay que borrar tambien la imagen del pokemon
        $ruta_imagen = "../imagenes/$idBorrar.jpg";
        if( is_file($ruta_imagen) ){
            unlink($ruta_imagen);
        }
    }
}


$pokemons = R::getAll("select * from productos order by id_producto desc");
// listarlos en gestionar_pokemons_html.php
// este ultimo php usara gestionar_pokemons_elemento_html.php por cada pokemon
require "gestionar_pokemons_html.php";
