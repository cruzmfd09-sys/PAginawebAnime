<?php
// i18n.php - Manejo de traducciones e idiomas
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$idiomasDisponibles = ['es', 'en', 'fr', 'de', 'it', 'pt', 'ja', 'zh'];

if (isset($_GET['lang']) && in_array(strtolower($_GET['lang']), $idiomasDisponibles)) {
    $_SESSION['lang'] = strtolower($_GET['lang']);
}

$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'es';

$diccionario = [
    'es' => [
        'titulo' => 'Base De Datos Anime',
        'inicio' => 'Inicio',
        'servicios' => 'Servicios',
        'galeria' => 'Galería',
        'contacto' => 'Contacto',
        'tablas' => 'TABLAS',
        'formularios' => 'FORMULARIOS',
        'bienvenidos' => 'BIENVENIDOS A:',
        'bienvenida' => 'Bienvenido al menú principal',
        'subtitulo' => 'BASE DE DATOS RELACIONALES / PROYECTO / Anime',
        'estadia' => 'Base De Datos Anime. Disfrute su estadía.',
        'autores' => 'Autores',
        'seccion_destacada' => 'SECCIÓN DESTACADA',
        'error_db' => 'Error al eliminar el registro: ',
        'eliminado' => 'Registro eliminado con éxito.',
        'cambiar_idioma' => 'Idioma'
    ],
    'in' => [
        'titulo' => 'Anime Database',
        'inicio' => 'Home',
        'servicios' => 'Services',
        'galeria' => 'Gallery',
        'contacto' => 'Contact',
        'tablas' => 'TABLES',
        'formularios' => 'FORMS',
        'bienvenidos' => 'WELCOME TO:',
        'bienvenida' => 'Welcome to the main menu',
        'subtitulo' => 'RELATIONAL DATABASE / PROJECT / Anime',
        'estadia' => 'Anime Database. Enjoy your stay.',
        'autores' => 'Authors',
        'seccion_destacada' => 'FEATURED SECTION',
        'error_db' => 'Error deleting record: ',
        'eliminado' => 'Record deleted successfully.',
        'cambiar_idioma' => 'Language'
    ],
    'it' => [
        'titulo' => 'Database Anime',
        'inicio' => 'Home',
        'servicios' => 'Servizi',
        'galeria' => 'Galleria',
        'contacto' => 'Contatto',
        'tablas' => 'TABELLE',
        'formularios' => 'MODULI',
        'bienvenidos' => 'BENVENUTI A:',
        'bienvenida' => 'Benvenuti nel menu principale',
        'subtitulo' => 'DATABASE RELAZIONALE / PROGETTO / Anime',
        'estadia' => 'Database Anime. Buona permanenza.',
        'autores' => 'Autori',
        'seccion_destacada' => 'SEZIONE IN EVIDENZA',
        'error_db' => "Errore durante l'eliminazione del registro: ", 
        'eliminado' => 'Registro eliminato con successo.',
        'cambiar_idioma' => 'Lingua'
    ]
   
];

function __($clave) {
    global $diccionario, $lang;
    if (isset($diccionario[$lang][$clave])) {
        return $diccionario[$lang][$clave];
    }
    return isset($diccionario['es'][$clave]) ? $diccionario['es'][$clave] : $clave;
}
?>