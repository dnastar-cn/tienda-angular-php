<div style="margin: 10px;">
    <img src="../imagenes/<?= $pokemon["id_producto"] ?>.jpg" style="height:80px" alt=""
         onerror="this.onerror=null; this.src='../imagenes/sin-imagen.svg'"><br>
    nombre: <?= htmlspecialchars($pokemon["nombre"]) ?> <br>
    expansion: <?= htmlspecialchars($pokemon["expansion"] ?? "") ?> <br>
    rareza: <?= htmlspecialchars($pokemon["rareza"] ?? "") ?> <br>
    precio: <?= $pokemon["precio"] ?> <br>
    <a onclick="return confirm('estas seguro?')" href="?idBorrar=<?= $pokemon["id_producto"] ?>">BORRAR</a><br>
    <a href="editar_pokemon.php?idPokemon=<?= $pokemon["id_producto"] ?>">EDITAR</a><br>
</div>
