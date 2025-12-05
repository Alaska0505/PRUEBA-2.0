<?php
// --- Lógica PHP para procesar mensajes ---
$respuesta = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mensaje = strtolower($_POST['mensaje']);
    $respuesta = "No entendí eso. ¿Puedes repetirlo?";

    if (($handle = fopen("barberia.csv", "r")) !== FALSE) {
        fgetcsv($handle); // saltar encabezado

        $lista = [];
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $pregunta = strtolower(trim($data[0]));
            $respuestaExcel = trim($data[1]);

            // Juntar listas completas
            if (strpos($mensaje, "producto") !== false && $pregunta === "productos") {
                $lista[] = $respuestaExcel;
            } elseif (strpos($mensaje, "corte") !== false && $pregunta === "corte") {
                $lista[] = $respuestaExcel;
            } elseif (strpos($mensaje, "ubicacion") !== false && $pregunta === "ubicacion") {
                $lista[] = $respuestaExcel;
            } elseif (strpos($mensaje, "horarios") !== false && $pregunta === "horarios") {
                $lista[] = $respuestaExcel;
            } elseif (strpos($mensaje, "promociones") !== false && $pregunta === "promociones") {
                $lista[] = $respuestaExcel;
            } elseif (strpos($mensaje, "fidelizacion") !== false && $pregunta === "fidelizacion") {
                $lista[] = $respuestaExcel;
            } elseif (strpos($mensaje, "cita") !== false && $pregunta === "cita") {
                $lista[] = $respuestaExcel;
            } elseif (strpos($mensaje, "recomendacion") !== false && $pregunta === "recomendacion") {
                $lista[] = $respuestaExcel;
            }
            // Coincidencias normales
            elseif (strpos($mensaje, $pregunta) !== false) {
                $respuesta = $respuestaExcel;
            }
        }
        fclose($handle);

        // Si se juntó una lista, mostrarla
        if (!empty($lista)) {
            $respuesta = "Aquí tienes la información:\n- " . implode("\n- ", $lista);
        }
    }

    // Saludos y despedidas sin base
    if (strpos($mensaje, "hola") !== false || strpos($mensaje, "buenos dias") !== false) {
        $respuesta = "¡Hola! Bienvenido a Barbería Macho Alfa ¿Quieres hablar de cortes, productos o promociones?";
    } elseif (strpos($mensaje, "buenas tardes") !== false) {
        $respuesta = "¡Buenas tardes! ¿Buscas reservar cita o conocer precios?";
    } elseif (strpos($mensaje, "gracias") !== false) {
        $respuesta = "¡De nada! Siempre es un placer ayudarte.";
    } elseif (strpos($mensaje, "adios") !== false || strpos($mensaje, "hasta luego") !== false) {
        $respuesta = "¡Hasta luego! 💈 Que tengas un excelente día.";
    }

    if (isset($_POST['ajax'])) {
        echo nl2br($respuesta);
        exit;
    }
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
      <h1><img src="ima.png" alt="Logo de la página">BARBERIA MACHO ALFA</h1>
    </section>
    <div class="franja-roja">
      <nav>
        <br>
        <div class="menu">
          <ul>
            <li><a href="index.html">INICIO</a></li>
            <li><a href="catalogo.php">CATALOGO</a></li>
            <li><a href="CORTES.html">CORTES</a></li>
            <li><a href="citas.php">CITAS</a></li>
            <li>CHATBOT</li>
            <li><a href="creadores.html">COLABORADORES</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>
  <div class="separador-azul"></div>

  <center>
    <div class="chat-container">
      <div class="titulo">
        <h2>Chat Barbería 💈</h2>
      </div>
      <font color="white"><h2>Habla con Chato para responder tus dudas</h2></font>
      <div id="chat-box" class="chat-box"></div>

      <input type="text" id="user-input" placeholder="Escribe tu mensaje...">
      <button onclick="sendMessage()">Enviar</button>
    </div>
  </center>

  <script>
    function sendMessage() {
      const input = document.getElementById("user-input");
      const chatBox = document.getElementById("chat-box");
      const userText = input.value.trim();

      if (userText === "") return;

      chatBox.innerHTML += `<div class="user-message">${userText}</div>`;

      // Enviar al mismo archivo PHP
      fetch("chat.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "mensaje=" + encodeURIComponent(userText) + "&ajax=1"
      })
      .then(response => response.text())
      .then(botResponse => {
        chatBox.innerHTML += `<div class="bot-message">${botResponse}</div>`;
        chatBox.scrollTop = chatBox.scrollHeight;
      });

      input.value = "";
    }
  </script>

  <footer>
    <p>Macho Alfa Online © 2025 |</p>
  </footer>
</body>
</html>
