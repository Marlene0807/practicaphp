        var carrito = {};
       
       function enviaCarrito() {
            const form = document.createElement("form");
            form.method = "POST";
            form.action = "carrito.php";

            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "carrito";
            input.value = JSON.stringify(carrito);

            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }