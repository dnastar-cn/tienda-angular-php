<?php

require "../conexion/conexion.php";

// la tienda es solo de cartas: categoria fija y estados validos para una carta
$categoria = 'Carta Suelta';
$estados = ['Near Mint', 'Lightly Played', 'Moderately Played', 'Graded PSA 10'];
$idiomas = ['Español', 'Inglés', 'Japonés'];

$sku = trim($_POST["sku"] ?? "");
$nombre = trim($_POST["nombre"] ?? "");
$expansion = trim($_POST["expansion"] ?? "");
$rareza = trim($_POST["rareza"] ?? "");
$estado = $_POST["estado"] ?? "";
$idioma = $_POST["idioma"] ?? "";
$precio = $_POST["precio"] ?? "";
$stock = $_POST["stock"] ?? "0";

// validar datos
$errores = [];
if ($sku === "" || strlen($sku) > 20) $errores[] = "SKU obligatorio (max 20)";
if ($nombre === "" || mb_strlen($nombre) > 150) $errores[] = "Nombre obligatorio (max 150)";
if (!in_array($estado, $estados, true)) $errores[] = "Estado no valido";
if (!in_array($idioma, $idiomas, true)) $errores[] = "Idioma no valido";
if (!is_numeric($precio) || $precio < 0) $errores[] = "Precio no valido";
if (filter_var($stock, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]) === false) $errores[] = "Stock no valido";
if (!$errores && R::getCell("select count(*) from productos where sku = ?", [$sku]) > 0) $errores[] = "Ya existe un pokemon con ese SKU";

if ($errores) {
    require "menu.php";
    echo "<ul style='color:red'><li>" . implode("</li><li>", array_map("htmlspecialchars", $errores)) . "</li></ul>";
    echo "<a href='nuevo_pokemon.php'>volver</a>";
    exit;
}

// la clave es id_producto (no id), por eso insertamos con SQL en vez de R::dispense / R::store
R::exec(
    "insert into productos (sku, nombre, categoria, expansion, rareza, estado, idioma, precio, stock) values (?,?,?,?,?,?,?,?,?)",
    [$sku, $nombre, $categoria, $expansion ?: null, $rareza ?: null, $estado, $idioma, $precio, (int)$stock]
);
$id_generada = R::getInsertID();

//vamos a guardar la imagen en la siguiente ruta:
if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
    move_uploaded_file($_FILES["imagen"]["tmp_name"], "../imagenes/$id_generada.jpg");
}
require "registro_ok.php";
