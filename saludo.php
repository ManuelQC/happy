<?php
// saludo.php
$paraRaw = trim($_GET['para'] ?? 'Juan Manuel');
if ($paraRaw === '') {
    $paraRaw = 'Juan Manuel';
}
$para = htmlspecialchars(mb_substr($paraRaw, 0, 45, 'UTF-8'), ENT_QUOTES, 'UTF-8');

$deRaw = trim($_GET['de'] ?? '');
$de = htmlspecialchars(mb_substr($deRaw, 0, 45, 'UTF-8'), ENT_QUOTES, 'UTF-8');

$tipo = strtolower(trim($_GET['tipo'] ?? 'familiar'));
$msgRaw = trim($_GET['msg'] ?? 'Que esta Navidad llene tu hogar de paz, abrazos sinceros y momentos que hagan sonreír tu corazón.');
if ($msgRaw === '') {
    $msgRaw = 'Que esta Navidad llene tu hogar de paz, abrazos sinceros y momentos que hagan sonreír tu corazón.';
}
$msg = htmlspecialchars(mb_substr($msgRaw, 0, 190, 'UTF-8'), ENT_QUOTES, 'UTF-8');

// Configuración de estilos y sus 5 imágenes PNG por carpeta/serie
$estilos = [
    'noche' => [
        'nombre'   => 'Noche Dorada',
        'a'        => '#261f14',
        'b'        => '#08120e',
        'acento'   => '#f7cf5e',
        'panel'    => 'rgba(14, 21, 18, 0.72)',
        'filtro'   => 'brightness(0.62) contrast(1.12) saturate(1.15)',
        'velo'     => 'linear-gradient(180deg, rgba(10, 14, 12, 0.52) 0%, rgba(16, 14, 9, 0.72) 100%)',
        'archivos' => [
            'Noche dorada01.png',
            'Noche dorada02.png',
            'Noche dorada03.png',
            'Noche dorada04.png',
            'Noche dorada05.png',
        ],
    ],
    'bosque' => [
        'nombre'   => 'Bosque Festivo',
        'a'        => '#1b6e40',
        'b'        => '#09301a',
        'acento'   => '#ffe07d',
        'panel'    => 'rgba(10, 44, 25, 0.72)',
        'filtro'   => 'brightness(0.66) contrast(1.10) saturate(1.22)',
        'velo'     => 'linear-gradient(180deg, rgba(11, 52, 29, 0.50) 0%, rgba(7, 34, 19, 0.74) 100%)',
        'archivos' => [
            'BosqueFestivo01.png',
            'BosqueFestivo02.png',
            'BosqueFestivo03.png',
            'BosqueFestivo04.png',
            'BosqueFestivo05.png',
        ],
    ],
    'rojo' => [
        'nombre'   => 'Rojo Clásico',
        'a'        => '#941a20',
        'b'        => '#3b0609',
        'acento'   => '#ffe38a',
        'panel'    => 'rgba(54, 8, 11, 0.74)',
        'filtro'   => 'brightness(0.64) contrast(1.12) saturate(1.25)',
        'velo'     => 'linear-gradient(180deg, rgba(92, 14, 19, 0.52) 0%, rgba(42, 5, 8, 0.76) 100%)',
        'archivos' => [
            'BosqueRojo01.png',
            'BosqueRojo02.png',
            'BosqueRojo03.png',
            'BosqueRojo04.png',
            'BosqueRojo05.png',
        ],
    ],
    'festivo' => [
        'nombre'   => 'Verde Moderno',
        'a'        => '#147d45',
        'b'        => '#06361c',
        'acento'   => '#fff099',
        'panel'    => 'rgba(9, 49, 28, 0.72)',
        'filtro'   => 'brightness(0.66) contrast(1.08) saturate(1.25)',
        'velo'     => 'linear-gradient(180deg, rgba(12, 68, 38, 0.48) 0%, rgba(6, 36, 20, 0.74) 100%)',
        'archivos' => [
            'Moderno01.png',
            'Moderno02.png',
            'Moderno03.png',
            'Moderno04.png',
            'Moderno05.png',
        ],
    ],
];

$estilo = strtolower(trim($_GET['estilo'] ?? 'noche'));
if (!array_key_exists($estilo, $estilos)) {
    $estilo = 'noche';
}
$cfgEstilo = $estilos[$estilo];

// Filtrar únicamente las imágenes del estilo que existan en la carpeta actual
$slides = [];
foreach ($cfgEstilo['archivos'] as $idx => $nombreArchivo) {
    if (is_file(__DIR__ . '/' . $nombreArchivo)) {
        $slides[] = [
            'url'    => rawurlencode($nombreArchivo),
            'titulo' => $cfgEstilo['nombre'] . ' #' . ($idx + 1),
        ];
    }
}

$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
$rutaBase = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$queryData = http_build_query([
    'para'   => $paraRaw,
    'de'     => $deRaw,
    'tipo'   => $tipo,
    'estilo' => $estilo,
    'msg'    => $msgRaw,
]);

$urlSaludo      = "$protocolo://$host$rutaBase/saludo.php?$queryData";
$urlEditar      = "index.php?$queryData";
$tieneImagenPhp = is_file(__DIR__ . '/imagen.php');
$urlDescarga    = $tieneImagenPhp ? "imagen.php?$queryData&descargar=1" : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎄 ¡Feliz Navidad, <?= $para ?>!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dorado: <?= $cfgEstilo['acento'] ?>;
            --fondo-a: <?= $cfgEstilo['a'] ?>;
            --fondo-b: <?= $cfgEstilo['b'] ?>;
            --panel: <?= $cfgEstilo['panel'] ?>;
            --filtro-estilo: <?= $cfgEstilo['filtro'] ?>;
            --velo-estilo: <?= $cfgEstilo['velo'] ?>;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at 50% 8%, var(--fondo-a), var(--fondo-b) 78%);
            color: #fcfaf5;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 78px 16px 44px;
            overflow-x: hidden;
            position: relative;
        }

        .velo-oscuro {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: radial-gradient(circle at 50% 20%, rgba(0, 0, 0, 0.28), rgba(0, 0, 0, 0.74));
        }

        #nieve {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 2;
        }

        /* Guirnalda superior animada */
        .guirnalda {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 66px;
            display: flex;
            justify-content: space-around;
            align-items: flex-start;
            pointer-events: none;
            z-index: 5;
            padding: 0 3%;
        }

        .guirnalda::before {
            content: "";
            position: absolute;
            top: 8px;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255, 226, 145, 0.4);
        }

        .foco {
            width: 12px;
            height: 18px;
            border-radius: 50%;
            margin-top: 8px;
            transform-origin: top center;
            animation: balanceo 2.8s ease-in-out infinite, parpadeo 1.5s ease-in-out infinite alternate;
        }

        .foco:nth-child(odd) {
            background: #ffe58f;
            box-shadow: 0 0 14px #ffd666;
        }

        .foco:nth-child(even) {
            background: #ff7875;
            box-shadow: 0 0 14px #ff4d4f;
            animation-delay: 0.7s;
        }

        @keyframes balanceo {
            0%, 100% { transform: rotate(-6deg); }
            50% { transform: rotate(6deg); }
        }

        @keyframes parpadeo {
            0% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        /* Esferas siempre al frente con z-index 10000 */
        .esfera,
        .esfera-izq,
        .esfera-der {
            position: fixed;
            width: 62px;
            height: 62px;
            border-radius: 50%;
            z-index: 10000 !important;
            pointer-events: none;
            box-shadow: inset -8px -8px 16px rgba(0, 0, 0, 0.38), 0 12px 24px rgba(0, 0, 0, 0.45);
            animation: flotar 4.2s ease-in-out infinite;
        }

        .esfera::before,
        .esfera-izq::before,
        .esfera-der::before {
            content: "";
            position: absolute;
            top: -58px;
            left: 50%;
            width: 1.5px;
            height: 58px;
            background: rgba(247, 207, 94, 0.65);
        }

        .esfera-izq {
            top: 96px;
            left: 4%;
            background: radial-gradient(circle at 30% 30%, #fff2b2, #d49b27);
        }

        .esfera-der {
            top: 136px;
            right: 4%;
            background: radial-gradient(circle at 30% 30%, #ff8e8e, #b81d24);
            animation-delay: 1.4s;
        }

        @keyframes flotar {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(13px); }
        }

        @media (max-width: 740px) {
            .esfera, .esfera-izq, .esfera-der { display: none; }
        }

        /* Tarjeta principal con imagen de fondo ocupando su tamaño completo */
        .tarjeta-saludo {
            position: relative;
            z-index: 4;
            width: 100%;
            max-width: 680px;
            background: var(--panel);
            backdrop-filter: blur(12px);
            border: 1.5px solid rgba(247, 207, 94, 0.48);
            border-radius: 30px;
            padding: 40px 30px;
            text-align: center;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.65);
            animation: revelarTarjeta 0.9s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .fondo-tarjeta-slider {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
            border-radius: inherit;
        }

        .fondo-tarjeta-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            filter: var(--filtro-estilo);
            transform: scale(1.03);
            transition: opacity 0.9s ease, transform 6s ease-out;
        }

        .fondo-tarjeta-img.activa {
            opacity: 1;
            transform: scale(1.08);
        }

        .velo-tarjeta {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: var(--velo-estilo);
        }

        .contenido-tarjeta {
            position: relative;
            z-index: 2;
        }

        @keyframes revelarTarjeta {
            from { opacity: 0; transform: translateY(28px) scale(0.96); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .etiqueta-estilo {
            display: inline-block;
            font-size: 0.76rem;
            letter-spacing: 2.2px;
            text-transform: uppercase;
            color: var(--dorado);
            border: 1px solid rgba(247, 207, 94, 0.45);
            background: rgba(0, 0, 0, 0.42);
            padding: 5px 15px;
            border-radius: 999px;
            margin-bottom: 14px;
            font-weight: 600;
            display: none !important;
            /*
            visibility: hidden;
            */
        }

        .titulo-navidad {
          font-size: 2.50rem;
            font-family: 'Great Vibes', cursive;
            font-size: clamp(3rem, 7.5vw, 4.6rem);
            line-height: 1.05;
            color: var(--dorado);
            text-shadow: 0 2px 24px rgba(0, 0, 0, 0.85);
        }

        .destinatario {
            font-family: 'Cinzel', serif;
            font-size: clamp(1.85rem, 4.8vw, 2.9rem);
            color: #ffffff;
            margin: 4px 0 18px;
            text-shadow: 0 2px 18px rgba(0, 0, 0, 0.85);
            animation: brillarNombre 3.2s ease-in-out infinite;
        }

        @keyframes brillarNombre {
            0%, 100% { text-shadow: 0 2px 14px rgba(0, 0, 0, 0.8); }
            50% { text-shadow: 0 0 24px rgba(247, 207, 94, 0.55); }
        }

        .texto-saludo {
            font-size: 1.50rem;
            line-height: 1.75;
            color: #f8f5ee;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.85);
            max-width: 540px;
            margin: 0 auto 18px;
        }

        .firma-saludo {
            font-family: 'Cinzel', serif;
            color: var(--dorado);
            font-size: 1.50rem;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.85);
            margin-bottom: 22px;
        }

        /* Slider dentro de la tarjeta */
        .slider-tarjeta {
            position: relative;
            max-width: 390px;
            margin: 0 auto 24px;
            border-radius: 22px;
            overflow: hidden;
            border: 1.5px solid rgba(247, 207, 94, 0.48);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.55);
            background: rgba(0, 0, 0, 0.45);
            display: none !important;
            /*
            visibility: hidden;
            */
        }

        .diapositiva {
            display: none;
            animation: desvanecerSlide 0.75s ease;
        }

        .diapositiva.activa {
            display: block;
        }

        @keyframes desvanecerSlide {
            from { opacity: 0.25; transform: scale(0.98); }
            to   { opacity: 1; transform: scale(1); }
        }

        .diapositiva img {
            display: block;
            width: 100%;
            height: 320px;
            object-fit: cover;
            filter: var(--filtro-estilo);
        }

        .controles-slider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 10px 14px;
            background: rgba(0, 0, 0, 0.68);
        }

        .btn-mini {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-mini:hover {
            background: var(--dorado);
            color: #171207;
        }

        .indicador-slide {
            font-size: 0.8rem;
            color: #f3e8cf;
            min-width: 145px;
        }

        .acciones {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center; 
             visibility: hidden;
            /*display: none !important;*/
        }

        .btn {
            border: none;
            border-radius: 12px;
            padding: 11px 18px;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: transform 0.2s ease;
        }

        .btn:hover { transform: translateY(-2px); }

        .btn-wsp {
            background: #25d366;
            color: #072412;
        }

        .btn-png {
            background: linear-gradient(135deg, #ffe07d, #d89e24);
            color: #171207;
        }

        .btn-volver {
            background: rgba(0, 0, 0, 0.52);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.28);
        }

        .btn-musica {
            position: fixed;
            bottom: 16px;
            right: 16px;
            z-index: 10001;
            background: rgba(14, 21, 18, 0.92);
            color: var(--dorado);
            border: 1px solid rgba(247, 207, 94, 0.45);
            border-radius: 999px;
            padding: 9px 15px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="velo-oscuro" aria-hidden="true"></div>
    <canvas id="nieve"></canvas>

    <div class="guirnalda" aria-hidden="true">
        <span class="foco"></span><span class="foco"></span><span class="foco"></span>
        <span class="foco"></span><span class="foco"></span><span class="foco"></span>
        <span class="foco"></span><span class="foco"></span><span class="foco"></span>
        <span class="foco"></span>
    </div>

    <div class="esfera esfera-izq" aria-hidden="true"></div>
    <div class="esfera esfera-der" aria-hidden="true"></div>

    <button class="btn-musica" id="btnMusica" onclick="alternarMusica()">🎵 Música Navideña</button>

    <main class="tarjeta-saludo">
        <!-- Capa de fondo de la tarjeta ocupando todo su tamaño -->
        <div class="fondo-tarjeta-slider" aria-hidden="true">
            <?php foreach ($slides as $idx => $s): ?>
                <img class="fondo-tarjeta-img <?= $idx === 0 ? 'activa' : '' ?>"
                     src="<?= htmlspecialchars($s['url'], ENT_QUOTES, 'UTF-8') ?>"
                     alt="">
            <?php endforeach; ?>
        </div>
        <div class="velo-tarjeta" aria-hidden="true"></div>

        <div class="contenido-tarjeta">
            <span class="etiqueta-estilo">🎄 <?= htmlspecialchars($cfgEstilo['nombre'], ENT_QUOTES, 'UTF-8') ?> • Feliz Navidad</span>

<br>
<br>
<br>
            <div class="titulo-navidad">Feliz Navidad</div>
<br>
            <h1 class="destinatario">¡<?= $para ?>!</h1>
<br>
            <p class="texto-saludo">“<?= $msg ?>”</p>
<br>
            <?php if ($de !== ''): ?>
                <p class="firma-saludo">Con mucho cariño, <?= $de ?></p>
            <?php endif; ?>



<br>
<br>
<br>

            <?php if (!empty($slides)): ?>
                <section class="slider-tarjeta" aria-label="Galería navideña del estilo">
                    <?php foreach ($slides as $i => $slide): ?>
                        <div class="diapositiva <?= $i === 0 ? 'activa' : '' ?>"
                             data-titulo="<?= htmlspecialchars($slide['titulo'], ENT_QUOTES, 'UTF-8') ?>">
                            <img src="<?= htmlspecialchars($slide['url'], ENT_QUOTES, 'UTF-8') ?>"
                                 alt="<?= htmlspecialchars($slide['titulo'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    <?php endforeach; ?>

                    <div class="controles-slider">
                        <button type="button" class="btn-mini" onclick="moverSlide(-1)">◀ Anterior</button>
                        <span class="indicador-slide" id="indicadorSlide">Cargando...</span>
                        <button type="button" class="btn-mini" onclick="moverSlide(1)">Siguiente ▶</button>
                    </div>
                </section>
            <?php endif; ?>

            <div class="acciones">
                <a class="btn btn-wsp" target="_blank" rel="noopener"
                   href="https://api.whatsapp.com/send?text=<?= urlencode("🎄 ¡Feliz Navidad, $paraRaw! Mira tu tarjeta animada aquí: $urlSaludo") ?>">
                   📲 Enviar por WhatsApp
                </a>

                <?php if ($tieneImagenPhp): ?>
                    <a class="btn btn-png" href="<?= htmlspecialchars($urlDescarga, ENT_QUOTES, 'UTF-8') ?>">
                        🖼️ Descargar PNG
                    </a>
                <?php endif; ?>

                <a class="btn btn-volver" href="<?= htmlspecialchars($urlEditar, ENT_QUOTES, 'UTF-8') ?>">
                    ✏️ Personalizar otro
                </a>
            </div>
        </div>
    </main>

    <script>
        const slidesTarjeta = Array.from(document.querySelectorAll('.slider-tarjeta .diapositiva'));
        const slidesFondoTarjeta = Array.from(document.querySelectorAll('.fondo-tarjeta-slider .fondo-tarjeta-img'));
        const indicador = document.getElementById('indicadorSlide');
        let indiceActual = 0;

        function mostrarSlide(nuevoIdx) {
            if (!slidesTarjeta.length) return;
            indiceActual = (nuevoIdx + slidesTarjeta.length) % slidesTarjeta.length;

            slidesTarjeta.forEach((slide, i) => {
                slide.classList.toggle('activa', i === indiceActual);
            });

            if (slidesFondoTarjeta.length) {
                slidesFondoTarjeta.forEach((imgFondo, i) => {
                    imgFondo.classList.toggle('activa', i === indiceActual);
                });
            }

            const tituloSlide = slidesTarjeta[indiceActual].getAttribute('data-titulo') || `Imagen ${indiceActual + 1}`;
            if (indicador) {
                indicador.textContent = `${tituloSlide} (${indiceActual + 1}/${slidesTarjeta.length})`;
            }
        }

        function moverSlide(paso) {
            mostrarSlide(indiceActual + paso);
        }

        if (slidesTarjeta.length) {
            mostrarSlide(0);
            setInterval(() => moverSlide(1), 4000);
        }

        // Nieve animada en Canvas
        const lienzo = document.getElementById('nieve');
        const ctx = lienzo.getContext('2d');
        let ancho, alto, copos = [];

        function redimensionar() {
            ancho = lienzo.width = window.innerWidth;
            alto = lienzo.height = window.innerHeight;
        }
        window.addEventListener('resize', redimensionar);
        redimensionar();

        for (let i = 0; i < 85; i++) {
            copos.push({
                x: Math.random() * ancho,
                y: Math.random() * alto,
                r: Math.random() * 3.2 + 1,
                velY: Math.random() * 1.15 + 0.4,
                fase: Math.random() * Math.PI * 2
            });
        }

        function dibujarNieve() {
            ctx.clearRect(0, 0, ancho, alto);
            ctx.fillStyle = 'rgba(255, 250, 230, 0.82)';
            ctx.beginPath();
            for (const c of copos) {
                ctx.moveTo(c.x, c.y);
                ctx.arc(c.x, c.y, c.r, 0, Math.PI * 2);
                c.y += c.velY;
                c.x += Math.sin(c.fase) * 0.45;
                c.fase += 0.015;
                if (c.y > alto) {
                    c.y = -6;
                    c.x = Math.random() * ancho;
                }
            }
            ctx.fill();
            requestAnimationFrame(dibujarNieve);
        }
        dibujarNieve();

        // Música ambiental navideña
        let ctxAudio = null, reproduciendo = false, temporizador = null;
        const melodia = [
            [392.0, 0.55], [440.0, 0.25], [392.0, 0.45], [329.6, 0.9],
            [392.0, 0.55], [440.0, 0.25], [392.0, 0.45], [329.6, 0.9],
            [587.3, 0.75], [587.3, 0.45], [493.9, 0.9],
            [523.3, 0.75], [523.3, 0.45], [392.0, 0.95]
        ];

        function alternarMusica() {
            const boton = document.getElementById('btnMusica');
            if (reproduciendo) {
                reproduciendo = false;
                clearTimeout(temporizador);
                boton.textContent = '🎵 Música Navideña';
                return;
            }
            if (!ctxAudio) {
                ctxAudio = new (window.AudioContext || window.webkitAudioContext)();
            }
            reproduciendo = true;
            boton.textContent = '⏸️ Pausar Música';
            let paso = 0;

            function sonarNota() {
                if (!reproduciendo) return;
                const [frecuencia, duracion] = melodia[paso % melodia.length];
                const osc = ctxAudio.createOscillator();
                const ganancia = ctxAudio.createGain();
                osc.type = 'sine';
                osc.frequency.value = frecuencia;
                ganancia.gain.setValueAtTime(0.07, ctxAudio.currentTime);
                ganancia.gain.exponentialRampToValueAtTime(0.0001, ctxAudio.currentTime + duracion);
                osc.connect(ganancia);
                ganancia.connect(ctxAudio.destination);
                osc.start();
                osc.stop(ctxAudio.currentTime + duracion);
                paso++;
                temporizador = setTimeout(sonarNota, duracion * 760);
            }
            sonarNota();
        }
    </script>
</body>
</html>
