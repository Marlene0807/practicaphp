use tienda_en_linea

create table usuarios (
    id_usarios INT AUTO_INCREMENT PRIMARY KEY,
    CORREO VARCHAR(40),
    CONTRASEÑA VARCHAR(225)
)

INSERT INTO usuarios (CORREO, CONTRASEÑA) VALUES
('usuario1@example.com', 'pass123'),
('usuario2@example.com', 'password456'),
('usuario3@example.com', 'abc123'),
('usuario4@example.com', 'qwerty789'),
('usuario5@example.com', 'miClave1'),
('usuario6@example.com', 'claveSegura2'),
('usuario7@example.com', '12345678'),
('usuario8@example.com', 'passWord!'),
('usuario9@example.com', 'usuario9pass'),
('usuario10@example.com', 'clave10'),
('usuario11@example.com', 'secreto11'),
('usuario12@example.com', 'pass12'),
('usuario13@example.com', 'clave13'),
('usuario14@example.com', 'miPass14'),
('usuario15@example.com', 'password15');

insert into
    usuarios (CORREO, CONTRASEÑA)
values ("miau@gmail.com", "miau123")

SELECT CONTRASEÑA from usuarios WHERE `CORREO` = "miau@gmail.co";

create table productos (
    id_productos INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(225),
    description VARCHAR(100),
    price DECIMAL,
    stock INT
)



INSERT INTO productos (title, description, price) VALUES
('Camisa Roja', 'Camisa de algodón color rojo', 350.00),
('Sweater Azul', 'Sweater de lana color azul', 450.00),
('Gorro Negro', 'Gorro de invierno color negro', 120.00),
('Calcetines Largos', 'Calcetines de lana para invierno', 80.00),
('Peluche Oso', 'Peluche de oso de 30cm', 250.00),
('Adorno Árbol', 'Adorno brillante para árbol de Navidad', 60.00),
('Velas Aromáticas', 'Velas con aroma a pino', 150.00),
('Taza Blanca', 'Taza de cerámica blanca', 90.00),
('Caja de Galletas', 'Galletas decoradas', 180.00),
('Luces LED', 'Luces LED de 10 metros', 200.00),
('Pelota Roja', 'Pelota decorativa', 50.00),
('Bufanda Lana', 'Bufanda de lana color rojo', 220.00),
('Juego de Manteles', 'Manteles individuales', 300.00),
('Corona Puerta', 'Corona decorativa para puerta', 350.00),
('Calendario de Adviento', 'Calendario con sorpresas diarias', 180.00);


create table compras (
    id_compras int AUTO_INCREMENT PRIMARY KEY,
    id_productos INT,
    id_usarios INT,
    cantidad INT,
    total DECIMAL,
    Foreign Key (id_productos) REFERENCES productos (id_productos),
    Foreign Key (id_usarios) REFERENCES usuarios (id_usarios)
)

