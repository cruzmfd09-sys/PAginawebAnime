<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once "i18n.php";

// Función para mantener parámetros actuales al cambiar idioma
function getUrlWithLang($langCode) {
    $params = $_GET;
    $params['lang'] = $langCode;
    return '?' . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($lang); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars(__('titulo')); ?></title>
    <style>
        /* Estilos generales de la temática Anime / Neón */
        body {
            background-color: #0d0e15;
            color: #f1f1f1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            transition: transform 0.2s ease, zoom 0.2s ease;
            transform-origin: top center;
        }

        /* Barra Superior (Idiomas + Controles de Zoom) */
        .top-language-bar {
            background-color: #08090f;
            border-bottom: 1px solid #ff2a85;
            padding: 6px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            flex-wrap: wrap;
            gap: 10px;
        }

        .bar-left, .bar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-language-bar label {
            color: #ff2a85;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .language-selector {
            background-color: #161824;
            color: #ffffff;
            border: 1px solid #ff2a85;
            border-radius: 4px;
            padding: 4px 8px;
            cursor: pointer;
            outline: none;
            font-weight: bold;
        }

        .language-selector option {
            background-color: #161824;
            color: #ffffff;
        }

        /* Estilos de Botones de Zoom */
        .zoom-controls {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .zoom-btn {
            background-color: #161824;
            color: #ff2a85;
            border: 1px solid #ff2a85;
            border-radius: 4px;
            padding: 4px 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.2s;
        }

        .zoom-btn:hover {
            background-color: #ff2a85;
            color: #ffffff;
            box-shadow: 0 0 8px #ff2a85;
        }

        .zoom-display {
            color: #7597de;
            font-weight: bold;
            min-width: 45px;
            text-align: center;
        }

        /* Encabezado */
        .header-anime {
            background: linear-gradient(135deg, #2b1055, #7597de);
            border-bottom: 4px solid #ff2a85;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(255, 42, 133, 0.4);
        }

        .header-anime h1 {
            color: #ffffff;
            font-size: 3rem;
            margin: 0;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
            letter-spacing: 2px;
        }

        /* Menú de navegación superior */
        .nav-anime {
            background-color: #1a1c29;
            border-bottom: 2px solid #ff2a85;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 0;
            flex-wrap: wrap;
        }

        .nav-anime a {
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            font-weight: bold;
            transition: 0.3s;
        }

        .nav-anime a:hover {
            color: #ff2a85;
            text-shadow: 0 0 8px #ff2a85;
        }

        /* Contenedor principal */
        .main-container {
            display: flex;
            max-width: 1200px;
            margin: 30px auto;
            gap: 20px;
            padding: 0 20px;
        }

        /* Barra lateral */
        .sidebar {
            flex: 1;
            background-color: #161824;
            border: 2px solid #2b1055;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
            max-height: 800px;
            overflow-y: auto;
        }

        .sidebar::-webkit-scrollbar {
            width: 8px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: #ff2a85;
            border-radius: 4px;
        }

        .sidebar h3 {
            color: #ff2a85;
            border-bottom: 2px solid #ff2a85;
            padding-bottom: 5px;
            margin-top: 0;
        }

        .sidebar ul {
            padding-left: 20px;
            margin: 5px 0 15px 0;
        }

        .sidebar li {
            margin-bottom: 6px;
        }

        .sidebar a {
            color: #b8c1ec;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s;
        }

        .sidebar a:hover {
            color: #ff2a85;
            text-decoration: underline;
        }

        /* Contenido central */
        .content-area {
            flex: 2;
            background-color: #161824;
            border: 2px solid #ff2a85;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(255, 42, 133, 0.2);
        }

        .content-area h2 {
            color: #ff2a85;
            margin-top: 0;
        }

        .autores-box {
            background-color: #1f2232;
            border-left: 4px solid #ff2a85;
            padding: 12px;
            margin: 15px 0;
            font-size: 0.95rem;
            border-radius: 0 6px 6px 0;
        }

        .seccion-destacada {
            background: linear-gradient(90deg, #ff2a85, #7597de);
            color: #fff;
            padding: 12px;
            text-align: center;
            font-weight: bold;
            border-radius: 6px;
            margin-top: 25px;
            box-shadow: 0 0 10px rgba(255, 42, 133, 0.4);
        }

        /* Pie de página */
        .footer-anime {
            background-color: #12131c;
            color: #888;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
            border-top: 2px solid #2b1055;
        }
    </style>
    <!-- Google Translate Script -->
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'es',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
</head>

<body>

    <!-- BARRA SUPERIOR DE IDIOMAS Y ZOOM -->
    <div class="top-language-bar">
        <!-- Control de Zoom a la izquierda -->
        <div class="bar-left">
            <label>🔍 Zoom:</label>
            <div class="zoom-controls">
                <button class="zoom-btn" onclick="cambiarZoom(-0.1)" title="Alejar (-)">🔍 -</button>
                <span id="zoomNivel" class="zoom-display">100%</span>
                <button class="zoom-btn" onclick="cambiarZoom(0.1)" title="Acercar (+)">🔍 +</button>
                <button class="zoom-btn" onclick="resetearZoom()" title="Restablecer">↺ Reset</button>
            </div>
        </div>

        <!-- Selector de Idiomas a la derecha -->
        <div class="bar-right">
            <label for="lang-select">🌐 <?php echo htmlspecialchars(__('cambiar_idioma')); ?>:</label>
            
            <select id="lang-select" class="language-selector" onchange="location = this.value;">
                <option value="<?php echo getUrlWithLang('es'); ?>" <?php echo $lang == 'es' ? 'selected' : ''; ?>>🇪🇸 Español</option>
                <option value="<?php echo getUrlWithLang('en'); ?>" <?php echo $lang == 'en' ? 'selected' : ''; ?>>🇺🇸 English</option>
                <option value="<?php echo getUrlWithLang('fr'); ?>" <?php echo $lang == 'fr' ? 'selected' : ''; ?>>🇫🇷 Français</option>
                <option value="<?php echo getUrlWithLang('de'); ?>" <?php echo $lang == 'de' ? 'selected' : ''; ?>>🇩🇪 Deutsch</option>
                <option value="<?php echo getUrlWithLang('it'); ?>" <?php echo $lang == 'it' ? 'selected' : ''; ?>>🇮🇹 Italiano</option>
                <option value="<?php echo getUrlWithLang('pt'); ?>" <?php echo $lang == 'pt' ? 'selected' : ''; ?>>🇵🇹 Português</option>
                <option value="<?php echo getUrlWithLang('ja'); ?>" <?php echo $lang == 'ja' ? 'selected' : ''; ?>>🇯🇵 日本語</option>
                <option value="<?php echo getUrlWithLang('zh'); ?>" <?php echo $lang == 'zh' ? 'selected' : ''; ?>>🇨🇳 中文</option>
            </select>

            <div id="google_translate_element" style="display:inline-block;"></div>
        </div>
    </div>

    <!-- Script de Funcionalidad del Zoom -->
    <script>
    let nivelZoom = 1;

    function aplicarZoom() {
        // Compatibilidad con navegadores modernos (CSS zoom / transform)
        if ('zoom' in document.body.style) {
            document.body.style.zoom = nivelZoom;
        } else {
            document.body.style.transform = `scale(${nivelZoom})`;
        }
        document.getElementById('zoomNivel').textContent = Math.round(nivelZoom * 100) + '%';
    }

    function cambiarZoom(delta) {
        let nuevoZoom = nivelZoom + delta;
        // Limita el zoom entre 50% y 200%
        if (nuevoZoom >= 0.5 && nuevoZoom <= 2.0) {
            nivelZoom = parseFloat(nuevoZoom.toFixed(1));
            aplicarZoom();
        }
    }

    function resetearZoom() {
        nivelZoom = 1;
        aplicarZoom();
    }
    </script>

    <!-- ENCABEZADO -->
    <div class="header-anime">
        <h1>✨ <?php echo htmlspecialchars(__('titulo')); ?> ✨</h1>
    </div>

    <!-- MENÚ DE NAVEGACIÓN SUPERIOR -->
    <div class="nav-anime">
        <a href="index.php"><?php echo htmlspecialchars(__('inicio')); ?></a>
        <a href="#"><?php echo htmlspecialchars(__('servicios')); ?></a>
        <a href="index.php?accion=galeria"><?php echo htmlspecialchars(__('galeria')); ?></a>
        <a href="#"><?php echo htmlspecialchars(__('contacto')); ?></a>
    </div>

    <!-- CONTENEDOR GENERAL -->
    <div class="main-container">

        <!-- BARRA LATERAL -->
        <div class="sidebar">
            <ul>
                <li><strong><a href="index.php" style="color: #fff; font-size: 1rem;"><?php echo htmlspecialchars(__('inicio')); ?></a></strong></li>
            </ul>
            <br>

            <h3><?php echo htmlspecialchars(__('tablas')); ?></h3>
            <ul>
                <li><a href="index.php?accion=veranimadores">Tabla: ANIMADORES</a></li>
                <li><a href="index.php?accion=verbiomas">Tabla: BIOMAS</a></li>
                <li><a href="index.php?accion=verarcos">Tabla: ARCOS</a></li>
                <li><a href="index.php?accion=verartistas">Tabla: ARTISTAS</a></li>
                <li><a href="index.php?accion=verasignaturas">Tabla: ASIGNATURAS</a></li>
                <li><a href="index.php?accion=verautores">Tabla: AUTORES</a></li>
                <li><a href="index.php?accion=verbandas_sonoras">Tabla: BANDAS_SONORAS</a></li>
                <li><a href="index.php?accion=vercolaboraciones">Tabla: COLABORACIONES</a></li>
                <li><a href="index.php?accion=verdemografias">Tabla: DEMOGRAFIAS</a></li>
                <li><a href="index.php?accion=verdisenios">Tabla: DISENIOS</a></li>
                <li><a href="index.php?accion=verdoblajes">Tabla: DOBLAJES</a></li>
                <li><a href="index.php?accion=verempresas_de_licenciamientos">Tabla: EMPRESA_DE_LICENCIAMIENTOS</a></li>
                <li><a href="index.php?accion=verestudios">Tabla: ESTUDIOS</a></li>
                <li><a href="index.php?accion=verfandoms">Tabla: FANDOMS</a></li>
                <li><a href="index.php?accion=vergeneros">Tabla: GENEROS</a></li>
                <li><a href="index.php?accion=verguionistas">Tabla: GUIONISTAS</a></li>
                <li><a href="index.php?accion=verherramientas">Tabla: HERRAMIENTAS</a></li>
                <li><a href="index.php?accion=veridiomas">Tabla: IDIOMAS</a></li>
                <li><a href="index.php?accion=verintros">Tabla: INTROS</a></li>
                <li><a href="index.php?accion=vermangas">Tabla: MANGAS</a></li>
                <li><a href="index.php?accion=vermercancias">Tabla: MERCANCIAS</a></li>
                <li><a href="index.php?accion=verpaises">Tabla: PAISES</a></li>
                <li><a href="index.php?accion=verpeliculas">Tabla: PELICULAS</a></li>
                <li><a href="index.php?accion=verpersonajes">Tabla: PERSONAJES</a></li>
                <li><a href="index.php?accion=verplataformas">Tabla: PLATAFORMAS</a></li>
                <li><a href="index.php?accion=verpoderes">Tabla: PODERES</a></li>
                <li><a href="index.php?accion=verpresupuestos">Tabla: PRESUPUESTOS</a></li>
                <li><a href="index.php?accion=vertemporadas">Tabla: TEMPORADAS</a></li>
                <li><a href="index.php?accion=vertipo_personajes">Tabla: TIPO_PERSONAJES</a></li>
                <li><a href="index.php?accion=vertitulos">Tabla: TITULOS</a></li>
                <li><a href="index.php?accion=vertramas">Tabla: TRAMAS</a></li>
                <li><a href="index.php?accion=vervaloraciones">Tabla: VALORACIONES</a></li>
                <li><a href="index.php?accion=verventas">Tabla: VENTAS</a></li>
            </ul>

            <hr style="border-color: #2b1055;">

            <h3><?php echo htmlspecialchars(__('formularios')); ?></h3>
            <ul>
                <li><a href="index.php?accion=formularioanimadores">Formulario: ANIMADORES</a></li>
                <li><a href="index.php?accion=formulariobiomas">Formulario: BIOMAS</a></li>
                <li><a href="index.php?accion=formularioarcos">Formulario: ARCOS</a></li>
                <li><a href="index.php?accion=formularioartistas">Formulario: ARTISTAS</a></li>
                <li><a href="index.php?accion=formularioasignaturas">Formulario: ASIGNATURAS</a></li>
                <li><a href="index.php?accion=formularioautores">Formulario: AUTORES</a></li>
                <li><a href="index.php?accion=formulariobandas_sonoras">Formulario: BANDAS_SONORAS</a></li>
                <li><a href="index.php?accion=formulariocolaboraciones">Formulario: COLABORACIONES</a></li>
                <li><a href="index.php?accion=formulariodemografias">Formulario: DEMOGRAFIAS</a></li>
                <li><a href="index.php?accion=formulariodisenios">Formulario: DISENIOS</a></li>
                <li><a href="index.php?accion=formulariodoblajes">Formulario: DOBLAJES</a></li>
                <li><a href="index.php?accion=formularioempresas_de_licenciamientos">Formulario: EMPRESA_DE_LICENCIAMIENTOS</a></li>
                <li><a href="index.php?accion=formularioestudios">Formulario: ESTUDIOS</a></li>
                <li><a href="index.php?accion=formulariofandoms">Formulario: FANDOMS</a></li>
                <li><a href="index.php?accion=formulariogeneros">Formulario: GENEROS</a></li>
                <li><a href="index.php?accion=formularioguionistas">Formulario: GUIONISTAS</a></li>
                <li><a href="index.php?accion=formularioherramientas">Formulario: HERRAMIENTAS</a></li>
                <li><a href="index.php?accion=formularioidiomas">Formulario: IDIOMAS</a></li>
                <li><a href="index.php?accion=formulariointros">Formulario: INTROS</a></li>
                <li><a href="index.php?accion=formulariomangas">Formulario: MANGAS</a></li>
                <li><a href="index.php?accion=formulariomercancias">Formulario: MERCANCIAS</a></li>
                <li><a href="index.php?accion=formulariopaises">Formulario: PAISES</a></li>
                <li><a href="index.php?accion=formulariopeliculas">Formulario: PELICULAS</a></li>
                <li><a href="index.php?accion=formulariopersonajes">Formulario: PERSONAJES</a></li>
                <li><a href="index.php?accion=formularioplataformas">Formulario: PLATAFORMAS</a></li>
                <li><a href="index.php?accion=formulariopoderes">Formulario: PODERES</a></li>
                <li><a href="index.php?accion=formulariopresupuestos">Formulario: PRESUPUESTOS</a></li>
                <li><a href="index.php?accion=formulariotemporadas">Formulario: TEMPORADAS</a></li>
                <li><a href="index.php?accion=formulariotipo_personajes">Formulario: TIPO_PERSONAJES</a></li>
                <li><a href="index.php?accion=formulariotitulos">Formulario: TITULOS</a></li>
                <li><a href="index.php?accion=formulariotramas">Formulario: TRAMAS</a></li>
                <li><a href="index.php?accion=formulariovaloraciones">Formulario: VALORACIONES</a></li>
                <li><a href="index.php?accion=formularioventas">Formulario: VENTAS</a></li>
            </ul>
        </div>

        <!-- CONTENIDO CENTRAL -->
        <div class="content-area">
            <div align="center">
                <img src="IMAGENES/logo.png" width="300" style="border-radius: 10px; box-shadow: 0 0 15px rgba(255,42,133,0.5);" alt="Logo">
            </div>

            <h2><?php echo htmlspecialchars(__('bienvenidos')); ?></h2>
            <p><?php echo htmlspecialchars(__('estadia')); ?></p>
            
            <div class="autores-box">
                <strong><?php echo htmlspecialchars(__('autores')); ?>:</strong> Figueroa Diaz Cruz Manuel, Osman Eliasib Suastes Aviles, Espinoza Torres Jesus David, De La Cruz Motelongo Axel Alexander
            </div>

            <div class="seccion-destacada">
                <?php echo htmlspecialchars(__('seccion_destacada')); ?>
            </div>

            <div style="margin-top: 20px;">