<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EventLogModel;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        $this->helpers = ['form', 'url', 'jwt'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->session = service('session');
    }

    public function getResponse(array $responseBody, int $code = ResponseInterface::HTTP_OK)
    {
        return $this->response
            ->setStatusCode($code)
            ->setJSON($responseBody);
    }

    public function getRequestInput(IncomingRequest $request)
    {
        $input = $request->getPost();
        if (empty($input)) {
            $input = json_decode($request->getBody(), true);
        }
        return $input;
    }

    public function validateRequest(IncomingRequest $request, array $rules, array $messages = [])
    {
        $input = $this->getRequestInput($request);
        $validator = \Config\Services::validation();
        $validator->setRules($rules, $messages);
        $validator->run($input);
        return $validator;
    }

    /**
     * Registra un evento o acción en eventos.logs_eventos.
     */
    protected function registrarEvento(string $accion, ?string $ruta = null, $id_usuario = null, $id_session = null): void
    {
        try {
            $session = $this->session ?? service('session');
            $usuario_id = $id_usuario ?? $session->get('id_usuario');
            $rawSession = $id_session ?? $session->get('id_session');

            if (is_array($rawSession)) {
                $rawSession = $rawSession['id_session'] ?? null;
            }

            if ($ruta === null) {
                $path = $this->request ? $this->request->getPath() : '';
                $ruta = '/' . ltrim((string) $path, '/');
            }

            $eventLogModel = new EventLogModel();
            $eventLogModel->setLogEvento([
                'fecha_evento' => date('Y-m-d H:i:s'),
                'ruta'         => $ruta,
                'accion'       => $accion,
                'id_usuario'   => $id_usuario,
                'id_session'   => $rawSession,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Error al registrar evento en logs_eventos: ' . $e->getMessage());
        }
    }
}
