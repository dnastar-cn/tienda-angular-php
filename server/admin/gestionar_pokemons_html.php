<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar pokemons</title>
</head>
<body>

<?php include("menu.php"); ?>
<div>
    Gestion de los pokemons de la tienda
</div>
<?php
foreach($pokemons as $pokemon){
    require("gestionar_pokemons_elemento_html.php");
}
?>

</body>
</html>
