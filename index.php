<?php
// index.php
session_start();
require_once "i18n.php";//internacionalizacion

$accion = isset($_GET['accion']) ? trim($_GET['accion']) : '';
$accionLower = strtolower($accion);

// 1. Intercept DELETE
if (stripos($accion, 'DELETE') === 0) {
    $tabla = str_ireplace('DELETE', '', $accion);
    $id = isset($_GET['id']) ? $_GET['id'] : null;
    $campoClave = isset($_GET['campo']) ? $_GET['campo'] : 'id';
    
    if ($id && $tabla) {
        try {
            if (file_exists("conexion.php")) {
                require_once "conexion.php";
            } elseif (file_exists("Conexion.php")) {
                require_once "Conexion.php";
            }
            $sql = "DELETE FROM {$tabla} WHERE {$campoClave} = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id]);
            header("Location: index.php?mensaje=eliminado_exitoso");
            exit();
        } catch (Exception $e) {
            $error_db = $e->getMessage();
        }
    }
}

// 2. Intercept MODIFY
if (stripos($accion, 'MODIFY') === 0) {
    $tabla = str_ireplace('MODIFY', '', $accion);
    $archivoModify = "MODIFY" . $tabla . ".php";
         
    include("menu.php");
    if (file_exists($archivoModify)) {
        include($archivoModify);
    } else {
        include("MODIFY_generico.php"); 
    }
    include("PieDePapina.php");
    exit();
}

// 3. Intercept EDIT
if (stripos($accion, 'EDIT') === 0) {
    $tabla = str_ireplace('EDIT', '', $accion);
    $archivoEdit = "EDIT" . $tabla . ".php";
         
    if (file_exists($archivoEdit)) {
        require_once $archivoEdit;
    } else {
        require_once "EDIT_generico.php";
    }
    exit();
}

// Resto de la aplicación
include("menu.php"); 

if (isset($error_db)) {
    echo "<br><b style='color:red;'>" . __('error_db') . $error_db . "</b>";
} else {
    switch($accionLower){
        case 'galeria':
            include("galeria.php");
            break;
        case 'veranimadores': include("animadores.php"); break;
        case 'formularioanimadores': include("formularioanimadores.php"); break;
        case 'verbiomas': include("biomas.php"); break;
        case 'formulariobiomas': include("formulariobiomas.php"); break;
        case 'verarcos': include("arcos.php"); break;
        case 'formularioarcos': include("formularioarcos.php"); break;
        case 'verartistas': include("artistas.php"); break;
        case 'formularioartistas': include("formularioartistas.php"); break;
        case 'verasignaturas': include("asignaturas.php"); break;
        case 'formularioasignaturas': include("formularioasignaturas.php"); break;
        case 'verautores': include("autores.php"); break;
        case 'formularioautores': include("formularioautores.php"); break;
        case 'verbandas_sonoras': include("bandas_sonoras.php"); break;
        case 'formulariobandas_sonoras': include("formulariobandas_sonoras.php"); break;
        case 'vercolaboraciones': include("colaboraciones.php"); break;
        case 'formulariocolaboraciones': include("formulariocolaboraciones.php"); break;
        case 'verdemografias': include("demografias.php"); break;
        case 'formulariodemografias': include("formulariodemografias.php"); break;
        case 'verdisenios': include("disenios.php"); break;
        case 'formulariodisenios': include("formulariodisenios.php"); break;
        case 'verdoblajes': include("doblajes.php"); break;
        case 'formulariodoblajes': include("formulariodoblajes.php"); break;
        case 'verempresas_de_licenciamientos': include("empresas_de_licenciamientos.php"); break;
        case 'formularioempresas_de_licenciamientos': include("formularioempresas_de_licenciamientos.php"); break;
        case 'verestudios': include("estudios.php"); break;
        case 'formularioestudios': include("formularioestudios.php"); break;
        case 'verfandoms': include("fandoms.php"); break;
        case 'formulariofandoms': include("formulariofandoms.php"); break;
        case 'vergeneros': include("generos.php"); break;
        case 'formulariogeneros': include("formulariogeneros.php"); break;
        case 'verguionistas': include("guionistas.php"); break;
        case 'formularioguionistas': include("formularioguionistas.php"); break;
        case 'verherramientas': include("herramientas.php"); break;
        case 'formularioherramientas': include("formularioherramientas.php"); break;
        case 'veridiomas': include("idiomas.php"); break;
        case 'formularioidiomas': include("formularioidiomas.php"); break;
        case 'verintros': include("intros.php"); break;
        case 'formulariointros': include("formulariointros.php"); break;
        case 'vermangas': include("mangas.php"); break;
        case 'formulariomangas': include("formulariomangas.php"); break;
        case 'verpaises': include("paises.php"); break;
        case 'formulariopaises': include("formulariopaises.php"); break;
        case 'vermercancias': include("mercancias.php"); break;
        case 'formulariomercancias': include("formulariomercancias.php"); break;
        case 'verpeliculas': include("peliculas.php"); break;
        case 'formulariopeliculas': include("formulariopeliculas.php"); break;
        case 'verpersonajes': include("personajes.php"); break;
        case 'formulariopersonajes': include("formulariopersonajes.php"); break;
        case 'vertipo_personajes': include("tipo_personajes.php"); break;
        case 'formulariotipo_personajes': include("formulariotipo_personajes.php"); break;
        case 'verpoderes': include("poderes.php"); break;
        case 'formulariopoderes': include("formulariopoderes.php"); break;
        case 'verpresupuestos': include("presupuestos.php"); break;
        case 'formulariopresupuestos': include("formulariopresupuestos.php"); break;
        case 'verplataformas': include("plataformas.php"); break;
        case 'formularioplataformas': include("formularioplataformas.php"); break;
        case 'vertitulos': include("titulos.php"); break;
        case 'formulariotitulos': include("formulariotitulos.php"); break;
        case 'vertramas': include("tramas.php"); break;
        case 'formulariotramas': include("formulariotramas.php"); break;
        case 'vertemporadas': include("temporadas.php"); break;
        case 'formulariotemporadas': include("formulariotemporadas.php"); break;
        case 'vervaloraciones': include("valoraciones.php"); break;
        case 'formulariovaloraciones': include("formulariovaloraciones.php"); break;
        case 'verventas': include("ventas.php"); break;
        case 'formularioventas': include("formularioventas.php"); break;
        case 'vercanciones': include("canciones.php"); break;
        case 'formulariocanciones': include("formulariocanciones.php"); break;
        default:
            echo "<h2>" . __('bienvenida') . "</h2>";
            echo "<hr>";
            echo "<h2>" . __('subtitulo') . "</h2>";
            break;
    }
}

include("PieDePapina.php");
?>