<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portafolio de Sistemas Embebidos - Alexander Acevedo</title>
  
  <!-- Favicon: carpeta (como pediste) -->
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/7161/7161891.png" type="image/png">

  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    body {
      background: #0a1a0f;
      color: #e0e0e0;
      min-height: 100vh;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Header con foto oficial de la UTP */
    .header-bg {
      background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)), 
                  url('https://utp.ac.pa/inicio-de-clases-en-la-utp') center/cover no-repeat;
      height: 45vh;
      border-radius: 0 0 35px 35px;
      position: relative;
      box-shadow: 0 10px 30px rgba(0,0,0,0.6);
    }

    .header-title {
      text-shadow: 0 0 20px rgba(0,0,0,0.8);
    }

    /* Color verde UTP oficial */
    :root {
      --utp-green: #00b140;
      --utp-dark: #0a1a0f;
      --card-bg: rgba(20, 35, 25, 0.7);
    }

    .card-custom {
      background: var(--card-bg);
      border: 1px solid rgba(0, 177, 64, 0.3);
      border-radius: 15px;
      backdrop-filter: blur(12px);
      transition: all 0.4s ease;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    }

    .card-custom:hover {
      transform: translateY(-12px);
      box-shadow: 0 15px 35px rgba(0, 177, 64, 0.2);
      border-color: var(--utp-green);
    }

    .folder-icon {
      font-size: 2.6rem;
      color: var(--utp-green);
      filter: drop-shadow(0 0 8px rgba(0, 177, 64, 0.4));
    }

    .text-green {
      color: var(--utp-green) !important;
    }

    .btn-outline-utp {
      border-color: var(--utp-green);
      color: var(--utp-green);
    }

    .btn-outline-utp:hover {
      background: var(--utp-green);
      color: white;
    }

    .badge-utp {
      background: var(--utp-green);
      font-weight: bold;
    }

    .list-group-item {
      background: transparent;
      border: none;
      padding: 0.75rem 0;
      color: #ccc;
      transition: all 0.3s;
    }

    .list-group-item:hover {
      color: var(--utp-green);
      padding-left: 10px;
    }

    a.text-white:hover {
      color: var(--utp-green) !important;
    }
  </style>
</head>
<body>

  <!-- Header con foto UTP -->
  <div class="header-bg d-flex align-items-center justify-content-center">
    <div class="text-center text-white header-title">
      <h1 class="display-3 fw-bold">Portafolio de Sistemas Embebidos</h1>
      <p class="lead fs-3">Alexander Acevedo - 2° Semestre 2025</p>
      <p class="fs-5">Universidad Tecnológica de Panamá</p>
    </div>
  </div>

  <div class="container mt-5 pt-4">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-3">
        <div class="text-center mb-4">
          <div class="bg-white rounded-circle d-inline-block p-3 shadow-lg">
            <i class="bi bi-person-fill text-dark" style="font-size: 4rem;"></i>
          </div>
        </div>

        <h4 class="text-white text-center">Alexander Acevedo</h4>
        <p class="text-center text-white-50">Estudiante de Ingeniería en Sistemas Embebidos</p>
        
        <div class="text-center mb-4">
          <a href="https://github.com/Seth-coder1" target="_blank" class="btn btn-outline-utp btn-sm">
            <i class="bi bi-github"></i> GitHub
          </a>
        </div>

        <hr class="border-secondary">

        <h5 class="text-green"><i class="bi bi-list-ul"></i> Secciones</h5>
        <div class="list-group list-group-flush">
          <a href="#temas" class="list-group-item">Temas</a>
          <a href="#investigaciones" class="list-group-item">Investigaciones</a>
          <a href="#trabajos" class="list-group-item">Trabajo de Clase</a>
          <a href="#laboratorios" class="list-group-item">Laboratorios</a>
          <a href="#parciales" class="list-group-item">Parciales & Material</a>
        </div>
      </div>

      <!-- Contenido principal -->
      <div class="col-md-9">

        <!-- Temas del Curso -->
        <div id="temas" class="card card-custom mb-4 text-white">
          <div class="card-body">
            <h3 class="card-title"><i class="bi bi-book folder-icon"></i> Temas del Curso</h3>
            <p class="text-white-50">Material principal de la asignatura</p>
            <ul class="list-unstyled">
              <li><a href="archivos/arquitecturadesistemasembebidos.pdf" class="text-white text-decoration-none">
                <i class="bi bi-file-earmark-pdf text-danger"></i> Arquitectura de Conjuntos de Instrucciones y Procesadores Embebidos</a></li>
              <li><a href="archivos/inicio.pdf" class="text-white text-decoration-none">
                <i class="bi bi-file-earmark-pdf text-danger"></i> Inicio - Sistemas Embebidos</a></li>
              <li><a href="archivos/temaimpreso.pdf" class="text-white text-decoration-none">
                <i class="bi bi-file-earmark-pdf text-danger"></i> Tema impreso en clase - Sistemas Embebidos</a></li>
            </ul>
          </div>
        </div>

        <!-- Investigaciones -->
        <div id="investigaciones" class="card card-custom mb-4 text-white">
          <div class="card-body">
            <h3 class="card-title"><i class="bi bi-search folder-icon"></i> Investigaciones</h3>
            <ul class="list-unstyled">
              <li><a href="archivos/investigaciondesistemasembebidos.pdf" class="text-white text-decoration-none">
                <i class="bi bi-file-earmark-pdf text-danger"></i> Investigación de Sistemas Embebidos</a></li>
            </ul>
            <span class="badge badge-utp mt-2">PARCIAL #1</span>
          </div>
        </div>

        <!-- Trabajo de Clase -->
        <div id="trabajos" class="card card-custom mb-4 text-white">
          <div class="card-body">
            <h3 class="card-title"><i class="bi bi-journal-text folder-icon"></i> Trabajo de Clase</h3>
            <div class="row">
              <div class="col-lg-6">
                <ul class="list-unstyled">
                  <li><a href="archivos/glosario.docx" class="text-white text-decoration-none"><i class="bi bi-file-word text-primary"></i> Glosario</a></li>
                  <li><a href=" Receiverarchivos/mapaconceptualjerarquico.pdf" class="text-white text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> Mapa Conceptual Jerárquico</a></li>
                  <li><a href="archivos/cuadrocomparativo.pdf" class="text-white text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> Cuadro Comparativo</a></li>
                  <li><a href="archivos/informetecnicofinalse.pdf" class="text-white text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> Informe Técnico Final</a></li>
                </ul>
              </div>
              <div class="col-lg-6">
                <ul class="list-unstyled">
                  <li><a href="archivos/Taller/" class="text-white text-decoration-none"><i class="bi bi-folder text-warning"></i> Taller (carpeta)</a></li>
                  <li><a href="archivos/labpuntoseextra/" class="text-white text-decoration-none"><i class="bi bi-folder text-warning"></i> Lab Puntos Extra (carpeta)</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <!-- Laboratorios -->
        <div id="laboratorios" class="card card-custom mb-4 text-white">
          <div class="card-body">
            <h3 class="card-title"><i class="bi bi-cpu folder-icon"></i> Laboratorios</h3>
            <ul class="list-unstyled">
              <li><a href="archivos/laboratorioarduino/" class="text-white text-decoration-none"><i class="bi bi-folder text-warning"></i> Laboratorio Arduino</a></li>
              <li><a href="archivos/laboratoriomorse/" class="text-white text-decoration-none"><i class="bi bi-folder text-warning"></i> Laboratorio Morse</a></li>
              <li><a href="archivos/laboratoriose/" class="text-white text-decoration-none"><i class="bi bi-folder text-warning"></i> Laboratorio SE</a></li>
              <li><a href="archivos/laboratorio.pdf" class="text-white text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> Laboratorio General</a></li>
            </ul>
          </div>
        </div>

        <!-- Parciales -->
        <div id="parciales" class="card card-custom mb-4 text-white">
          <div class="card-body">
            <h3 class="card-title"><i class="bi bi-clipboard-check folder-icon"></i> Parciales & Material de Estudio</h3>
            <ul class="list-unstyled">
              <li><a href="archivos/materialdeestudioparcialIIISE.pdf" class="text-white text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> Material de Estudio Parcial III</a></li>
              <li><a href="archivos/materialdeestudioparcialIISE.pdf" class="text-white text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> Material de Estudio Parcial II</a></li>
              <li><a href="archivos/materialdeestudioparcialISE.pdf" class="text-white text-decoration-none"><i class="bi bi-file-earmark-pdf text-danger"></i> Material de Estudio Parcial I</a></li>
            </ul>
            <span class="badge badge-utp mt-2">PREPARACIÓN EXÁMENES</span>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>