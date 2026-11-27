<?php
//vamos a guardar los pokemons en sesion
//para usar la sesion en php antes de mandar nada al usuario tiene que estar esto:
session_start();

//voy a meter en sesion el carrito
if( ! isset($_SESSION["carrito"]) ){
    $_SESSION["carrito"] = array();
}
//ver si recibimos la id del pokemon a agregar al carrito
if( isset($_GET["idPokemon"]) ){
    echo json_encode( "meter en el carrito el pokemon de id: " . $_GET["idPokemon"] );
}
