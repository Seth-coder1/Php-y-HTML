<?php
session_start();

$contraseña_correcta = "tec2025";

if ($_POST) {
    if ($_POST['password'] === $contraseña_correcta) {
        $_SESSION['autenticado'] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = "Contraseña incorrecta";
    }
}

// Si ya está autenticado, lo manda directo al panel
if (isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acceso Técnico | TechFix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Efecto de partículas animadas */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }
    </style>
    <link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="login-card card">
                <div class="login-header">
                    <div class="logo-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Panel del Técnico</h3>
                    <p class="mb-0">Ingresa la contraseña para continuar</p>
                </div>
                <div class="card-body">
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?= $error ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="form-floating">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" name="password" class="form-control"
                                placeholder="Contraseña" required autofocus>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Ingresar al Sistema
                        </button>
                    </form>

                    <div class="footer-text">
                        <small>
                            <i class="fas fa-shield-alt"></i>
                            TechFix © 2025 - Solo personal autorizado
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>