<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/catalogo.css">
    
    <!-- Incluir CSS de DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">

    <!-- Incluir jQuery -->
    <script type="text/javascript" charset="utf8" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Incluir JS de DataTables -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Catálogo</title>
</head>
<!--Cambio de lugar del id-->

<body id="inicio">
    <header class="header">
        <div class="header__container">
            <section class="header__logo">
                <h1>
                    <a href="./../index.html" class="header__titulo">
                        <span class="header__letra">PerrosGatos</span>Felices
                    </a>
                </h1>
            </section>
            <nav class="nav">
                <ul class="nav__list">
                    <li class="nav__items"><a class="nav__links" href="#">Catálogo</a></li>
                    <li class="nav__items"><a class="nav__links" href="./../pages/informacion.html">Información</a></li>
                    <li class="nav__items"><a class="nav__links" href="./../pages/login.html">Login</a></li>
                    <li class="nav__items"><a class="nav__links" href="./../pages/nosotros.html">Nosotros</a></li>
                </ul>
            </nav>
            <section class="iconos">
                <a href="#" class="iconos__icono"><i class="fas fa-user iconos__icono"></i></a>
                <a href="#mapa" class="iconos__icono"><i class="fa-solid fa-location-dot"></i></a>
            </section>
        </div>
    </header>
    <div class="container">
        <h2 class="container__titulo">Productos y accesorios para gatos</h2>
        <p class="container__texto">
            Desde <span class="container__nombreempresa">GatosPerros<span
                    class="container__nombreempresaFelizes">Felizes</span></span> queremos que todas las mascotas tengan
            productos de calidad y accesorios para su bien estar. Aqui puede ver una amplia gama de produstos para
            nuestras queridas mascotas y accesorios para que nuestras mascotas esten simpre entretenidos.
        </p>

        <main class="container__productos">
            <section class="enlaces__productos">
                <!--Cambio de la organización y se añade una clase más-->
                <article class="enlace__producto">
                    <a href="./catalogopages/accesorios.html" class="enlaces__enlace enlaces__img enlaces__titulo">
                        <i class="fa-solid fa-football fa-2x"></i>
                        Accesorios
                    </a>
                </article>
                <article class="enlace__producto">
                    <a href="./catalogopages/alimento.html" class="enlaces__enlace enlaces__img enlaces__titulo">
                        <i class="fa-solid fa-bone fa-2x"></i>
                        Alimentos
                    </a>
                </article>
                <article class="enlace__producto">
                    <a href="./catalogopages/moda.html" class="enlaces__enlace enlaces__img enlaces__titulo">
                        <i class="fa-solid fa-shirt fa-2x"></i>
                        Moda
                    </a>
                </article>
                <article class="enlace__producto">
                    <a href="./catalogopages/salud.html" class="enlaces__enlace enlaces__img enlaces__titulo">
                        <i class="fa-solid fa-notes-medical fa-2x"></i>
                        Salud
                    </a>
                </article>
            </section>
            <h2 class="container__topventas">Productos mas vendidos</h2><!-- Desde aqui reutilizare lo de javier-->
            <section class="contenedor_productos">
                <div class="contenedor_productos">
                    <div class="producto">
                        <img src="../assets/images/catalogo/ChampuPerros.jpg" alt="img temporal">
                        <h3>CHAMPÚ PARA PERRO</h3>
                        <p>DESCRIPCION</p>
                        <p>Precio</p>
                        <button>Ver más</button>
                    </div>
                    <div class="producto">
                        <img src="../assets/images/catalogo/Cortauñas.jpg" alt="img temporal">
                        <h3>CORTAUÑAS PARA PERRO</h3>
                        <p>DESCRIPCION</p>
                        <p>Precio</p>
                        <button>Ver más</button>
                    </div>
                    <div class="producto">
                        <img src="../assets/images/catalogo/PerCaz3.jpg" alt="img temporal">
                        <h3>ROPA PERRO GRANDE</h3>
                        <p>DESCRIPCION</p>
                        <p>Precio</p>
                        <button>Ver más</button>
                    </div>
                    <div class="producto">
                        <img src="../assets/images/catalogo/PerCaz4.jpg" alt="img temporal">
                        <h3>ROPA PERRO GIGANTE</h3>
                        <p>DESCRIPCION</p>
                        <p>Precio</p>
                        <button>Ver más</button>
                    </div>
                    <div class="producto">
                        <img src="../assets/images/catalogo/GatCaz2.jpg" alt="img temporal">
                        <h3>ROPA GATO MEDIANO</h3>
                        <p>DESCRIPCION</p>
                        <p>Precio</p>
                        <button>Ver más</button>
                    </div>
                    <div class="producto">
                        <img src="../assets/images/catalogo/GatPeq1.jpg" alt="img temporal">
                        <h3>COMIDA BÁSICA PARA GATOS PEQUEÑOS</h3>
                        <p>DESCRIPCION</p>
                        <p>Precio</p>
                        <button>Ver más</button>
                    </div>
                    <div class="producto">
                        <img src="../assets/images/catalogo/collar3.jpg" alt="Collar caro">
                        <h3>COLLAR PERRO LUJOSO</h3>
                        <p>DESCRIPCION</p>
                        <p>Precio</p>
                        <button>Ver más</button>
                    </div>
                    <div class="producto">
                        <img src="../assets/images/catalogo/GatPeq4.jpg" alt="img temporal">
                        <h3>COMIDA PREMIUM PARA GATOS PEQUEÑOS</h3>
                        <p>DESCRIPCION</p>
                        <p>Precio</p>
                        <button>Ver más</button>
                    </div>
            </section>
            <section class="container_productos">
            <?php

// Conexión a la base de datos
function conexionDB($host, $port, $sid, $user, $password)
{
    try {
        // Conexión a Oracle con PDO
        $dsn = "oci:dbname=//$host:$port/$sid;charset=UTF8";
        $conn = new PDO($dsn, $user, $password);

        // Configurar errores en modo excepción
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $conn;
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
        return null;
    }
}

// Obtener datos de la base de datos
function obtenerProductos($conn)
{
    $query = "SELECT nombre, descripcion, precio, stock, tipo FROM PRODUCTO";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    // Retorna todos los resultados como un array asociativo
    return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}


$host = "localhost"; 
$port = "1521"; 
$sid = "XE"; 
$user = "C##PERROSGATOSFELICES";
$password = "daw";

$conn = conexionDB($host, $port, $sid, $user, $password);

if ($conn) {
    $productos = obtenerProductos($conn);

    // Comprobación para ver si el array tiene datos
    if (empty($productos)) {
        echo "No se encontraron productos.";
    }
} else {
    $productos = []; // Si no hay conexión, inicializar como array vacío
    echo "Error de conexión a la base de datos.";
}
?>





<h2>Lista de Productos</h2>

<!-- Tabla para mostrar los productos -->
<table id="miTabla" class="display">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Tipo</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Si hay productos, recorrerlos y mostrarlos en la tabla
        if (!empty($productos)) {
            foreach ($productos as $producto) {
                echo "<tr>
                <td>" . htmlspecialchars($producto['NOMBRE']) . "</td>
                <td>" . htmlspecialchars($producto['DESCRIPCION']) . "</td>
                <td>" . htmlspecialchars($producto['PRECIO']) . "</td>
                <td>" . htmlspecialchars($producto['STOCK']) . "</td>
                <td>" . htmlspecialchars($producto['TIPO']) . "</td>
              </tr>";
            }
        }
        ?>
    </tbody>
</table>

<script type="text/javascript">
    // Inicializar DataTable
    $(document).ready(function () {
        $('#miTabla').DataTable({
            "paging": true,  // Habilita la paginación
            "searching": true,  // Habilita la búsqueda
            "ordering": true,  // Habilita la ordenación por columnas
            "lengthMenu": [10, 25, 50, 100],  // Opciones de longitud de la página
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.12.1/i18n/Spanish.json"  // Para traducir la interfaz al español
            }
        });
    });
</script>
            </section>
        </main>
        <a class="botonsubir" href="#inicio"><i class="fa-solid fa-paw fa-2xl"></i></a>
    </div>
    <footer class="footer">
        <div class="footer__container">
            <section class="nosotros">
                <h3 class="footer__titulos">
                    Sobre Nosotros
                </h3>
                <article class="footer__texto">
                    En GatosPerrosFelices, nos preocupamos por el bienestar de tu mascota. Encuentra productos de
                    calidad, ofertas exclusivas y el mejor servicio. Contáctanos para más información. Síguenos en redes
                    sociales y descubre nuestras novedades. ¡Gracias por confiar en nosotros!
                </article>
            </section>
            <section class="enlaces">
                <h3 class="footer__titulos">
                    Enlaces Rápidos
                </h3>
                <article class="footer__texto">
                    <ul class="enlaces__list">
                        <li class="enlaces__items"><a class="enlaces__links" href="./../index.html">Inicio</a></li>
                        <li class="enlaces__items"><a class="enlaces__links">Catálogo</a></li>
                        <li class="enlaces__items"><a class="enlaces__links" href="./informacion.html">Información</a>
                        </li>
                        <li class="enlaces__items"><a class="enlaces__links" href="./login.html">Login</a></li>
                        <li class="enlaces__items"><a class="enlaces__links" href="./nosotros.html">Nosotros</a></li>
                    </ul>
                </article>
            </section>
            <section class="siguenos">
                <h3 class="footer__titulos">
                    Síguenos
                </h3>
                <article class="footer__texto">
                    <ul class="siguenos__list">
                        <li class="siguenos__items"><a class="siguenos__links" href="#"><i
                                    class="fa-brands fa-facebook"></i> Facebook</a></li>
                        <li class="siguenos__items"><a class="siguenos__links" href="#"><i
                                    class="fa-brands fa-instagram"></i> Instagram</a></li>
                        <li class="siguenos__items"><a class="siguenos__links" href="#"><i
                                    class="fa-brands fa-x-twitter"></i></a></li>
                    </ul>
                </article>
            </section>
        </div>
    </footer>
</body>

</html>