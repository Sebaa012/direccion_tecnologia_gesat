<?php

namespace App\Controllers\Reportes;

use App\Controllers\BaseController;
use App\Models\SolicitudModel;
use CodeIgniter\I18n\Time;
use TCPDF;


class ReportController extends BaseController
{
    protected $solicitudModel;

    public function __construct()
    {
        $this->solicitudModel = new SolicitudModel();
    }

    public function reportView()
    {

        return view('Report/Reports', ['titulo' => 'Reportes']);
    }

    public function generateReportBitacoras()
    {
        $fecha_hoy = date('Y-m-d H:i:s');
        $bitacora = $this->solicitudModel->getBitacoraSolicitudes($fecha_hoy);

        // Crear una nueva instancia de TCPDF
        $pdf = new TCPDF();
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Tu Nombre');
        $pdf->SetTitle('Bitácora de Solicitudes');
        $pdf->SetHeaderData('', 0, 'Bitácora de Solicitudes', '');
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $pdf->AddPage();

        // Contenido del reporte
        $html = '<h1>Bitácora</h1>';
        $html .= '<p>Fecha: ' . date('H:i d-m-Y') . ' Emisor: ' . session()->get('nombre_u') . ' ' . session()->get('apellido_u') . '</p>';
        $html .= '<h2 style="color: green;">Solicitudes Atendidas</h2>';
        $html .= '<table border="1" cellpadding="5">';
        $html .= '<tr style="color: white; background-color: green;"><th>Departamento</th><th>Tipo de Solicitud</th><th>Descripción</th><th>Técnico</th></tr>';

        foreach ($bitacora as $solicitud) {
            if($solicitud['estado'] == 'RESUELTO')
            {
                $style = ''; // Color verde para solicitudes resueltas
                $html .= '<tr >';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['departamento'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['tipo_solicitud'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['tecnico'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '</tr>';
            }
        }

        $html .= '</table>';

        $html .= '<h2 style="color: red;">Solicitudes Pendientes</h2>';
        $html .= '<table border="1" cellpadding="5">';
        $html .= '<tr style="color: white; background-color: red;"><th>Departamento</th><th>Tipo de Solicitud</th><th>Descripción</th><th>Técnico</th></tr>';
        foreach ($bitacora as $solicitud) {
            if($solicitud['estado'] == 'PENDIENTE' || $solicitud['estado'] == 'NO RESUELTO' || $solicitud['estado'] == 'REASIGNADO')
            {
                $html .= '<tr>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['departamento'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['tipo_solicitud'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['descripcion'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                if(!empty($solicitud['tecnico'])){
                    $html .= '<td>' . htmlspecialchars((string) ($solicitud['tecnico'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                }else{
                    $html.= '<td> NO ASIGNADO </td>';
                }
                $html .= '</tr>';
            }
        }
        $html .= '</table>';

        $pdf->SetFont('helvetica', '', 11);

        $pdf->writeHTML($html, true, false, true, false, '');

        $this->registrarEvento('Generación de reporte PDF de bitácora de solicitudes');

        $pdf->Output('bitacora_solicitudes.pdf', 'I');
        exit;
    }

    public function generateReportSolicitudes(){
        $mes = intval ($this->request->getPost('mes_select'));
        $mes_str = '';
        //var_dump($this->request->getPost('mes_select'));die();
        $reporte = $this->solicitudModel->getSolicitudesMensual($mes);

        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
            7 => 'Julio', 8 => 'Agosto', 9 => ' Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        foreach($meses as $key => $value){
            if($key == $mes){
                $mes_str = $value;
            }
        }

        // Crear una nueva instancia de TCPDF
        $pdf = new TCPDF();
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Tu Nombre');
        $pdf->SetTitle('Historial de Solicitudes');
        $pdf->SetHeaderData('', 0, 'Historial de Solicitudes', '');
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $pdf->AddPage();

        // Contenido del reporte
        $html = '<h1>Historial de Solictitudes del mes de: '. $mes_str .' </h1>';
        $html .= '<p>Fecha: ' . date('Y-m-d H:i:s') . ' Emisor: ' . session()->get('nombre_u') . ' ' . session()->get('apellido_u') . '</p>';
        $html .= '<h2>Solicitudes Registradas</h2>';
        $html .= '<table border="1" cellpadding="5">';
        $html .= '<tr>
                      <th>ID Solicitud</th>
                      <th>Departamento</th>
                      <th>Solicitante</th>
                      <th>Fecha de Solicitud</th>
                      <th>Fecha de Resolución</th>
                      <th>Estado</th>
                  </tr>';

        if (empty($reporte)) {
            $html .= '<tr><td colspan="6" align="center">No hay solicitudes registradas para el mes seleccionado.</td></tr>';
        } else {
            foreach ($reporte as $solicitud) {
                $html .= '<tr>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['id_solicitud'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['departamento'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['nombre_solicitante'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['fecha_soli'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['fecha_res'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '<td>' . htmlspecialchars((string) ($solicitud['estado'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>';
                $html .= '</tr>';
            }
        }

        $html .= '</table>';

        $pdf->SetFont('helvetica', '', 11);

        $pdf->writeHTML($html, true, false, true, false, '');

        $this->registrarEvento('Generación de reporte PDF de historial mensual (' . trim($mes_str) . ')');

        $pdf->Output('bitacora_solicitudes.pdf', 'I');
        exit;
    }

    public function pdfTicket($id_solicitud){
        $data = $this->solicitudModel->getSolicitud($id_solicitud);
        $tam_pagina = array(125, 145);
        $pdf = new TCPDF('P', 'mm', $tam_pagina, true, 'UTF-8', false);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('Tu Nombre');
        $pdf->SetTitle('Ticket #' . $id_solicitud);
        $pdf->SetHeaderData('', 0, 'Comprobante de Solicitud de Soporte', '');
        $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        $pdf->AddPage();

        $html = '<h1 align="center">Su ticket es el número #' . htmlspecialchars((string) ($id_solicitud)). '</h1>';
        $html .= '<h4>Su solicitud va a ser atendida, aguarde a la espera del soporte.</h4>';
        $html .= '<ul><li>ID: ' .$data['id_solicitud'] . "</li>";
        $html .= '<li>Tipo de solicitud: ' .$data['tipo_solicitud'] . "</li>";
        $html .= '<li>Fecha de Solicitud: ' . Time::parse($data['fecha_soli'])->format('H:i d-m-Y') . "</li>";
        $html .= '<li>Solicitante: ' .$data['nombre_solicitante'] . "</li></ul>";

        $pdf->SetFont('helvetica', '', 11);

        $pdf->writeHTML($html, true, false, true, false, '');

        $this->registrarEvento('Generación de comprobante PDF del ticket #' . $id_solicitud);

        $pdf->Output('ticket_solicitud_'. $data['id_solicitud'] .'.pdf', 'I');
        exit;
    }

}


?>
