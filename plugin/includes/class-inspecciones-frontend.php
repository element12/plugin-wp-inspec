<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Inspecciones_Frontend {
    public function __construct() {
        add_shortcode( 'formulario_inspeccion', [ $this, 'mostrar_formulario' ] );
    }

    public function mostrar_formulario() {

        // Ruta del JSON dentro del plugin
        $json_path = INSPEC_PLUGIN_PATH . 'assets/data/barrios.json';
        $opciones = [];

        if (file_exists($json_path)) {
            $contenido = file_get_contents($json_path);
            $barrios = json_decode($contenido, true);
        }

        ob_start();
        include INSPEC_PLUGIN_PATH . 'templates/form/crear-inspeccion.php';
        return ob_get_clean();
    }
}