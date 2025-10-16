<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Inspecciones_Email {

    public function __construct() {
        add_filter( 'wp_mail_from', [ $this, 'correo_remitente' ] );
        add_filter( 'wp_mail_from_name', [ $this, 'nombre_remitente' ] );
    }

    public function correo_remitente( $email ) {
        return 'notificaciones@bomberosmadridb31.com';
    }

    public function nombre_remitente( $name ) {
        return 'Bomberos Madrid B31';
    }

    public static function enviar_correo( $id, $correo_usuario, $pdf_path) {
        $to       = 'jeisonortiz0016@gmail.com';
        $subject  = 'Nueva solicitud registrada #' . intval( $id );
        $logo_url = 'https://bomberosmadridb31.com/wp-content/uploads/2020/10/LOGO-NUEVO-3.png';
        $headers  = [ 'Content-Type: text/html; charset=UTF-8' ];

        // Ruta del template
        $template_path = INSPEC_PLUGIN_PATH . 'templates/emails/nueva-solicitud.php';

        if ( file_exists( $template_path ) ) {
            ob_start();
            include $template_path;
            $message = ob_get_clean();
        } else {
            $message = '<p>No se encontró la plantilla del correo.</p>';
        }

         // Si hay PDF, adjuntarlo
        $attachments = [];
        if ($pdf_path && file_exists($pdf_path)) {
            $attachments[] = $pdf_path;
        }

        if ($url_pdf && file_exists($url_pdf)) {
            $attachments[] = $url_pdf;
        }

        wp_mail( $to, $subject, $message, $headers, $attachments );
    }
    
    public static function enviar_correo_inspec( $id, $correo_usuario, $datos, $pdf_path, $url_pdf = null ) {
        $to       = 'jeisonortiz0016@gmail.com';
        $subject  = 'Nueva solicitud registrada #' . intval( $id );
        $logo_url = 'https://bomberosmadridb31.com/wp-content/uploads/2020/10/LOGO-NUEVO-3.png';
        $headers  = [ 'Content-Type: text/html; charset=UTF-8' ];
        
        $lat = $datos['lat'];
        $lng = $datos['lng']; 

        // Ruta del template
        $template_path = INSPEC_PLUGIN_PATH . 'templates/emails/nueva-solicitud-inspec.php';

        if ( file_exists( $template_path ) ) {
            ob_start();
            include $template_path;
            $message = ob_get_clean();
        } else {
            $message = '<p>No se encontró la plantilla del correo.</p>';
        }

         // Si hay PDF, adjuntarlo
        $attachments = [];
        if ($pdf_path && file_exists($pdf_path)) {
            $attachments[] = $pdf_path;
        }

        if ($url_pdf && file_exists($url_pdf)) {
            $attachments[] = $url_pdf;
        }

        wp_mail( $to, $subject, $message, $headers, $attachments );
    }
}
