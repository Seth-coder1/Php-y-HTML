<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación Par/Impar - Arduino</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            border: none;
            border-radius: 15px;
        }
        .resultado {
            display: none;
            margin-top: 20px;
        }
        .led-indicator {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin: 20px auto;
            background: #ddd;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .led-on {
            background: #ff4444;
            box-shadow: 0 0 20px #ff4444;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white text-center">
                        <h3><i class="bi bi-calculator"></i> Verificación Par/Impar con Arduino</h3>
                    </div>
                    <div class="card-body p-4">
                        <form id="formulario">
                            <div class="mb-3">
                                <label for="numero1" class="form-label">Número 1:</label>
                                <input type="number" class="form-control" id="numero1" name="numero1" required>
                            </div>
                            <div class="mb-3">
                                <label for="numero2" class="form-label">Número 2:</label>
                                <input type="number" class="form-control" id="numero2" name="numero2" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-check-circle"></i> Verificar
                            </button>
                        </form>

                        <div class="resultado" id="resultado">
                            <div class="alert" id="alertResultado" role="alert">
                                <h5 class="alert-heading">Resultado:</h5>
                                <hr>
                                <p><strong>Suma:</strong> <span id="suma"></span></p>
                                <p><strong>Tipo:</strong> <span id="tipo"></span></p>
                                <p><strong>Arduino:</strong> <span id="accion"></span></p>
                            </div>
                            <div class="text-center">
                                <p class="text-muted">Indicador LED:</p>
                                <div class="led-indicator" id="ledIndicator"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('formulario').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const numero1 = parseInt(document.getElementById('numero1').value);
            const numero2 = parseInt(document.getElementById('numero2').value);
            const suma = numero1 + numero2;
            const esPar = suma % 2 === 0;
            
            // Mostrar resultado
            document.getElementById('suma').textContent = suma;
            document.getElementById('tipo').textContent = esPar ? 'PAR' : 'IMPAR';
            
            const alertDiv = document.getElementById('alertResultado');
            const ledIndicator = document.getElementById('ledIndicator');
            
            if (esPar) {
                alertDiv.className = 'alert alert-success';
                document.getElementById('accion').textContent = 'LED parpadeando durante 5 segundos';
                // Simular parpadeo
                let parpadeos = 0;
                const intervalo = setInterval(() => {
                    ledIndicator.classList.toggle('led-on');
                    parpadeos++;
                    if (parpadeos >= 10) { // 5 segundos de parpadeo (500ms cada cambio)
                        clearInterval(intervalo);
                        ledIndicator.classList.remove('led-on');
                    }
                }, 500);
            } else {
                alertDiv.className = 'alert alert-warning';
                document.getElementById('accion').textContent = 'LED encendido durante 3 segundos';
                // Simular LED encendido
                ledIndicator.classList.add('led-on');
                setTimeout(() => {
                    ledIndicator.classList.remove('led-on');
                }, 3000);
            }
            
            document.getElementById('resultado').style.display = 'block';
            
        });
    </script>
</body>
</html>