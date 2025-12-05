<?php
// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recibir datos
    $nombre   = $_POST['nombre'];
    $email    = $_POST['email'];
    $fecha    = $_POST['fecha'];
    $hora     = $_POST['hora'];
    $servicio = $_POST['servicio'];

    // Nombre del archivo CSV
    $archivo = 'citas.csv';

    // Si el archivo no existe, crear encabezados
    if (!file_exists($archivo)) {
        $encabezados = "Nombre,Email,Fecha,Hora,Servicio\n";
        file_put_contents($archivo, $encabezados);
    }

    // Guardar datos en formato CSV
    $datos = "$nombre,$email,$fecha,$hora,$servicio\n";
    file_put_contents($archivo, $datos, FILE_APPEND);

    $mensaje = "✅ Tu cita ha sido registrada correctamente";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BARBERIA_MACHO_ALFA</title>
  <link rel="stylesheet" href="HOJA1.css">
</head>
<body>
<header>
  <section class="logo">
    <h1><img src="ima.png" alt="Logo"> BARBERIA MACHO ALFA</h1>
  </section>
  <div class="franja-roja">
    <nav>
      <br>
      <div class="menu">
      <ul> 
        <li><a href="index.html">INICIO</a></li>
        <li><a href="catalogo.php">CATALOGO</a></li>
        <li><a href="CORTES.html">CORTES</a></li>
        <li>CITAS</li>
        <li><a href="chat.php">CHATBOT</a></li>
        <li><a href="creadores.html">COLABORADORES</a></li>
      </ul>
    </nav> 
  </div>
</div>
</header>

<div class="separador-azul"></div>

<div class="formulario-cita">
  <div class="titulo">
    <h2>📅 Agenda tu cita</h2>
  </div>

  <!-- Mostrar mensaje si se guardó -->
  <?php if (!empty($mensaje)) echo "<p style='color:green'>$mensaje</p>"; ?>

  <form action="citas.php" method="POST">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" required>

    <label for="email">Correo electrónico:</label>
    <input type="email" id="email" name="email" required>

    <label for="fecha">Fecha:</label>
    <input type="date" id="fecha" name="fecha" required>

    <label for="hora">Hora:</label>
    <input type="time" id="hora" name="hora" required>

    <label for="servicio">Servicio:</label>
    <select id="servicio" name="servicio" required>
      <option value="">Selecciona uno</option>
      <option value="corte">Corte de cabello</option>
      <option value="barba">Afeitado de barba</option>
      <option value="combo">Combo corte + barba</option>
    </select>

    <button type="submit">Reservar</button>
  </form>
</div>

<footer>
  <p>Macho Alfa Online © 2025 |</p>
</footer>
</body>
</html>
