<?php
require "rb-mysql.php";
// los datos (host, usuario, clave) van en datos_conexion.php, que NO se sube a GitHub
// para crearlo: copiar datos_conexion.ejemplo.php como datos_conexion.php y rellenarlo
require "datos_conexion.php";
R::setup($db_dsn, $db_usuario, $db_clave);
// la tabla ya existe (clave id_producto y ENUMs): congelamos RedBean para que no cambie el esquema
R::freeze(true);
