
<?php
/**
 * Template del correo de nueva solicitud
 *
 * Variables disponibles:
 * - $id              → ID de la solicitud
 * - $correo_usuario  → correo del solicitante
 * - $logo_url        → URL del logo
 */
?>

<div style="font-family: Arial, sans-serif; background-color:#f4f4f4; padding:20px;">
    <div
        style="max-width:600px; margin:0 auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.1);">

        <!-- Encabezado -->
        <div style="background:#E3102C; padding:20px; text-align:center;">
            <h1 style="color:#fff; margin:0; font-size:22px;">Cuerpo de Bomberos Voluntarios Madrid B31</h1>
        </div>
        <p style="font-size:13px; color:#777; text-align:center;">Este mensaje es automático, por favor no responder.
        </p>

        <!-- Cuerpo -->
        <div style="padding:20px; color:#333; text-align:left;">
            <p style="font-size:16px; margin:0 0 10px 0;">Hola,</p>
            <p style="font-size:16px; margin:0 0 15px 0; color:#5a005a;">
                ¡Hemos recibido una <strong>solicitud</strong> de inspección a través del sistema!.
            </p>
            <p style="font-size:15px; line-height:1.5; margin:0 0 20px 0;">
               Encontrara los datos en los archivos adjuntos
            </p>
            <p style="font-size:15px; line-height:1.5; margin:0 0 20px 0;">
                Coordenadas: <?php echo esc_html( $lat );?>,<?php echo esc_html( $lng );?>
            </p>
            <!-- Número de inspección -->
            <p style="font-size:20px; font-weight:bold; color:#E3102C; text-align:center; margin:20px 0;">
                N° de radicado <span style="font-size:26px;"> <?php echo esc_html( $id ); ?></span>
            </p>
            <!-- Botón -->
            <div style="margin:20px 0; text-align:center;">
                <a href="https://bomberosmadridb31.com/comprobar-inspeccion/?id=<?php echo esc_html( $id ); ?>"
                    style="background:#E3102C; color:#fff; padding:12px 25px; border-radius:5px; text-decoration:none; font-weight:bold; font-size:15px;">
                    Ver Solicitud
                </a>
                <a href="www.google.com/maps/search/?api=1&query=<?php echo esc_html( $lat );?>,<?php echo esc_html( $lng );?>"
                    style="background:#E3102C; color:#fff; padding:12px 25px; border-radius:5px; text-decoration:none; font-weight:bold; font-size:15px;">
                    Ver en el mapa
                </a>
            </div>

            <!-- Logo centrado -->
            <div style="text-align:center; margin:20px 0;">
                <img src="<?php echo esc_url( $logo_url ); ?>" alt="Bomberos Madrid B31"
                    style="max-width:180px; background:#fff; padding:10px; border-radius:10px; display:inline-block;">
            </div>
            <div style="background:#333; color:#fff; text-align:center; padding:15px; font-size:13px;">
                © <?php echo date("Y"); ?> Bomberos Madrid B31 - Todos los derechos reservados
            </div>
        </div>
    </div>
</div>