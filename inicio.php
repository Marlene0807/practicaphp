<?php
session_start();

// Redirigir si no hay usuario
if (empty($_SESSION['id_usarios'])) {
    header('Location: index.php');
    exit;
}

require_once "conexion.php"; // debe definir $enlace

// Manejo seguro de la conexión
if (!$enlace) {
    die("Error de conexión: " . mysqli_connect_error());
}

$query = "SELECT id_productos AS id, title, description, price FROM productos";
$result = mysqli_query($enlace, $query);

if (!$result) {
    die("Error en la consulta: " . mysqli_error($enlace));
}

$productos = [];
while ($row = mysqli_fetch_assoc($result)) {
    $productos[] = [
        "id" => (int) $row["id"],
        "title" => $row["title"],
        "desc" => $row["description"],
        "price" => (float) $row["price"]
    ];
}

// Usuario (sin token CSRF)
$usuario = $_SESSION['id_usarios'];

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>Tienda - Bocchi Store</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body style="position:relative; z-index:0;">

    <header style="padding:1rem;display:flex;justify-content:space-between;align-items:center">
        <h1>Bocchi Store</h1>
        <div>
            Bienvenido, <strong><?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?></strong>
            | <a href="logout.php" class="btnlogin">Cerrar sesión</a>
            <input type="button" value="ver carrito" class="btn" onclick="enviaCarrito()">
        </div>
    </header>

    <main style="padding:1rem">
        <h2>Productos</h2>
        <!-- Banner de descuentos navideños -->
<div style="
    background: linear-gradient(135deg, #ff4d4d, #ffb84d);
    color: #fff;
    padding: 1rem;
    text-align: center;
    border-radius: 10px;
    margin-bottom: 1rem;
    font-weight: bold;
    font-size: 1.2rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    animation: brilla 2s infinite alternate;
">
    🎄 ¡Descuentos de Navidad! Hasta 30% en productos seleccionados 🎁
</div>

<style>
@keyframes brilla {
    0% { box-shadow: 0 0 10px #fff; }
    100% { box-shadow: 0 0 20px #fff; }
}
</style>

        <div id="products" class="grid"></div>
    </main>

    <script>
        /* Productos desde PHP */
        var productos = <?php echo json_encode($productos, JSON_UNESCAPED_UNICODE); ?>;

        /* Carrito en memoria y en cookie para que carrito.php lo lea */
        var cart = readCartFromCookie() || [];

        var carrito = {};
        /* Funciones de cookie (simple) */
        function setCookie(name, value, days) {
            var expires = "";
            if (days) {
                var d = new Date();
                d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
                expires = "; expires=" + d.toUTCString();
            }
            document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/; SameSite=Lax";
        }
        function getCookie(name) {
            var match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
            return match ? decodeURIComponent(match[2]) : null;
        }
        function readCartFromCookie() {
            var raw = getCookie('bocchi_cart');
            if (!raw) return null;
            try {
                return JSON.parse(raw);
            } catch (e) {
                return null;
            }
        }
        function saveCartToCookie() {
            try {
                setCookie('bocchi_cart', JSON.stringify(cart), 7); // dura 7 días
            } catch (e) {
                console.error('No se pudo guardar el carrito en cookie', e);
            }
        }
        function addCar(idPorducto, desProducto, precioprd) {
            let cuesta = parseInt(precioprd);
            carrito[idPorducto] = {
                descripcion: desProducto,
                cantidad: (carrito[idPorducto]?.cantidad || 0) + 1,
                uni: cuesta,
                precio: (carrito[idPorducto]?.precio || 0) + cuesta
            };
        }

        /* Función para escapar texto y evitar XSS */
        function escapeHtml(text) {
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        var productsEl = document.getElementById('products');

        function renderProducts() {
            productsEl.innerHTML = "";
            productos.forEach(function (p) {
                var card = document.createElement("div");
                card.className = "card";
                card.style.border = "1px solid #ccc";
                card.style.padding = "1rem";
                card.style.margin = ".5rem";

                card.innerHTML = `
                    <img src="assets/img/img-${p.id}.png" alt="">
            <h3>${escapeHtml(p.title)}</h3>
            <p>${escapeHtml(p.desc)}</p>
            <strong>$${p.price.toFixed(2)}</strong><br><br>
            <button class="add" data-id="${p.id}" onclick="addCar(${p.id},'${p.desc}',${p.price.toFixed(2)})">Agregar al carrito</button>
        `;
                productsEl.appendChild(card);
            });

            // attachEvents();
        }

        function enviaCarrito() {
            // Crear el popup
            const popup = document.createElement("div");
            popup.style.position = "absolute";
            popup.id = "popupCarrito";
            popup.style.top = "0";
            popup.style.left = "0";
            popup.style.width = "100%";
            popup.style.height = "100%";
            popup.style.background = "rgba(0,0,0,0.6)";
            popup.style.zIndex = "9999";
            popup.style.display = "flex";
            popup.style.flexDirection = "column";
            popup.style.justifyContent = "flex-start";
            popup.style.alignItems = "center";
            popup.innerHTML = "<div style='background:#fff;padding:20px;border-radius:10px;'>Cargando...</div>";
            document.body.appendChild(popup);
            // Enviar datos con fetch POST
            fetch("carrito.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "carrito=" + encodeURIComponent(JSON.stringify(carrito))
            })
                .then(res => res.text())
                .then(html => {
                    popup.innerHTML = html;  // Reemplaza con la respuesta del PHP
                })
                .catch(err => {
                    popup.innerHTML = "<div style='background:#fff;padding:20px;border-radius:10px;color:red;'>Error al cargar</div>";
                    console.error(err);
                });
        }


        function attachEvents() {
            var botones = document.querySelectorAll(".add");

            botones.forEach(function (btn) {
                btn.onclick = function () {
                    var id = parseInt(this.dataset.id, 10);
                    // Buscar producto en el array productos
                    var producto = productos.find(function (x) { return x.id === id; });
                    if (!producto) {
                        alert('Producto no encontrado');
                        return;
                    }

                    // Agregar al carrito en memoria
                    cart.push(producto);
                    // Guardar carrito en cookie para que carrito.php lo pueda leer via $_COOKIE['bocchi_cart']
                    saveCartToCookie();

                    // También enviar al servidor (sin CSRF token)
                    var data = new FormData();
                    data.append("id", id);

                    fetch("add_to_cart.php", {
                        method: "POST",
                        body: data
                    })
                        .then(r => r.text())
                        .then(res => {
                            if (res === "OK") {
                                alert("Producto agregado a compras");
                            } else if (res === "LOGIN_REQUIRED") {
                                alert("Debes iniciar sesión primero.");
                            } else {
                                // Si el servidor devuelve error, igualmente el producto queda en la cookie
                                alert("Respuesta del servidor: " + res);
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            alert("Error al conectar con el servidor. El producto fue guardado localmente.");
                        });
                };
            });
        }
        function cerrarpopup() {
            const el = document.getElementById("popupCarrito");
            if (el) el.remove();
        }
        function modCarrito(acc, id) {
            const prcr = {
                '-1': carrito[id].precio - carrito[id].uni,
                '1': carrito[id].precio + carrito[id].uni
            };

            cerrarpopup();

            // Nueva cantidad
            const nuevaCantidad = carrito[id].cantidad + acc;

            // Si llega a 0 → eliminar registro y recargar
            if (nuevaCantidad <= 0) {
                delete carrito[id];
                enviaCarrito();
                return;
            }

            // Si no llega a 0 → actualizar el producto
            carrito[id] = {
                descripcion: carrito[id].descripcion,
                cantidad: nuevaCantidad,
                uni: carrito[id].uni,
                precio: prcr[acc]
            };

            enviaCarrito();
        }

        renderProducts();
    </script>

</body>

</html>