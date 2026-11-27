<?php
require "rb-mysql.php";
R::setup("mysql:host=localhost;dbname=tienda_angular_php;charset=utf8mb4", "root", "");
// la tabla ya existe (clave id_producto y ENUMs): congelamos RedBean para que no cambie el esquema
R::freeze(true);
