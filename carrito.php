<!-- Popup del carrito -->
<div class="popup-carrito" id="popupCarrito">
    
    <!-- Botón de cerrar -->
    <input type="button" onclick="cerrarpopup()" value="x" class="cerrar-popup">

    <!-- Formulario -->
    <form action="agregar-compra.php" method="post">
        <table class="table-navidad">
            <thead>
                <tr>
                    <th>id</th>
                    <th>descripcion</th>
                    <th>cantidad</th>
                    <th>precio unitario</th>
                    <th>consto</th>
                    <th>Agregar</th>
                    <th>Quitar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = json_decode($_POST["carrito"]);
                $cont=1;
                foreach ($result as $row => $idPrd) {
                    $precioUnitario = $idPrd->precio / $idPrd->cantidad;
                    echo "<tr>";
                    echo "<td>
                        {$row}
                        <input type='hidden' name='idProd-{$cont}' value='{$row}'>
                    </td>";
                    echo "<td>
                        {$idPrd->descripcion}
                    </td>";
                    echo "<td>
                        {$idPrd->cantidad}
                        <input type='hidden' name='canProd-{$cont}' value='{$idPrd->cantidad}'>
                    </td>";
                    echo "<td>{$idPrd->uni}</td>";
                    echo "<td>
                        {$idPrd->precio}
                        <input type='hidden' name='totProd-{$cont}' value='{$idPrd->precio}'>
                    </td>";
                    echo "<td><input type='button' value='+' class='btn' onclick='modCarrito(1,$row)'></td>";
                    echo "<td><input type='button' value='-' class='btn' onclick='modCarrito(-1,$row)'></td>";
                    echo "</tr>";
                    $cont++;
                }
                ?>
            </tbody>
        </table>

        <div style="margin-top: 20px; text-align: center;">
            <input type="hidden" name="row" value="<?php echo $cont-1 ?>" >
            <button type="submit" class='btn'>Comprar</button>
        </div>
    </form>
</div>

<!-- CSS -->
<style>
/* Popup visible arriba */
.popup-carrito {
    position: fixed;
    top: 20px; /* separacion desde el top */
    left: 50%;
    transform: translateX(-50%);
    width: 90%;
    max-width: 800px;
    padding: 20px;
    background-color: #fff8f0;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    z-index: 9999;
}

/* Botón de cerrar popup */
.cerrar-popup {
    position: absolute;
    top: 5px;
    left: 10px;
    width: 30px;
    height: 30px;
    border: none;
    background-color: #ff4444;
    color: #fff;
    font-weight: bold;
    font-size: 18px;
    border-radius: 50%;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

.cerrar-popup:hover {
    background-color: #ff2222;
    transform: scale(1.1);
}

/* Botones + / - y Comprar */
.btn {
    padding: 5px 12px;
    background-color: #2c6e49; /* verde navidad */
    color: #fff;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

.btn:hover {
    background-color: #235739;
    transform: scale(1.05);
}

/* Tabla estilo navideño */
.table-navidad {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-family: system-ui, sans-serif;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    background-color: #fff8f0;
}

.table-navidad thead {
    background-color: #2c6e49;
    color: #fff;
}

.table-navidad th, .table-navidad td {
    padding: 10px 12px;
    text-align: center;
    font-size: 0.95rem;
    border-bottom: 1px solid #eee;
}

.table-navidad tbody tr:hover {
    background-color: #fde7e1;
}

.table-navidad tbody tr:nth-child(even) {
    background-color: #fff3eb;
}
</style>
