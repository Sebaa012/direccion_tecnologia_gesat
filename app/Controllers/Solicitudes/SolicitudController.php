<?php

namespace App\Controllers\Solicitudes;

use App\Controllers\BaseController;
use App\Models\SolicitudModel;
use App\Models\DepartmentModel;
use App\Models\UserModel;
use App\Models\AsignateModel;

class SolicitudController extends BaseController
{
    protected $solicitudModel;
    protected $departmentModel;
    protected $userModel;
    protected $asignateModel;

    public function __construct()
    {
        $this->solicitudModel = new SolicitudModel();
        $this->departmentModel = new DepartmentModel();
        $this->userModel = new UserModel();
        $this->asignateModel = new AsignateModel();
        helper(['form', 'url']);
    }

    public function debugTicketInsert(){
        return view('Tickets/TicketInsert');
    }

    public function solicitudes()
    {
        $departamentos = $this->departmentModel->getDepartamentos();
        return view('Solicitudes/SolicitudPersona', ['departamentos' => $departamentos]);
    }

    public function seguimiento(){
        $departamentos = $this->departmentModel->getDepartamentos();
        $ticket_asignacion = $this->asignateModel->getHistoryAsignate();
        return view('Tickets/TicketSeguimiento',
            ['titulo' => 'Seguimiento de Tickets',
            'departamentos' => $departamentos,
            'ticket_asignacion' => $ticket_asignacion]);
    }

    public function setSolicitud()
    {
        if($this->request->is('post')){
            //$data = $this->request->getPost();
            $data = [
                'tipo_solicitud' => $this->request->getPost('tipo_solicitud'),
                'departamento' => $this->request->getPost('departamento'),
                'piso' => $this->request->getPost('piso'),
                'nombre_solicitante' => $this->request->getPost('nombre_solicitante'),
                'telefono' => $this->request->getPost('telefono'),
                'descripcion' => $this->request->getPost('descripcion'),
                'fecha_soli' => date('Y-m-d H:i:s')
            ];
            $re_solicitud = $this->solicitudModel->setSolicitud($data);
            //var_dump($re_solicitud);die();
            $this->registrarEvento('Registro de nueva solicitud #' . ($re_solicitud['id_solicitud'] ?? ''));
            session()->setFlashdata('success', 'Su ticket fue asignado como el #' . $re_solicitud['id_solicitud']);
            session()->set('id_solicitud', $re_solicitud['id_solicitud']);
            return redirect()->to('/solicitudes');
        }
        return redirect()->to('/solicitudes?error=1');
    }

    public function setSolicitudResolucion()
    {
        if($this->request->is('post')){
            $id_solicitud = $this->request->getPost('id_solicitud');
            $data = [
                'estado' => 'EN RESOLUCIÓN',            ];
            $this->solicitudModel->setSolicitudResolucion($id_solicitud, $data);
            return true;
        }
        return redirect()->to('/tickets/dashboard?error=1');
    }

    public function dashboard()
    {
        $usuarios = $this->userModel->getTecnicos();
        return view('Tickets/TicketsDashboard', ['titulo' => 'Dashboard', 'usuarios' => $usuarios]);
    }

    public function listarTicketsAjax()
    {
        $solicitudes = $this->solicitudModel->getSolicitudes();
        return $this->response->setJSON($solicitudes);
    }

    /*public function listarTicketsAjaxUsers()
    {
        $solicitudes = $this->solicitudModel->getSolicitudesUsers();
        return $this->response->setJSON($solicitudes);
        }*/

    public function asignarTicketsAjax()
    {
        $idSolicitud = $this->request->getPost('id_solicitud');
        $idUsuarios  = $this->request->getPost('id_usuario');
        $idUsuarios  = is_array($idUsuarios) ? $idUsuarios : [$idUsuarios];
        $idUsuarios  = array_values(array_filter(array_map('intval', $idUsuarios)));

        if (empty($idSolicitud) || $idUsuarios === []) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Debe seleccionar al menos un técnico.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $data = [
            'estado' => 'EN ATENCIÓN',
            'fecha_res' => date('Y-m-d H:i:s')
        ];
        $this->solicitudModel->setSolicitudResolucion($idSolicitud, $data);

        foreach ($idUsuarios as $idUsuario) {
            $this->asignateModel->setAsignacion($idUsuario, $idSolicitud, session()->get('id_usuario'), null);
        }

        // Consultar datos del ticket y enviar notificación Push a los técnicos asignados ($idUsuarios)
        $solicitud = $this->solicitudModel->find($idSolicitud);
        $pushService = new \App\Libraries\PushNotificationService();
        $pushService->sendToUsers($idUsuarios, [
            'title'   => 'Nuevo Ticket Asignado (#' . $idSolicitud . ')',
            'message' => sprintf(
                'Req: %s | Dpto: %s (%s) | Solicitante: %s',
                $solicitud['tipo_solicitud'] ?? 'Soporte',
                $solicitud['departamento'] ?? 'N/A',
                $solicitud['piso'] ?? '',
                $solicitud['nombre_solicitante'] ?? ''
            ),
            'url'     => '/tickets/mytickets',
            'tag'     => 'ticket-asignado-' . $idSolicitud,
        ]);

        $this->registrarEvento('Asignación de ticket #' . $idSolicitud . ' a técnico(s): ' . implode(', ', $idUsuarios));

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Ticket en atención',
            'asignados' => $idUsuarios,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function viewUserTickets(){
        return view('Tickets/TicketsUsers', ['titulo' => 'Listado de Tickets']);
    }

    public function reasignarTicket()
    {
        $id_solicitud = $this->request->getPost('id_solicitud');
        $id_usuarios  = $this->request->getPost('id_usuario');
        $id_usuarios  = is_array($id_usuarios) ? $id_usuarios : [$id_usuarios];
        $id_usuarios  = array_values(array_filter(array_map('intval', $id_usuarios)));

        if (empty($id_solicitud) || $id_usuarios === []) {
            return redirect()->to('/tickets/pendientes?error=1');
        }

        $data = [
            'estado' => 'REASIGNADO',
            'fecha_rea' => date('Y-m-d H:i:s'),
            'cont' => '2'
        ];

        $this->asignateModel->updateAsignacion($id_solicitud, $data);

        $this->solicitudModel->setSolicitudResolucion($id_solicitud, [
            'estado' => 'EN ATENCIÓN',
            'fecha_res' => date('Y-m-d H:i:s')
        ]);

        $count_id = $this->solicitudModel->getCountSolicitud($id_solicitud);
        foreach ($id_usuarios as $id_usuario) {
            $this->asignateModel->setAsignacion($id_usuario, $id_solicitud, session()->get('id_usuario'), $count_id);
        }

        // Notificar por Service Worker (Web Push) a los técnicos a quienes se reasignó el ticket escalado
        $solicitud = $this->solicitudModel->find($id_solicitud);
        $pushService = new \App\Libraries\PushNotificationService();
        $pushService->sendToUsers($id_usuarios, [
            'title'   => 'Ticket Reasignado a tu Bandeja (#' . $id_solicitud . ')',
            'message' => sprintf(
                'Ticket escalado reasignado | %s - Dpto: %s (Solicitante: %s)',
                $solicitud['tipo_solicitud'] ?? 'Soporte',
                $solicitud['departamento'] ?? 'N/A',
                $solicitud['nombre_solicitante'] ?? ''
            ),
            'url'     => '/tickets/mytickets',
            'tag'     => 'ticket-reasignado-' . $id_solicitud,
        ]);

        $this->registrarEvento('Reasignación de ticket #' . $id_solicitud . ' a técnico(s): ' . implode(', ', $id_usuarios));

        return redirect()->to('/tickets/pendientes?reasign=1');
    }

    public function misTickets()
    {
        return view('Tickets/MisTickets', ['titulo' => 'Tickets Pendientes']);
    }

    public function listarMisTicketsAjax()
    {
        $id_usuario = session('id_usuario');
        $solicitudes = $this->asignateModel->getAsignaciones($id_usuario);
        return $this->response->setJSON($solicitudes);
    }

     public function ticketsPendientes()
    {
        $id_usuario = session('id_usuario');
        $solicitudes = $this->solicitudModel->getSolicitudesReasignacion();
        $usuarios = $this->userModel->getTecnicos();
        return view('Tickets/TicketPendiente', ['titulo' => 'Tickets Pendientes', 'solicitudes' => $solicitudes, 'usuarios' => $usuarios]);
    }


    public function resolveTicket($id_ticket)
    {
        $descripcion = trim((string) $this->request->getPost('descripcion'));

        if (empty($id_ticket) || $descripcion === '') {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status'    => 'error',
                    'message'   => 'La descripción no puede estar vacía.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            return redirect()->to('/tickets/mytickets?error=1');
        }

        $data = [
            'estado'          => 'RESUELTO',
            'fecha_res'       => date('Y-m-d H:i:s'),
            'desc_resolucion' => $descripcion,
            'cont'            => '1',
        ];
        $this->solicitudModel->setSolicitudResolucion($id_ticket, $data);
        $this->asignateModel->updateAsignacion($id_ticket, $data);
        $this->notificarCambioEstadoTicket((int) $id_ticket, 'RESUELTO', $descripcion);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'    => 'success',
                'message'   => 'Solicitud resuelta correctamente',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return redirect()->to('/tickets/mytickets?resolved=1');
    }

    public function escalarTicket($id_ticket)
    {
        $descripcion = trim((string) $this->request->getPost('descripcion'));

        if (empty($id_ticket) || $descripcion === '') {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status'    => 'error',
                    'message'   => 'La descripción no puede estar vacía.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            return redirect()->to('/tickets/mytickets?error=1');
        }

        $data = [
            'estado'          => 'NO RESUELTO',
            'fecha_esc'       => date('Y-m-d H:i:s'),
            'desc_resolucion' => $descripcion,
            'cont'            => '0',
        ];
        $this->solicitudModel->setSolicitudResolucion($id_ticket, $data);
        $this->asignateModel->updateAsignacion($id_ticket, $data);
        $this->notificarCambioEstadoTicket((int) $id_ticket, 'NO RESUELTO', $descripcion);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'    => 'success',
                'message'   => 'Ticket marcado como no resuelto correctamente',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return redirect()->to('/tickets/mytickets?escalated=1');
    }

    private function notificarCambioEstadoTicket(int $idTicket, string $estado, ?string $descripcion): void
    {
        $solicitud = $this->solicitudModel->find($idTicket);

        $adminIds = array_column($this->userModel->getAdministradores(), 'id_usuario');
        $involucrados = $this->asignateModel->getInvolucradosPorSolicitud($idTicket);
        $actorId = session()->get('id_usuario');

        $destinatarios = array_values(array_unique(array_filter(array_map(
            'intval',
            array_merge($adminIds, $involucrados, $actorId ? [$actorId] : [])
        ))));

        if ($destinatarios === []) {
            return;
        }

        $nombreActor = trim((string) session()->get('nombre_u') . ' ' . (string) session()->get('apellido_u'));
        if ($nombreActor === '') {
            $nombreActor = 'Un usuario';
        }

        $detalle = trim((string) $descripcion);
        if (mb_strlen($detalle) > 120) {
            $detalle = mb_substr($detalle, 0, 117) . '...';
        }
        if ($detalle === '') {
            $detalle = 'Sin detalle adicional';
        }

        $esResuelto = ($estado === 'RESUELTO');
        $pushService = new \App\Libraries\PushNotificationService();
        $pushService->sendToUsers($destinatarios, [
            'title'   => $esResuelto
                ? 'Ticket Resuelto (#' . $idTicket . ')'
                : 'Ticket No Resuelto / Escalado (#' . $idTicket . ')',
            'message' => sprintf(
                'Por: %s | %s - Dpto: %s | %s: %s',
                $nombreActor,
                $solicitud['tipo_solicitud'] ?? 'Soporte',
                $solicitud['departamento'] ?? 'N/A',
                $esResuelto ? 'Detalle' : 'Motivo',
                $detalle
            ),
            'url'     => $esResuelto ? '/tickets/dashboard' : '/tickets/pendientes',
            'tag'     => ($esResuelto ? 'ticket-resuelto-' : 'ticket-no-resuelto-') . $idTicket,
        ]);
    }

    public function debugTicket(){
        $ticket_asignacion = $this->asignateModel->getHistoryAsignate();

        return view('Debug/debugViewTicket', ['ticket_asignacion' => $ticket_asignacion]);

    }
}
