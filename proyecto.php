<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>🌿 Hogar Eficiente 3.0 </title>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Lora:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      /* Colores base para modo claro */
      --bg-color: #f8f9fa; /* Gris muy claro */
      --text-color: #212529; /* Gris oscuro casi negro */
      --accent-color: #e9ecef; /* Gris claro para fondos */
      --header-bg: #f3f5f7; /* Fondo del encabezado */
      --nav-bg: #dee2e6; /* Fondo de la navegación */
      --border-color: #adb5bd; /* Gris medio para bordes */
      --button-bg: #495057; /* Gris oscuro para botones */
      --button-hover-bg: #343a40;
      --highlight-bg: #ccffe5; /* Verde claro para destacar */
      --link-color: #007bff; /* Azul vibrante para enlaces */

      font-family: 'Lora', serif;
      scroll-behavior: smooth;
      transition: background-color 0.4s, color 0.4s;
    }
    
    /* Modo oscuro */
    body.dark-mode {
      --bg-color: #2b3035;
      --text-color: #f8f9fa;
      --accent-color: #343a40;
      --header-bg: #212529;
      --nav-bg: #495057;
      --border-color: #6c757d;
      --button-bg: #e9ecef;
      --button-hover-bg: #dee2e6;
      --highlight-bg: #004d33; /* Verde oscuro para destacar */
      --link-color: #69c3ff;
    }

    body {
      background-color: var(--bg-color);
      color: var(--text-color);
      margin: 0;
      padding: 0;
      transition: background-color 0.4s, color 0.4s;
      line-height: 1.6;
    }
    
    .controls {
      display: flex;
      gap: 10px;
      justify-content: flex-end;
      padding: 10px 20px;
    }
    
    .controls button {
        background-color: var(--nav-bg);
        color: var(--text-color);
        border: 1px solid var(--border-color);
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        transition: background-color 0.3s;
    }

    .controls button:hover {
        background-color: var(--border-color);
    }
    
    header {
      background-color: var(--header-bg);
      padding: 40px 20px;
      text-align: center;
      border-bottom: 2px solid var(--border-color);
    }
    header h1 {
      font-family: 'Montserrat', sans-serif;
      font-size: 2.8em;
      margin: 0 0 5px 0;
    }
    
    nav {
      background-color: var(--nav-bg);
      border-bottom: 1px solid var(--border-color);
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    nav ul {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      list-style: none;
      margin: 0;
      padding: 10px;
      gap: 10px;
    }
    nav ul li a {
      font-family: 'Montserrat', sans-serif;
      text-decoration: none;
      color: var(--text-color);
      font-weight: 600;
      padding: 8px 15px;
      border-radius: 5px;
      transition: background-color 0.3s, color 0.3s;
      display: block;
      font-size: 0.9em;
    }
    nav ul li a:hover {
      background-color: var(--button-bg);
      color: var(--bg-color);
    }
    
    main {
      max-width: 1200px;
      margin: auto;
      padding: 30px 20px;
    }
    
    section {
      margin-bottom: 50px;
      padding: 25px;
      border-radius: 10px;
      background-color: var(--accent-color);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    h2 {
      font-family: 'Montserrat', sans-serif;
      color: var(--text-color);
      border-bottom: 2px solid var(--border-color);
      padding-bottom: 10px;
      margin-top: 0;
      font-size: 2em;
    }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid var(--border-color);
      padding: 12px;
      text-align: left;
    }
    th {
      background-color: var(--nav-bg);
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
    }
    
    input[type="number"], select, textarea {
      padding: 10px;
      margin: 8px 0;
      border-radius: 5px;
      border: 1px solid var(--border-color);
      width: calc(100% - 22px);
      max-width: 350px;
      font-family: 'Lora', serif;
      background-color: var(--bg-color);
      color: var(--text-color);
      transition: border-color 0.3s;
    }
    
    button {
      padding: 10px 20px;
      margin: 10px 0;
      border-radius: 5px;
      border: none;
      background-color: var(--button-bg);
      color: var(--bg-color);
      cursor: pointer;
      font-weight: bold;
      font-family: 'Montserrat', sans-serif;
      transition: background-color 0.3s, color 0.3s;
    }
    button:hover {
      background-color: var(--button-hover-bg);
    }
    
    /* Estilos para Contenido Adicional */
    .highlight-box {
      background-color: var(--highlight-bg);
      padding: 20px;
      border-radius: 8px;
      margin-top: 20px;
      border-left: 5px solid var(--button-bg);
    }

    .retos h3, .consejo-aleatorio h3 {
        font-family: 'Montserrat', sans-serif;
        color: var(--text-color);
        margin-top: 0;
    }
    
    /* Estilo del Gráfico Simple (Barra) */
    .grafico-contenedor {
        display: flex;
        flex-direction: column;
        gap: 5px;
        margin-top: 20px;
        max-width: 600px;
    }
    .barra-label {
        font-weight: bold;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.9em;
        color: var(--text-color);
    }
    .barra-progreso {
        height: 25px;
        background-color: var(--border-color);
        border-radius: 4px;
        overflow: hidden;
    }
    .barra-relleno {
        height: 100%;
        background-color: #007bff; /* Azul constante para contraste */
        transition: width 1s ease-in-out;
        display: flex;
        align-items: center;
        padding-left: 5px;
        font-family: 'Montserrat', sans-serif;
        color: white;
    }
    
    /* ESTILO MODIFICADO: Centrar el texto del footer */
    footer {
        text-align: center; /* ESTO CENTRA EL CONTENIDO */
        background-color: var(--header-bg);
        color: var(--text-color);
        padding: 25px 20px;
        border-top: 2px solid var(--border-color);
        font-family: 'Montserrat', sans-serif;
        font-size: 0.9em;
    }

    /* Media Queries */
    @media (max-width: 768px) {
      header h1 {
        font-size: 2em;
      }
      nav ul {
        flex-direction: column;
        padding: 5px 10px;
      }
      nav ul li a {
        padding: 8px;
        text-align: center;
      }
      th, td {
        padding: 8px;
        font-size: 0.9em;
      }
    }
  </style>
</head>
<body>

<div class="controls">
  <button onclick="toggleModo()">🌓 Modo Oscuro/Claro</button>
  <input type="color" onchange="cambiarColor(this.value)" title="Cambiar color de fondo" />
</div>

<nav>
  <ul>
    <li><a href="#electro"> Aparatos</a></li>
    <li><a href="#calculadora"> Consumo</a></li>
    <li><a href="#costo"> Costo</a></li>
    <li><a href="#seleccion"> Total W</a></li>
    <li><a href="#retos"> Retos</a></li>
    <li><a href="#trivia"> Trivia</a></li>
    <li><a href="#grafico"> Gráfico</a></li>
    <li><a href="#contacto"> Contacto</a></li>
  </ul>
</nav>

<header>
  <h1> Hogar Eficiente 3.0</h1>
  <p>Herramientas y consejos interactivos para reducir tu factura y tu huella de carbono.</p>
</header>

<main>
  
  <section id="electro">
    <h2>🔌 Electrodomésticos y Consumo Típico</h2>
    <p>Conoce el consumo promedio y los consejos clave para ahorrar energía en los aparatos más comunes.</p>
    <table>
      <tr><th>Electrodoméstico</th><th>Consumo Promedio (Watts)</th><th>Consejo de Ahorro Clave</th></tr>
      <tr><td>Refrigerador</td><td>150 - 400</td><td>Mantén la bobina trasera limpia y alejada de la pared.</td></tr>
      <tr><td>Lavadora</td><td>500 - 1000</td><td>Lava con carga completa y usa ciclos ECO.</td></tr>
      <tr><td>Horno Eléctrico</td><td>2000 - 4000</td><td>Usa el microondas o tostador para pequeñas porciones.</td></tr>
      <tr><td>Aire Acondicionado</td><td>1000 - 3000</td><td>Sella ventanas y puertas para evitar fugas de aire frío.</td></tr>
      <tr><td>Calentador de Agua</td><td>2000 - 5000</td><td>Ajusta el termostato a 60°C o menos y aísla el tanque.</td></tr>
      <tr><td>Televisor LED 50"</td><td>80 - 150</td><td>Activa el sensor de luz ambiental o el modo de ahorro de energía.</td></tr>
    </table>
    
    <div class="highlight-box consejo-aleatorio">
        <h3> Consejo Aleatorio para Ahorrar</h3>
        <p id="consejoRandom">Haz click en el botón para obtener un consejo de ahorro rápido.</p>
        <button onclick="obtenerConsejoAleatorio()">Generar Consejo</button>
    </div>
  </section>

  ---

  <section id="calculadora">
    <h2> Calculadora de Consumo Diario (Wh)</h2>
    <p>Ingresa la potencia y las horas de uso diario para estimar tu consumo en Vatios-hora (Wh).</p>
    <input type="number" id="watts" placeholder="Potencia del aparato (Watts)" min="1" required />
    <input type="number" id="horas" placeholder="Horas de uso por día" min="0.1" max="24" required />
    <button onclick="calcularConsumo()">Calcular Consumo Diario</button>
    <p id="resultado">El consumo diario estimado aparecerá aquí.</p>
  </section>

  ---
  
  <section id="costo">
    <h2> Calculadora de Costo de Energía</h2>
    <p>Estima cuánto te cuesta usar un aparato durante un periodo de tiempo. (Ingresa tus propios datos)</p>
    <input type="number" id="wattsCosto" placeholder="Watts del aparato" min="1" required />
    <input type="number" id="horasCosto" placeholder="Horas de uso por DÍA" min="0.1" max="24" required />
    <input type="number" id="tarifa" placeholder="Tarifa por kWh (ej: 0.15)" min="0.01" step="0.01" required />
    <select id="periodo">
        <option value="1">Costo Diario</option>
        <option value="7">Costo Semanal</option>
        <option value="30">Costo Mensual</option>
        <option value="365">Costo Anual</option>
    </select>
    <button onclick="calcularCosto()">Calcular Costo</button>
    <p id="resultadoCosto">El costo aparecerá aquí.</p>
    <p style="font-size:0.9em;">*El resultado es una estimación. Las tarifas varían según tu ubicación y tramo de consumo.</p>
  </section>

  ---

  <section id="seleccion">
    <h2> Selección de Electrodomésticos (Total W)</h2>
    <p>Marca los aparatos que tienes en casa para obtener una estimación de su consumo total en vatios (W) si estuvieran encendidos al mismo tiempo.</p>
    <form id="electroForm">
      <label><input type="checkbox" name="aparato" value="400"> Refrigerador (400W)</label><br>
      <label><input type="checkbox" name="aparato" value="1000"> Lavadora (1000W)</label><br>
      <label><input type="checkbox" name="aparato" value="1500"> Microondas (1500W)</label><br>
      <label><input type="checkbox" name="aparato" value="3000"> Aire Acondicionado (3000W)</label><br>
      <label><input type="checkbox" name="aparato" value="5000"> Secadora de ropa (5000W)</label><br>
      <label><input type="checkbox" name="aparato" value="200"> Computadora de escritorio (200W)</label><br>
      <button type="button" onclick="calcularTotal()">Calcular Consumo Total (W)</button>
    </form>
    <p id="totalConsumo">El consumo total estimado aparecerá aquí.</p>
  </section>
  
  ---
  
  <section id="retos" class="highlight-box retos">
    <h2> Reto del Mes: Caza del Vampiro</h2>
    <h3>¡Desafíate a reducir el consumo en espera!</h3>
    <p><strong>Meta:</strong> Reducir el consumo de energía fantasma (vampiro) de tu hogar en un **20%**.</p>
    <ol>
        <li>Identifica los 3 principales "vampiros" (ej: TV, decodificador, cargadores).</li>
        <li>Conéctalos a regletas con interruptor.</li>
        <li>¡Apaga las regletas al salir o antes de dormir!</li>
    </ol>
    <p><strong>Herramienta:</strong> Usa un medidor de energía (wattímetro) si tienes uno para medir el antes y el después.</p>
  </section>

  ---

  <section id="trivia">
    <h2> Trivia Energética: La Iluminación</h2>
    <p>¿Qué porcentaje de ahorro de energía puedes esperar al cambiar una bombilla incandescente por una LED?</p>
    <select id="respuesta">
      <option value="">Selecciona una opción</option>
      <option value="20">Aproximadamente 20%</option>
      <option value="50">Aproximadamente 50%</option>
      <option value="80">Más del 80%</option>
    </select>
    <button onclick="verificar()">Verificar Respuesta</button>
    <p id="feedback">¡Selecciona una opción y verifica!</p>
    
    <div class="highlight-box">
        <h3> El Consumo Inteligente</h3>
        <p>Los sistemas de domótica (casas inteligentes) pueden ayudarte a ahorrar energía al apagar luces o ajustar el termostato automáticamente cuando no estás en casa.</p>
    </div>
  </section>

  ---
  
  <section id="grafico">
      <h2> Gráfico de Consumo Típico (Estimado)</h2>
      <p>Mira cómo se distribuye la energía en un hogar promedio. (Valores en porcentaje).</p>
      
      <div class="grafico-contenedor">
          <div class="barra-label">Calefacción/Refrigeración (HVAC): 40%</div>
          <div class="barra-progreso"><div class="barra-relleno" style="width: 40%;">40%</div></div>
          
          <div class="barra-label">Agua Caliente: 20%</div>
          <div class="barra-progreso"><div class="barra-relleno" style="width: 20%; background-color: #ffc107;">20%</div></div>
          
          <div class="barra-label">Electrodomésticos Principales: 15%</div>
          <div class="barra-progreso"><div class="barra-relleno" style="width: 15%; background-color: #28a745;">15%</div></div>

          <div class="barra-label">Lavado/Secado de Ropa: 10%</div>
          <div class="barra-progreso"><div class="barra-relleno" style="width: 10%; background-color: #dc3545;">10%</div></div>
          
          <div class="barra-label">Iluminación/Electrónica/Vampiro: 15%</div>
          <div class="barra-progreso"><div class="barra-relleno" style="width: 15%; background-color: #6f42c1;">15%</div></div>
      </div>
  </section>

  ---
  
  <section id="contacto">
    <h2> Contáctanos y Envía tu Consejo</h2>
    <form>
        <input type="text" placeholder="Tu Nombre" required />
        <input type="email" placeholder="Tu Correo Electrónico" required />
        <textarea placeholder="Tu mensaje o sugerencia de ahorro" rows="4" required></textarea>
        <button type="submit">Enviar Mensaje</button>
    </form>
    <p>¡Gracias por unirte al movimiento de **Hogar Eficiente**!</p>
  </section>

</main>

<footer>
  <p>&copy; 2025 Todos los derechos reservados. <br>
    | Danae Badillo
  <br> Andrea Marquez <br>
Jenifer Martinez </p>
</footer>

<script>
    // Lista de consejos para la nueva sección
    const consejos = [
        "Aprovecha al máximo la luz natural: abre cortinas y persianas durante el día.",
        "Cambia los filtros de tu aire acondicionado o calefacción cada mes. Un filtro sucio aumenta el consumo hasta en un 15%.",
        "En la cocina, usa ollas que cubran completamente la superficie del quemador o placa para evitar la pérdida de calor.",
        "Descongela tu refrigerador regularmente si no es 'No Frost'. La escarcha aumenta drásticamente su consumo.",
        "Aísla tu calentador de agua. Un aislamiento simple puede reducir las pérdidas de calor en un 25-45%.",
        "Asegúrate de que tus ventanas cierren bien. Usa burletes o masilla para sellar pequeñas fugas de aire.",
        "Apaga la pantalla de tu computadora si te ausentas por más de 15 minutos."
    ];

    // 1. Funciones de Controles
    function cambiarColor(color) {
      document.body.style.setProperty('--bg-color', color);
    }

    function toggleModo() {
      document.body.classList.toggle('dark-mode');
    }
    
    // 2. Calculadora de Consumo Diario
    function calcularConsumo() {
      const watts = parseFloat(document.getElementById('watts').value);
      const horas = parseFloat(document.getElementById('horas').value);
      const resultadoElement = document.getElementById('resultado');

      if (isNaN(watts) || isNaN(horas) || watts <= 0 || horas < 0) {
        resultadoElement.textContent = "⚠️ Por favor, ingresa valores válidos y positivos.";
        return;
      }

      const consumoWh = watts * horas;
      const consumoKWh = consumoWh / 1000; 

      resultadoElement.innerHTML = `
         Consumo diario estimado: 
        <strong>${consumoWh.toFixed(2)} Wh</strong> 
        (${consumoKWh.toFixed(3)} kWh). 
        <br>
        <em>¡Multiplica por 30 para el consumo mensual en kWh!</em>
      `;
    }
    
    // 3. NUEVA: Calculadora de Costo
    function calcularCosto() {
        const watts = parseFloat(document.getElementById('wattsCosto').value);
        const horas = parseFloat(document.getElementById('horasCosto').value);
        const tarifa = parseFloat(document.getElementById('tarifa').value);
        const periodo = parseFloat(document.getElementById('periodo').value);
        const resultadoElement = document.getElementById('resultadoCosto');

        if (isNaN(watts) || isNaN(horas) || isNaN(tarifa) || watts <= 0 || horas < 0 || tarifa <= 0) {
            resultadoElement.textContent = "⚠️ Por favor, ingresa todos los valores válidos y la tarifa.";
            return;
        }

        // 1. Consumo diario en kWh
        const consumoDiarioKWh = (watts * horas) / 1000;
        
        // 2. Costo del periodo
        const costoTotal = consumoDiarioKWh * tarifa * periodo;
        
        const etiquetaPeriodo = document.getElementById('periodo').options[document.getElementById('periodo').selectedIndex].text.replace('Costo ', '');

        resultadoElement.innerHTML = `
             **${etiquetaPeriodo}** estimado: 
            <strong>$${costoTotal.toFixed(2)}</strong>. 
            <br>
            <em>Calculado con ${consumoDiarioKWh.toFixed(3)} kWh diarios a $${tarifa.toFixed(2)}/kWh.</em>
        `;
    }

    // 4. Selección de Electrodomésticos (Total W)
    function calcularTotal() {
      const checkboxes = document.querySelectorAll('#electroForm input[type="checkbox"]:checked');
      let consumoTotal = 0;
      
      checkboxes.forEach(checkbox => {
        consumoTotal += parseFloat(checkbox.value);
      });

      const totalConsumoElement = document.getElementById('totalConsumo');
      
      if (consumoTotal === 0) {
          totalConsumoElement.textContent = "Marca uno o más electrodomésticos para calcular el total.";
      } else {
          totalConsumoElement.innerHTML = `
            El consumo total simultáneo es de <strong>${consumoTotal} Watts (W)</strong>. 
            <br>
            <em>Esto es un pico de consumo si todos se encienden a la vez.</em>
          `;
      }
    }

    // 5. Trivia
    function verificar() {
      const respuestaSeleccionada = document.getElementById('respuesta').value;
      const feedbackElement = document.getElementById('feedback');
      const respuestaCorrecta = "80"; // Más del 80%

      if (respuestaSeleccionada === "") {
          feedbackElement.textContent = "Por favor, selecciona una opción antes de verificar.";
          feedbackElement.style.color = "orange";
          return;
      }
      
      if (respuestaSeleccionada === respuestaCorrecta) {
        feedbackElement.innerHTML = " ¡Correcto! Las LED ahorran más del 80% de energía comparado con las incandescentes y duran mucho más.";
        feedbackElement.style.color = "green";
      } else {
        feedbackElement.innerHTML = " Incorrecto. La opción correcta es 'Más del 80%'. ¡El cambio a LED es la mejora más rentable!";
        feedbackElement.style.color = "red";
      }
    }
    
    // 6. NUEVA: Consejos Aleatorios
    function obtenerConsejoAleatorio() {
        const randomIndex = Math.floor(Math.random() * consejos.length);
        document.getElementById('consejoRandom').textContent = consejos[randomIndex];
    }
    
    // Inicializar el script
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('resultado').textContent = "Ingresa los datos para empezar.";
        document.getElementById('resultadoCosto').textContent = "Ingresa los datos para calcular el costo.";
        document.getElementById('totalConsumo').textContent = "Selecciona tus aparatos para calcular.";
        obtenerConsejoAleatorio(); // Muestra el primer consejo al cargar
    });
</script>

</body>
</html>