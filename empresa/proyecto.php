
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Empresas - Reactivando el Futuro</title>
  <link rel="stylesheet" href="../css/proyecto.css">
</head>
<body>
  <header>
    <h1>Reactivando el Futuro</h1>
    <nav>
      <ul>
        <li><a href="index.html?perfil=empresa">Inicio</a></li>
        <li><a href="reclutas.html">Reclutas</a></li>
        <li><a href="../opcion.html">Cerrar sesión</a></li>
      </ul>
    </nav>
    <!-- Encabezado común -->
<div id="header-placeholder"></div>

<script>
  fetch("../componentes/header.html")
    .then(response => response.text())
    .then(data => {
      document.getElementById("header-placeholder").innerHTML = data;
    });
</script>

  </header>

  <main class="empresa-main">
    <section class="intro">
      <h2>Publica tu Proyecto o Vacante</h2>
      <p>Completa el siguiente formulario para registrar un nuevo proyecto o vacante laboral.
         Tu publicación estará disponible para los reclutas registrados.</p>
    </section>

    <section class="form-section">
      <form id="formEmpresa" class="empresa-form">
        <h3>Información de la Empresa</h3>

        <label for="nombreEmpresa">Nombre de la empresa:</label>
        <input type="text" id="nombreEmpresa" name="nombreEmpresa" required>

        <label for="direccion">Dirección:</label>
        <input type="text" id="direccion" name="direccion" required>

        <label for="correo">Correo corporativo:</label>
        <input type="email" id="correo" name="correo" required>

        <label for="contacto">Número de contacto:</label>
        <input type="tel" id="contacto" name="contacto" required>

        <label for="años">Años en el mercado:</label>
        <input type="number" id="años" name="años" min="0">

        <label for="descripcionEmpresa">Descripción breve:</label>
        <textarea id="descripcionEmpresa" name="descripcionEmpresa" rows="3" placeholder="Describe brevemente tu empresa..."></textarea>

        <hr>

        <h3>Detalles del Proyecto o Vacante</h3>

        <label for="nombreVacante">Nombre del proyecto o vacante:</label>
        <input type="text" id="nombreVacante" name="nombreVacante" required>

        <label for="numeroVacantes">Número de vacantes:</label>
        <input type="number" id="numeroVacantes" name="numeroVacantes" min="1" required>

        <label for="descripcionVacante">Descripción del puesto:</label>
        <textarea id="descripcionVacante" name="descripcionVacante" rows="4" placeholder="Explica brevemente las tareas o perfil buscado..."></textarea>

        <button type="submit">Publicar Proyecto</button>
      </form>
    </section>

    <section id="resultado" class="resultado"></section>
  </main>

  <footer>
    <p>&copy; 2025 Reactivando el Futuro</p>
  </footer>

  <script>
    document.getElementById("formEmpresa").addEventListener("submit", function(e) {
      e.preventDefault();
      const nombre = document.getElementById("nombreEmpresa").value;
      const vacante = document.getElementById("nombreVacante").value;

      const resultado = document.getElementById("resultado");
      resultado.innerHTML = `
        <div class="confirmacion">
          <h3>✅ Proyecto publicado con éxito</h3>
          <p>La empresa <strong>${nombre}</strong> ha registrado la vacante <strong>${vacante}</strong>.</p>
          <a href="index.html?perfil=empresa" class="volver">Volver al inicio</a>
        </div>
      `;
      document.getElementById("formEmpresa").reset();
    });
  </script>
</body>
</html>
