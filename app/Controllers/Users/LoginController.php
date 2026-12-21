<?php

namespace App\Controllers\Users;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SessionLogsModel;

class LoginController extends BaseController
{
    protected $userModel;
    protected $sessionLogsModel;

    public function __construct()
    {
        helper('form');
        helper('url');
        $this->userModel = new UserModel();
        $this->sessionLogsModel = new SessionLogsModel();
    }

    public function viewLogin()
    {
        return view('Users/UserLogin', ['titulo' => 'Iniciar Sesión']);
    }

    public function login()
    {
        $cedula = $this->request->getPost('cedula');
        $password = $this->request->getPost('password');
        if ($cedula == null || $password == null) {
            session()->setFlashdata('error', 'Usuario o contraseña vacíos');
            return redirect()->to('/login');
        } else {
            $usuario = $this->userModel->login($cedula, $password);
            //log_message('debug', 'Controller: Usuario Logueado: ' . json_encode($usuario));
            if ($usuario == null || $usuario == false) {
                session()->setFlashdata('error', 'Usuario o contraseña inválidos');
                return redirect()->to('/login');
            } else if ($usuario == 'INHABILITADO') {
                session()->setFlashdata('down', 'El usuario se encuentra inhabilitado');
                return redirect()->to('/login');
            } else if ($usuario != null && $usuario != false) {
                $session = \Config\Services::session();
                $session->set($usuario);
                // Flag en sesión para disparar notificación de bienvenida al completarse la suscripción del navegador
                $session->set('login_notification_pending', true);

                // Si el usuario ya posee dispositivos suscritos, notifica el nuevo inicio de sesión de inmediato
                $pushService = new \App\Libraries\PushNotificationService();
                $pushService->sendToUsers([(int) $usuario['id_usuario']], [
                    'title'   => 'Inicio de Sesión en GESAT',
                    'message' => 'Hola ' . $usuario['nombre_u'] . ', se ha iniciado sesión en tu cuenta (' . date('d/m/Y H:i') . ').',
                    'url'     => ($usuario['rol'] === 'TECNICO') ? '/tickets/mytickets' : '/tickets/dashboard',
                    'tag'     => 'login-user-' . $usuario['id_usuario'],
                ]);
                $nombre_completo = $usuario['nombre_u'] . ' ' . $usuario['apellido_u'];
                $this->sessionLogsModel->setSessionLog($usuario['id_usuario'], $nombre_completo, $usuario['rol']);

                $id_session = $this->sessionLogsModel->getSessionId($usuario['id_usuario']);
                //var_dump($id_session); die();
                $session->set('id_session', $id_session);
                //var_dump($id_session[0]);die();
                //log_message('debug', 'Controllerr Login ID Session: ' . json_encode($session->get('id_session')));

                if($usuario['rol']== 'ADMINISTRADOR'){
                    return redirect()->to('/tickets/dashboard');
                }else{
                    return redirect()->to('/tickets/mytickets');
                }
            }
        }
    }

    public function logout()
    {
        $session = session();
        $idUsuario = $session->get('id_usuario');
        if ($idUsuario) {
            (new \App\Models\PushSubscriptionModel())->deleteByUserId((int) $idUsuario);
        }
        $logout = $this->userModel->logout($session->get('cedula'));
        $this->sessionLogsModel->setSessionUnlog($session->get('id_session'));
        $session->destroy();
        return redirect()->to('/login');
    }
}
