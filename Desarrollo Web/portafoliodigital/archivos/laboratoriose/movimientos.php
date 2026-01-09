<?php
session_start();
include("conexion.php");

// Verificar sesión
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Registrar movimiento
if (isset($_POST['registrar'])) {
    $id_producto = $_POST['id_producto'];
    $tipo = $_POST['tipo'];
    $cantidad = intval($_POST['cantidad']);

    // Obtener id del usuario que hace el movimiento (simplificado por correo)
    $usuario = $_SESSION['usuario'];
    $sql_user = $conn->prepare("SELECT id_usuario FROM usuarios WHERE nombre_usuario=?");
    $sql_user->bind_param("s", $usuario);
    $sql_user->execute();
    $res = $sql_user->get_result();
    $row = $res->fetch_assoc();
    $id_usuario = $row['id_usuario'];

    // Insertar en movimientos_inventario
    $sql = "INSERT INTO movimientos_inventario (id_producto, tipo, cantidad, fecha, usuario)
            VALUES (?, ?, ?, NOW(), ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isii", $id_producto, $tipo, $cantidad, $id_usuario);
    $stmt->execute();

    // Actualizar stock en tabla productos
    if ($tipo == "entrada") {
        $conn->query("UPDATE productos SET stock = stock + $cantidad WHERE id_producto=$id_producto");
    } else {
        $conn->query("UPDATE productos SET stock = stock - $cantidad WHERE id_producto=$id_producto");
    }

    header("Location: movimientos.php");
    exit();
}

// Consultar movimientos
$sql = "SELECT m.id_movimiento, p.nombre AS producto, m.tipo, m.cantidad, m.fecha, u.nombre_usuario
        FROM movimientos_inventario m
        JOIN productos p ON m.id_producto = p.id_producto
        JOIN usuarios u ON m.usuario = u.id_usuario
        ORDER BY m.fecha DESC";
$movimientos = $conn->query($sql);

// Consultar productos para el formulario
$productos = $conn->query("SELECT id_producto, nombre FROM productos ORDER BY nombre ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movimientos de Inventario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-4">
    <h2 class="mb-4">Movimientos de Inventario</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">⬅ Volver al Dashboard</a>

    <!-- Formulario de registrar movimiento -->
    <div class="card mb-4">
        <div class="card-header">Registrar movimiento</div>
        <div class="card-body">
            <form method="POST">
                <div class="row mb-3">
                    <div class="col">
                        <select name="id_producto" class="form-control" required>
                            <option value="">Seleccione producto</option>
                            <?php while ($p = $productos->fetch_assoc()) { ?>
                                <option value="<?= $p['id_producto'] ?>"><?= $p['nombre'] ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col">
                        <select name="tipo" class="form-control" required>
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                        </select>
                    </div>
                    <div class="col">
                        <input type="number" name="cantidad" class="form-control" placeholder="Cantidad" required>
                    </div>
                </div>
                <button type="submit" name="registrar" class="btn btn-primary w-100">Registrar</button>
            </form>
        </div>
    </div>

    <!-- Tabla de movimientos -->
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Fecha</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($m = $movimientos->fetch_assoc()) { ?>
                <tr>
                    <td><?= $m['id_movimiento'] ?></td>
                    <td><?= $m['producto'] ?></td>
                    <td><?= ucfirst($m['tipo']) ?></td>
                    <td><?= $m['cantidad'] ?></td>
                    <td><?= $m['fecha'] ?></td>
                    <td><?= $m['nombre_usuario'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
/ VALIDACIONES JAVASCRIPT PARA EL SISTEMA DE INVENTARIO
// Agregar este script antes del </body> en productos.php y movimientos.php

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. VALIDACIÓN DE FORMULARIOS EN TIEMPO REAL
    
    // Validar que los precios sean positivos
    const preciosInputs = document.querySelectorAll('input[name="precio_compra"], input[name="precio_venta"]');
    preciosInputs.forEach(input => {
        input.addEventListener('input', function() {
            const valor = parseFloat(this.value);
            if (valor <= 0 || isNaN(valor)) {
                this.setCustomValidity('El precio debe ser mayor a 0');
                this.classList.add('is-invalid');
            } else {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });

    // Validar que el stock y cantidades sean números positivos
    const stockInputs = document.querySelectorAll('input[name="stock"], input[name="cantidad"], input[name="stock_minimo"]');
    stockInputs.forEach(input => {
        input.addEventListener('input', function() {
            const valor = parseInt(this.value);
            if (valor < 0 || isNaN(valor)) {
                this.setCustomValidity('La cantidad debe ser 0 o mayor');
                this.classList.add('is-invalid');
            } else {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });

    // Validar que el código del producto no esté vacío
    const codigoInput = document.querySelector('input[name="codigo"]');
    if (codigoInput) {
        codigoInput.addEventListener('input', function() {
            const valor = this.value.trim();
            if (valor.length < 3) {
                this.setCustomValidity('El código debe tener al menos 3 caracteres');
                this.classList.add('is-invalid');
            } else {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    }

    // Validar que el nombre del producto no esté vacío
    const nombreInput = document.querySelector('input[name="nombre"]');
    if (nombreInput) {
        nombreInput.addEventListener('input', function() {
            const valor = this.value.trim();
            if (valor.length < 2) {
                this.setCustomValidity('El nombre debe tener al menos 2 caracteres');
                this.classList.add('is-invalid');
            } else {
                this.setCustomValidity('');
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    }

    // 2. VALIDACIONES ANTES DE ENVIAR FORMULARIO
    
    // Validar formulario de agregar producto
    const formAgregar = document.querySelector('form[method="POST"]');
    if (formAgregar && formAgregar.querySelector('input[name="codigo"]')) {
        formAgregar.addEventListener('submit', function(e) {
            let valido = true;
            let mensaje = '';

            // Validar código
            const codigo = this.querySelector('input[name="codigo"]').value.trim();
            if (codigo.length < 3) {
                valido = false;
                mensaje += '- El código debe tener al menos 3 caracteres\n';
            }

            // Validar nombre
            const nombre = this.querySelector('input[name="nombre"]').value.trim();
            if (nombre.length < 2) {
                valido = false;
                mensaje += '- El nombre debe tener al menos 2 caracteres\n';
            }

            // Validar precios
            const precioCompra = parseFloat(this.querySelector('input[name="precio_compra"]').value);
            const precioVenta = parseFloat(this.querySelector('input[name="precio_venta"]').value);
            
            if (isNaN(precioCompra) || precioCompra <= 0) {
                valido = false;
                mensaje += '- El precio de compra debe ser mayor a 0\n';
            }
            
            if (isNaN(precioVenta) || precioVenta <= 0) {
                valido = false;
                mensaje += '- El precio de venta debe ser mayor a 0\n';
            }

            if (precioVenta <= precioCompra) {
                valido = false;
                mensaje += '- El precio de venta debe ser mayor al precio de compra\n';
            }

            // Validar stock
            const stock = parseInt(this.querySelector('input[name="stock"]').value);
            if (isNaN(stock) || stock < 0) {
                valido = false;
                mensaje += '- El stock debe ser 0 o mayor\n';
            }

            if (!valido) {
                e.preventDefault();
                alert('Por favor corrige los siguientes errores:\n\n' + mensaje);
            }
        });
    }

    // 3. CONFIRMACIONES DE ELIMINACIÓN
    
    // Confirmar eliminación de productos
    const deleteLinks = document.querySelectorAll('a[href*="eliminar="]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('¿Estás seguro de que deseas eliminar este producto?\n\nEsta acción no se puede deshacer.')) {
                window.location.href = this.href;
            }
        });
    });

    // 4. ALERTAS DINÁMICAS
    
    // Mostrar alerta cuando se agregue producto exitosamente
    if (window.location.search.includes('success=add')) {
        mostrarAlerta('Producto agregado exitosamente', 'success');
    }
    
    // Mostrar alerta cuando se edite producto exitosamente
    if (window.location.search.includes('success=edit')) {
        mostrarAlerta('Producto editado exitosamente', 'success');
    }
    
    // Mostrar alerta cuando se elimine producto exitosamente
    if (window.location.search.includes('success=delete')) {
        mostrarAlerta('Producto eliminado exitosamente', 'warning');
    }

    // 5. VALIDACIÓN DE MOVIMIENTOS (para movimientos.php)
    
    const formMovimiento = document.querySelector('form[method="POST"]');
    if (formMovimiento && formMovimiento.querySelector('select[name="id_producto"]')) {
        formMovimiento.addEventListener('submit', function(e) {
            const producto = this.querySelector('select[name="id_producto"]').value;
            const tipo = this.querySelector('select[name="tipo"]').value;
            const cantidad = parseInt(this.querySelector('input[name="cantidad"]').value);

            if (!producto) {
                e.preventDefault();
                alert('Por favor selecciona un producto');
                return;
            }

            if (!tipo) {
                e.preventDefault();
                alert('Por favor selecciona el tipo de movimiento');
                return;
            }

            if (isNaN(cantidad) || cantidad <= 0) {
                e.preventDefault();
                alert('Por favor ingresa una cantidad válida mayor a 0');
                return;
            }

            if (tipo === 'salida' && !confirm('¿Confirmas la salida de ' + cantidad + ' unidades del producto seleccionado?')) {
                e.preventDefault();
            }
        });
    }

    // 6. FUNCIONES AUXILIARES
    
    function mostrarAlerta(mensaje, tipo) {
        const alertaHTML = `
            <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
                ${mensaje}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        const container = document.querySelector('.container');
        if (container) {
            container.insertAdjacentHTML('afterbegin', alertaHTML);
            
            // Auto-ocultar después de 3 segundos
            setTimeout(function() {
                const alerta = container.querySelector('.alert');
                if (alerta) {
                    alerta.remove();
                }
            }, 3000);
        }
    }

    // 7. VALIDACIÓN EN MODAL DE EDICIÓN
    
    // Si existe modal de edición, validar también
    const modalEditar = document.getElementById('modalEditar');
    if (modalEditar) {
        modalEditar.addEventListener('submit', function(e) {
            const form = e.target;
            const precioCompra = parseFloat(form.querySelector('input[name="precio_compra"]').value);
            const precioVenta = parseFloat(form.querySelector('input[name="precio_venta"]').value);
            
            if (precioVenta <= precioCompra) {
                e.preventDefault();
                alert('El precio de venta debe ser mayor al precio de compra');
            }
        });
    }
});

// 8. FUNCIÓN GLOBAL PARA VALIDAR NÚMEROS
function soloNumeros(input) {
    input.value = input.value.replace(/[^0-9]/g, '');
}

// 9. FUNCIÓN GLOBAL PARA VALIDAR DECIMALES
function soloDecimales(input) {
    input.value = input.value.replace(/[^0-9.]/g, '');
    // Evitar múltiples puntos decimales
    const partes = input.value.split('.');
    if (partes.length > 2) {
        input.value = partes[0] + '.' + partes.slice(1).join('');
    }
}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
