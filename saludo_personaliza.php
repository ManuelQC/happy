<?php
// index.php
// saludo_personaliza.php
$estilosDisponibles = [
    'noche'   => '✨ Noche Dorada',
    'bosque'  => '🌲 Bosque Festivo',
    'rojo'    => '❤️ Rojo Clásico',
    'festivo' => '🎁 Verde Moderno',
];

$tiposMensaje = [
    'familiar' => [
        'etiqueta' => '✨ Familiar y Cálido',
        'texto'    => 'Que esta Navidad llene tu hogar de paz, abrazos sinceros y momentos que hagan sonreír tu corazón.',
    ],
    'amistad' => [
        'etiqueta' => '🥂 Amistad y Gratitud',
        'texto'    => 'Gracias por hacer este año tan especial. Te deseo unas fiestas llenas de alegría y un Año Nuevo repleto de éxitos.',
    ],
    'pareja' => [
        'etiqueta' => '❤️ Amor y Cariño',
        'texto'    => 'Contigo cada día es un regalo. Que la magia de la Navidad ilumine nuestros sueños y nos siga uniendo.',
    ],
    'corporativo' => [
        'etiqueta' => '💼 Profesional / Clientes',
        'texto'    => 'Agradecemos su confianza durante este año. Les deseamos una Feliz Navidad y un próspero Año Nuevo lleno de logros.',
    ],
    'intercambio' => [
        'etiqueta' => '🎁 Amigo Invisible / Fiesta',
        'texto'    => '¡Llega la hora del brindis y los regalos! Que la suerte navideña traiga risas, sorpresas y mucha alegría.',
    ],
];

$paraActual = htmlspecialchars(trim($_GET['para'] ?? 'Juan Manuel'), ENT_QUOTES, 'UTF-8');
$deActual   = htmlspecialchars(trim($_GET['de'] ?? ''), ENT_QUOTES, 'UTF-8');
$tipoActual = strtolower(trim($_GET['tipo'] ?? 'familiar'));
if (!array_key_exists($tipoActual, $tiposMensaje)) {
    $tipoActual = 'familiar';
}
$estiloActual = strtolower(trim($_GET['estilo'] ?? 'noche'));
if (!array_key_exists($estiloActual, $estilosDisponibles)) {
    $estiloActual = 'noche';
}
$msgActual = htmlspecialchars(trim($_GET['msg'] ?? $tiposMensaje[$tipoActual]['texto']), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎄 Crear Saludo Navideño Personalizado</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dorado: #f7cf5e;
            --fondo-a: #1a2e25;
            --fondo-b: #08120e;
            --panel: rgba(14, 24, 20, 0.84);
            --borde: rgba(247, 207, 94, 0.35);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at 50% 0%, var(--fondo-a), var(--fondo-b) 78%);
            color: #fcfaf5;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }

        .contenedor-form {
            width: 100%;
            max-width: 660px;
            background: var(--panel);
            backdrop-filter: blur(16px);
            border: 1.5px solid var(--borde);
            border-radius: 26px;
            padding: 36px 28px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.55);
        }

        .badge {
            display: inline-block;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--dorado);
            border: 1px solid rgba(247, 207, 94, 0.35);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        h1 {
            font-family: 'Cinzel', serif;
            font-size: clamp(1.6rem, 4vw, 2.2rem);
            color: var(--dorado);
            margin-bottom: 6px;
        }

        .sub {
            color: #d8d2c5;
            font-size: 0.95rem;
            margin-bottom: 24px;
        }

        .form-grid {
            display: grid;
            gap: 16px;
        }

        .fila-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        @media (max-width: 560px) {
            .fila-2 { grid-template-columns: 1fr; }
            .contenedor-form { padding: 26px 18px; }
        }

        label {
            display: block;
            font-size: 0.84rem;
            font-weight: 600;
            color: #f3e8cf;
            margin-bottom: 6px;
        }

        input, select, textarea {
            width: 100%;
            background: rgba(0, 0, 0, 0.32);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 11px 14px;
            color: #ffffff;
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s ease;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--dorado);
        }

        select option {
            background: #13221c;
            color: #ffffff;
        }

        .selector-estilos {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        @media (max-width: 560px) {
            .selector-estilos { grid-template-columns: repeat(2, 1fr); }
        }

        .opcion-estilo input {
            display: none;
        }

        .opcion-estilo span {
            display: block;
            text-align: center;
            padding: 10px 8px;
            border-radius: 11px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.18);
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .opcion-estilo input:checked + span {
            background: var(--dorado);
            color: #171207;
            border-color: var(--dorado);
        }

        .btn-generar {
            margin-top: 8px;
            width: 100%;
            border: none;
            border-radius: 14px;
            padding: 14px 22px;
            background: linear-gradient(135deg, #ffe07d, #d89e24);
            color: #171207;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 26px rgba(247, 207, 94, 0.25);
            transition: transform 0.2s ease;
        }

        .btn-generar:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <main class="contenedor-form">
        <span class="badge">🎄 Estudio de Saludos Navideños</span>
        <h1>Personaliza tu Tarjeta</h1>
        <p class="sub">Elige el tipo de mensaje, el estilo del fondo y genera tu tarjeta animada.</p>

        <form action="saludo.php" method="GET" class="form-grid" id="formSaludo">
            <div class="fila-2">
                <div>
                    <label for="para">¿Para quién es el saludo?</label>
                    <input type="text" id="para" name="para" value="<?= $paraActual ?>" maxlength="45" placeholder="Ej. Juan Manuel" required>
                </div>
                <div>
                    <label for="de">¿Quién envía el saludo? (opcional)</label>
                    <input type="text" id="de" name="de" value="<?= $deActual ?>" maxlength="45" placeholder="Ej. Familia Quispe">
                </div>
            </div>

            <div>
                <label for="tipo">Tipo de mensaje</label>
                <select id="tipo" name="tipo" onchange="cambiarTipoMensaje(this.value)">
                    <?php foreach ($tiposMensaje as $clave => $info): ?>
                        <option value="<?= $clave ?>" <?= $tipoActual === $clave ? 'selected' : '' ?>>
                            <?= htmlspecialchars($info['etiqueta'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Estilo visual y fondo de la tarjeta</label>
                <div class="selector-estilos">
                    <?php foreach ($estilosDisponibles as $clave => $etiqueta): ?>
                        <label class="opcion-estilo">
                            <input type="radio" name="estilo" value="<?= $clave ?>" <?= $estiloActual === $clave ? 'checked' : '' ?>>
                            <span><?= $etiqueta ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <label for="msg">Mensaje (puedes ajustarlo a tu gusto)</label>
                <textarea id="msg" name="msg" rows="3" maxlength="190"><?= $msgActual ?></textarea>
            </div>

            <button type="submit" class="btn-generar">✨ Generar Tarjeta Animada</button>
        </form>
    </main>

    <script>
        const mensajesPorTipo = <?= json_encode(
            array_map(fn($item) => $item['texto'], $tiposMensaje),
            JSON_UNESCAPED_UNICODE
        ) ?>;

        let mensajeEditadoManualmente = false;

        document.getElementById('msg').addEventListener('input', () => {
            mensajeEditadoManualmente = true;
        });

        function cambiarTipoMensaje(tipo) {
            if (!mensajesPorTipo[tipo]) return;
            const campoMsg = document.getElementById('msg');
            if (!mensajeEditadoManualmente || campoMsg.value.trim() === '') {
                campoMsg.value = mensajesPorTipo[tipo];
                mensajeEditadoManualmente = false;
            }
        }
    </script>
</body>
</html>
