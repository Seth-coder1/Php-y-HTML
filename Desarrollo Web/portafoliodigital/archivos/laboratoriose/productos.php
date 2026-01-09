<?php
session_start();
include("conexion.php");

// Verificar sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Crear producto
if (isset($_POST['agregar'])) {
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $categoria = $_POST['categoria'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $stock = $_POST['stock'];

    $sql = "INSERT INTO productos (codigo, nombre, descripcion, categoria, precio_compra, precio_venta, stock, fecha_registro)
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdii", $codigo, $nombre, $descripcion, $categoria, $precio_compra, $precio_venta, $stock);
    $stmt->execute();
    header("Location: productos.php");
    exit();
}

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "lab_de_se");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $contrasena = password_hash($_POST["contrasena"], PASSWORD_DEFAULT); // Encriptar contraseña
    $rol = $_POST["rol"];

    $sql = "INSERT INTO usuarios (nombre_usuario, correo, contraseña, rol)
            VALUES ('$nombre', '$correo', '$contrasena', '$rol')";

    if ($conexion->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Usuario registrado correctamente.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conexion->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css
</head>
<body class="container mt-5">
    <h2 class="mb-4">📝 Registro de Usuario</h2>

    <form method="POST">
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre de usuario</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required>
        </div>
        <div class="mb-3">
            <label for="correo" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="correo" name="correo" required>
        </div>
        <div class="mb-3">
            <label for="contrasena" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="contrasena" name="contrasena" required>
        </div>
        <div class="mb-3">
            <label for="rol" class="form-label">Rol</label>
            <select class="form-select" id="rol" name="rol" required>
                <option value="admin">Administrador</option>
                <option value="empleado">Empleado</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Registrar</button>
    </form>
</body>
</html>

// Eliminar producto
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM productos WHERE id_producto=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: productos.php");
    exit();
}

// Editar producto
if (isset($_POST['editar'])) {
    $id = $_POST['id_producto'];
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $categoria = $_POST['categoria'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $stock = $_POST['stock'];

    $sql = "UPDATE productos SET codigo=?, nombre=?, descripcion=?, categoria=?, 
            precio_compra=?, precio_venta=?, stock=? WHERE id_producto=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssdiii", $codigo, $nombre, $descripcion, $categoria, $precio_compra, $precio_venta, $stock, $id);
    $stmt->execute();
    header("Location: productos.php");
    exit();
}

// Consultar productos
$resultado = $conn->query("SELECT * FROM productos ORDER BY fecha_registro DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="mb-4">Gestión de Productos</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Volver al Dashboard</a>

    <!-- Formulario de agregar producto -->
    <div class="card mb-4">
        <div class="card-header">Agregar producto</div>
        <div class="card-body">
            <form method="POST">
                <div class="row mb-2">
                    <div class="col"><input type="text" name="codigo" class="form-control" placeholder="Código" required></div>
                    <div class="col"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
                </div>
                <textarea name="descripcion" class="form-control mb-2" placeholder="Descripción"></textarea>
                <input type="text" name="categoria" class="form-control mb-2" placeholder="Categoría">
                <div class="row mb-2">
                    <div class="col"><input type="number" step="0.01" name="precio_compra" class="form-control" placeholder="Precio Compra" required></div>
                    <div class="col"><input type="number" step="0.01" name="precio_venta" class="form-control" placeholder="Precio Venta" required></div>
                    <div class="col"><input type="number" name="stock" class="form-control" placeholder="Stock" required></div>
                </div>
                <button type="submit" name="agregar" class="btn btn-primary w-100">Agregar</button>
            </form>
        </div>
    </div>

    <!-- Tabla de productos -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Código</th><th>Nombre</th><th>Categoría</th><th>Precio Compra</th><th>Precio Venta</th><th>Stock</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($fila = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?= $fila['codigo'] ?></td>
                    <td><?= $fila['nombre'] ?></td>
                    <td><?= $fila['categoria'] ?></td>
                    <td>$<?= $fila['precio_compra'] ?></td>
                    <td>$<?= $fila['precio_venta'] ?></td>
                    <td><?= $fila['stock'] ?></td>
                    <td>
                        <!-- Botón editar -->
                        <button class="btn btn-sm btn-warning" 
                            onclick="editarProducto(<?= htmlspecialchars(json_encode($fila)) ?>)">Editar</button>
                        <!-- Botón eliminar -->
                        <a href="productos.php?eliminar=<?= $fila['id_producto'] ?>" 
                           class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar producto?');">Eliminar</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Modal editar -->
<div class="modal fade" id="modalEditar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Editar producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id_producto" id="edit_id">
            <input type="text" name="codigo" id="edit_codigo" class="form-control mb-2" required>
            <input type="text" name="nombre" id="edit_nombre" class="form-control mb-2" required>
            <textarea name="descripcion" id="edit_descripcion" class="form-control mb-2"></textarea>
            <input type="text" name="categoria" id="edit_categoria" class="form-control mb-2">
            <input type="number" step="0.01" name="precio_compra" id="edit_precio_compra" class="form-control mb-2" required>
            <input type="number" step="0.01" name="precio_venta" id="edit_precio_venta" class="form-control mb-2" required>
            <input type="number" name="stock" id="edit_stock" class="form-control mb-2" required>
        </div>
        <div class="modal-footer">
          <button type="submit" name="editar" class="btn btn-primary">Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editarProducto(producto) {
    document.getElementById('edit_id').value = producto.id_producto;
    document.getElementById('edit_codigo').value = producto.codigo;
    document.getElementById('edit_nombre').value = producto.nombre;
    document.getElementById('edit_descripcion').value = producto.descripcion;
    document.getElementById('edit_categoria').value = producto.categoria;
    document.getElementById('edit_precio_compra').value = producto.precio_compra;
    document.getElementById('edit_precio_venta').value = producto.precio_venta;
    document.getElementById('edit_stock').value = producto.stock;

    var modal = new bootstrap.Modal(document.getElementById('modalEditar'));
    modal.show();

}
</script>
</body>
</html>