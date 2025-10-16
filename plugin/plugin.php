<?php
/**
 * Plugin Name: Inspecciones Plugin
 * Description: Un plugin para gestionar inspecciones.
 * Version: 1.0.0
 * Author: Jeisson Ortiz
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Seguridad
}

// Definir constantes del plugin
define( 'INSPEC_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'INSPEC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Cargar archivos necesarios
require_once INSPEC_PLUGIN_PATH . 'includes/class-inspecciones-api.php';
require_once INSPEC_PLUGIN_PATH . 'includes/class-inspecciones-email.php';
require_once INSPEC_PLUGIN_PATH . 'includes/class-inspecciones-frontend.php';
require_once INSPEC_PLUGIN_PATH . 'includes/class-inspecciones-pdf.php';
    
// Inicializar el plugin
add_action( 'plugins_loaded', function() {
    new Inspecciones_API();
    new Inspecciones_Email();
    new Inspecciones_Frontend();
    new Inspecciones_PDF();
});