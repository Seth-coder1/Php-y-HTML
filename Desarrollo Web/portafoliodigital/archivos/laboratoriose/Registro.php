<?php
session_start();

// Si ya está logueado, redirigir al dashboard
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$success = '';

// Procesar registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("conexion.php");
    
    // Obtener y sanitizar datos
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $correo = filter_var(trim($_POST['correo']), FILTER_SANITIZE_EMAIL);
    $contraseña = trim($_POST['contraseña']);
    $confirmar_contraseña = trim($_POST['confirmar_contraseña']);
    $rol = $_POST['rol'];
    
    // Validaciones básicas
    if (empty($nombre_usuario) || empty($correo) || empty($contraseña)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo electrónico no es válido.";
    } elseif (strlen($contraseña) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres.";
    } elseif ($contraseña !== $confirmar_contraseña) {
        $error = "Las contraseñas no coinciden.";
    } else {
        try {
            // Verificar si el correo ya existe
            $check_email = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
            $check_email->bind_param("s", $correo);
            $check_email->execute();
            $result = $check_email->get_result();
            
            if ($result->num_rows > 0) {
                $error = "El correo electrónico ya está registrado.";
            } else {
                // Verificar si el nombre de usuario ya existe
                $check_username = $conn->prepare("SELECT id_usuario FROM usuarios WHERE nombre_usuario = ?");
                $check_username->bind_param("s", $nombre_usuario);
                $check_username->execute();
                $result = $check_username->get_result();
                
                if ($result->num_rows > 0) {
                    $error = "El nombre de usuario ya está en uso.";
                } else {
                    // Encriptar contraseña
                    $contraseña_hash = password_hash($contraseña, PASSWORD_DEFAULT);
                    
                    // Insertar nuevo usuario
                    $sql = "INSERT INTO usuarios (nombre_usuario, correo, contraseña, rol) VALUES (?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ssss", $nombre_usuario, $correo, $contraseña_hash, $rol);
                    
                    if ($stmt->execute()) {
                        $success = "Usuario registrado exitosamente. Ya puedes iniciar sesión.";
                    } else {
                        $error = "Error al registrar el usuario. Intenta nuevamente.";
                    }
                    $stmt->close();
                }
                $check_username->close();
            }
            $check_email->close();
        } catch (Exception $e) {
            $error = "Error del sistema. Intenta más tarde.";
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema de Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .password-strength {
            height: 5px;
            border-radius: 3px;
            margin-top: 5px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="register-card p-4">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                        <h3>Registro de Usuario</h3>
                        <p class="text-muted">Crea tu cuenta en el sistema</p>
                    </div>

                    <!-- Mostrar errores -->
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Mostrar mensaje de éxito -->
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <div class="text-center">
                            <a href="login.php" class="btn btn-primary">Iniciar Sesión</a>
                        </div>
                    <?php else: ?>

                    <!-- Formulario de registro -->
                    <form method="POST" id="registerForm">
                        <div class="mb-3">
                            <label for="nombre_usuario" class="form-label">
                                <i class="fas fa-user me-2"></i>Nombre de Usuario
                            </label>
                            <input type="text" class="form-control" name="nombre_usuario" id="nombre_usuario" 
                                   value="<?php echo isset($_POST['nombre_usuario']) ? htmlspecialchars($_POST['nombre_usuario']) : ''; ?>" 
                                   required minlength="3">
                            <div class="invalid-feedback">
                                El nombre de usuario debe tener al menos 3 caracteres.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="correo" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Correo Electrónico
                            </label>
                            <input type="email" class="form-control" name="correo" id="correo" 
                                   value="<?php echo isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : ''; ?>" 
                                   required>
                            <div class="invalid-feedback">
                                Por favor ingrese un correo válido.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="contraseña" class="form-label">
                                <i class="fas fa-lock me-2"></i>Contraseña
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="contraseña" id="contraseña" 
                                       required minlength="6">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength bg-light" id="passwordStrength"></div>
                            <small class="text-muted">Mínimo 6 caracteres</small>
                            <div class="invalid-feedback">
                                La contraseña debe tener al menos 6 caracteres.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="confirmar_contraseña" class="form-label">
                                <i class="fas fa-lock me-2"></i>Confirmar Contraseña
                            </label>
                            <input type="password" class="form-control" name="confirmar_contraseña" id="confirmar_contraseña" 
                                   required>
                            <div class="invalid-feedback" id="confirmPasswordFeedback">
                                Las contraseñas no coinciden.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="rol" class="form-label">
                                <i class="fas fa-user-tag me-2"></i>Rol
                            </label>
                            <select class="form-control" name="rol" id="rol" required>
                                <option value="">Seleccionar rol...</option>
                                <option value="empleado" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'empleado') ? 'selected' : ''; ?>>
                                    Empleado
                                </option>
                                <option value="admin" <?php echo (isset($_POST['rol']) && $_POST['rol'] == 'admin') ? 'selected' : ''; ?>>
                                    Administrador
                                </option>
                            </select>
                            <div class="invalid-feedback">
                                Por favor seleccione un rol.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-register btn-primary w-100">
                            <i class="fas fa-user-plus me-2"></i>Registrarse
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted">¿Ya tienes una cuenta?</p>
                        <a href="login.php" class="btn btn-outline-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                        </a>
                    </div>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const passwordInput = document.getElementById('contraseña');
            const confirmPasswordInput = document.getElementById('confirmar_contraseña');
            const togglePassword = document.getElementById('togglePassword');
            const passwordStrength = document.getElementById('passwordStrength');

            // Toggle password visibility
            togglePassword.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    confirmPasswordInput.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    confirmPasswordInput.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            });

            // Password strength indicator
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                let color = '';

                if (password.length >= 6) strength += 1;
                if (password.length >= 8) strength += 1;
                if (/[A-Z]/.test(password)) strength += 1;
                if (/[0-9]/.test(password)) strength += 1;
                if (/[^A-Za-z0-9]/.test(password)) strength += 1;

                switch (strength) {
                    case 0:
                    case 1:
                        color = 'bg-danger';
                        break;
                    case 2:
                        color = 'bg-warning';
                        break;
                    case 3:
                        color = 'bg-info';
                        break;
                    case 4:
                    case 5:
                        color = 'bg-success';
                        break;
                }

                passwordStrength.className = `password-strength ${color}`;
                passwordStrength.style.width = (strength * 20) + '%';
            });

            // Confirm password validation
            function validatePasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                if (confirmPassword && password !== confirmPassword) {
                    confirmPasswordInput.setCustomValidity('Las contraseñas no coinciden');
                    confirmPasswordInput.classList.add('is-invalid');
                } else {
                    confirmPasswordInput.setCustomValidity('');
                    confirmPasswordInput.classList.remove('is-invalid');
                    if (confirmPassword) {
                        confirmPasswordInput.classList.add('is-valid');
                    }
                }
            }

            passwordInput.addEventListener('input', validatePasswordMatch);
            confirmPasswordInput.addEventListener('input', validatePasswordMatch);

            // Form validation
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                form.classList.add('was-validated');
            });

            // Real-time validation for all inputs
            const inputs = form.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.checkValidity()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    }
                });
            });
        });
    </script>
</body>
</html>