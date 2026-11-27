<?php

if( isset($_GET["idPokemon"]) ){
    echo "motrar en un form de edicion el pokemon de id: " . (int)$_GET["idPokemon"];
}
