<?php
if (! defined('ABSPATH')) exit; // Seguridad

class Inspecciones_API
{
    public function __construct()
    {
        add_action('rest_api_init', [$this, 'registrar_ruta']);
    }

    public function registrar_ruta()
    {
        register_rest_route('formulario/v1', '/enviar', [
            'methods' => 'POST',
            'callback' => [$this, 'enviar_formulario_appsheet'],
            'permission_callback' => '__return_true',
        ]);
    }

    function enviar_formulario_appsheet(WP_REST_Request $request)
    {
        $datos = $request;
		error_log(print_r($datos, true)); // Para ver qué archivos llegaron
        $body = [
            "razon_social"           => sanitize_text_field($datos['razon_social']),
            "representante_legal"    => sanitize_text_field($datos['representante_legal']),
            "nombre_comercial"       => sanitize_text_field($datos['nombre_comercial']),
            "nit"                    => sanitize_text_field($datos['nit']),
            "direccion"              => sanitize_text_field($datos['direccion']),
            "barrio"                => sanitize_text_field($datos['barrios']),
            "lat"                    => sanitize_text_field($datos['lat']),
            "lng"                    => sanitize_text_field($datos['lng']),
            "telefono_contacto"      => sanitize_text_field($datos['telefono_contacto']),
            "nombre_contacto"        => sanitize_text_field($datos['nombre_contacto']),
            "correo_contacto"        => sanitize_text_field($datos['correo_contacto']),
            "correo_confirmacion"    => sanitize_text_field($datos['correo_confirmacion']),
            "numero_empleados"       => intval($datos['numero_empleados']),
            "codigo_ciiu"    => sanitize_text_field($datos['actividad_economica']),
            "area_establecimiento"   => sanitize_text_field($datos['area_establecimiento']),
            "uso_suelos"             => sanitize_text_field($datos['uso_suelos']),
            "camara_comercio"        => sanitize_text_field($datos['camara_comercio']),
            "materiales_peligrosos"  => sanitize_text_field($datos['materiales_peligrosos']),
            "plan_emergencias"       => sanitize_text_field($datos['plan_emergencias']),
            "brigada_emergencias"    => sanitize_text_field($datos['brigada_emergencias']),
			"fechaHora" => sanitize_text_field($datos['fechaHora']),
        ];
		
        $url = "https://script.google.com/macros/s/AKfycbyEJe9q0DoxQub54oAVF_fpXQ-LUU5Su5AqThLLvlf3XnP5O6lw1azamJhfYp1Oh40PnA/exec";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
        $response = curl_exec($ch);

        curl_close($ch);

        $result = json_decode($response, true);

        if (isset($result['id'])) {

            $pdf_path = Inspecciones_PDF::generar_pdf([
                'Numero de radicado'      => $result['id'],
                'Razón Social'            => $body['razon_social'],
                'Representante Legal'     => $body['representante_legal'],
                'Nombre Comercial'        => $body['nombre_comercial'],
                'Nit'                     => $body['nit'],
                'Dirección'               => $body['direccion'],
                'Barrio o Vereda'         => $body['barrio'],
                'Latitud'                 => $body['lat'],
                'Longitud'                => $body['lng'],
                'Teléfono Contacto'       => $body['telefono_contacto'],
                'Nombre Contacto'         => $body['nombre_contacto'],
                'Correo Contacto'         => $body['correo_contacto'],
                'Número Empleados'        => $body['numero_empleados'],
                'Actividad Económica (CIIU)' => $body['codigo_ciiu'],
                'Área del Establecimiento' => $body['area_establecimiento'],
                'Uso de Suelos'           => $body['uso_suelos'],
                'Cámara de Comercio'      => $body['camara_comercio'],
                'Materiales Peligrosos'   => $body['materiales_peligrosos'],
                'Plan de Emergencias'     => $body['plan_emergencias'],
                'Brigada de Emergencias'  => $body['brigada_emergencias'],
				'Fecha y hora de aceptación de terminos y condiciones' => $body['fechaHora'],
            ]);
			
			$archivos = $request->get_file_params();
			$archivos_subidos = [];
			foreach ($archivos as $key => $file) {
				if (!empty($file['name']) && $file['size'] > 0) {
					// Subir a carpeta temporal usando wp_upload_bits o wp_handle_upload
					$contenido = file_get_contents($file['tmp_name']);
					$upload = wp_upload_bits($file['name'], null, $contenido);
					if (!$upload['error']) {
						$archivos_subidos[$key] = $upload['file']; 
					}
				}
			}

			if (!empty($archivos_subidos)) {
				$pdf_instance = new Inspecciones_PDF();
				$url_pdf = $pdf_instance->unir_pdfs_y_imagenes($archivos_subidos, $result['id']);
				error_log('PDF combinado creado en: ' . $url_pdf); 
			} else {
				error_log('No se subieron archivos, PDF no se pudo crear.');
			}
			
			foreach ($archivos_subidos as $archivo) {
				if (file_exists($archivo)) {
					unlink($archivo); // elimina el archivo
				}
			}
			$coordenadas = ['lat' => $body['lat'],'lng'=>$body['lng']];
			
			$archivos_subidos = [];
            $email = new Inspecciones_Email();
            $email->enviar_correo($result['id'], $body['correo_contacto'], $pdf_path);
           	$email->enviar_correo_inspec($result['id'], $body['correo_contacto'], $coordenadas, $pdf_path, $url_pdf ?? null);
            return rest_ensure_response([
                "success" => true,
                "id" => $result['id'],
            ]);
        } else {
            return rest_ensure_response([
                "success" => false,
                "error" => "No se encontró ID en la respuesta",
            ]);
        }
    }
}
