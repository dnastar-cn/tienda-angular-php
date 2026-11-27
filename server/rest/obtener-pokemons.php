<?php
require "../conexion/conexion.php";
header("Content-Type: application/json; charset=utf-8");
echo json_encode(R::getAll("select * from productos order by id_producto desc"));
