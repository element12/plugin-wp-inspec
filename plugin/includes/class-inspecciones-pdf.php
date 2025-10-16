<?php
require_once INSPEC_PLUGIN_PATH . 'includes/fpdf/fpdf.php';
require_once INSPEC_PLUGIN_PATH . 'includes/fpdi/autoload.php';

use setasign\Fpdi\Fpdi;

class Inspecciones_PDF
{
    public static function generar_pdf($data)
    {
        $pdf = new FPDF();
        $pdf->AddPage();

        // Logo
        $pdf->Image('https://bomberosmadridb31.com/wp-content/uploads/2020/10/LOGO-NUEVO-3.png', 10, 8, 33);
        $pdf->Ln(20);

        function toISO($text) {
            return mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
        }
        
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, toISO('Solicitud de inspección'), 0, 1, 'C');
        $pdf->Ln(5);
    
        // Configuración
        $pdf->SetFont('Arial', '', 12);
        $labelWidth = 60;
        $valueWidth = 120;
        $lineHeight = 8;
    
        foreach ($data as $key => $value) {
            $label = ucwords(str_replace('_', ' ', $key));
            $label = toISO($label . ':');
            $value = toISO($value);
    
            // Calcular altura necesaria (según texto más largo)
            $labelLines = ceil($pdf->GetStringWidth($label) / $labelWidth);
            $valueLines = ceil($pdf->GetStringWidth($value) / $valueWidth);
            $numLines = max($labelLines, $valueLines);
            $cellHeight = $lineHeight * $numLines;
    
            // Guardar posición actual
            $x = $pdf->GetX();
            $y = $pdf->GetY();
    
            // Etiqueta (columna izquierda)
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->SetFillColor(220, 53, 69);
            $pdf->MultiCell($labelWidth, $lineHeight, $label, 1, 'L', true);
    
            // Volver a la posición del valor
            $pdf->SetXY($x + $labelWidth, $y);
    
            // Valor (columna derecha)
            $pdf->SetFont('Arial', '', 12);
            $pdf->MultiCell($valueWidth, $lineHeight, $value, 1, 'L');
    
            // Ajustar Y para la siguiente fila
            $pdf->SetY($y + $cellHeight);
        }
            
        // Crear carpeta /pdfs si no existe
        $pdf_dir = INSPEC_PLUGIN_PATH . 'pdfs/'. $data['Numero de radicado'] .'/';
        if (!file_exists($pdf_dir)) {
            mkdir($pdf_dir, 0755, true);
        }

        // Guardar el archivo
        $filename = 'inspeccion.pdf';
        $filepath = $pdf_dir . $filename;
        $pdf->Output('F', $filepath);

        // Retornar la ruta para enviar por correo
        return $filepath;
    }

    function convertir_imagen_a_pdf($ruta_imagen, $id)
    {
        $pdf = new Fpdi();
        $pdf->AddPage();
        $pdf->Image($ruta_imagen, 0, 0, 210, 297);
        $ruta_temp = INSPEC_PLUGIN_PATH . 'pdfs/'.$id.'/temp_' . basename($ruta_imagen) . '.pdf';
        $pdf->Output($ruta_temp, 'F');
        return $ruta_temp;
    }

    function unir_pdfs_y_imagenes($archivos, $id)
    {
        $pdf_final = new Fpdi();
        foreach ($archivos as $archivo) {
            $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                $archivo = $this->convertir_imagen_a_pdf($archivo, $id);
            }
            $paginas = $pdf_final->setSourceFile($archivo);
            for ($i = 1; $i <= $paginas; $i++) {
                $tpl = $pdf_final->importPage($i);
                $pdf_final->AddPage();
                $pdf_final->useTemplate($tpl);
            }
			if (file_exists($archivo)) {
				unlink($archivo);
			}
        }
        $pdf_dir = INSPEC_PLUGIN_PATH . 'pdfs/'. $id.'/';
        $filename = 'inspeccioncombinado.pdf';
        $filepath = $pdf_dir . $filename;
        $pdf_final->Output('F', $filepath);
        return $filepath;
    }
}
