<?php
/**
 * TKD Manager — Controlador de Autenticación y Registro
 * Práctica Profesional 3
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;

class AuthController extends Controller {
    private Usuario $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    /**
     * Muestra la vista de login
     */
    public function showLogin(): void {
        if (isset($_SESSION['usuario_id'])) {
            $this->redirect('/dashboard');
        }

        $error = $_SESSION['login_error'] ?? null;
        $exito = $_SESSION['login_success'] ?? null;
        unset($_SESSION['login_error'], $_SESSION['login_success']);

        $this->view('auth.login', [
            'error' => $error,
            'exito' => $exito
        ]);
    }

    /**
     * Procesa el formulario de login
     */
    public function login(): void {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            $_SESSION['login_error'] = 'Por favor complete todos los campos.';
            $this->redirect('/login');
        }

        $usuario = $this->usuarioModel->findByEmail($email);

        if (!$usuario || !$this->usuarioModel->verificarPassword($password, $usuario['password_hash'])) {
            $_SESSION['login_error'] = 'Credenciales incorrectas. Verifique su correo o contraseña.';
            $this->redirect('/login');
        }

        // Regenerar ID de sesión para prevenir Session Fixation
        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nombre'] = $usuario['nombre'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['usuario_rol'] = $usuario['rol'];

        $this->redirect('/dashboard');
    }

    /**
     * Muestra la vista de registro
     */
    public function showRegister(): void {
        if (isset($_SESSION['usuario_id'])) {
            $this->redirect('/dashboard');
        }

        $error = $_SESSION['register_error'] ?? null;
        unset($_SESSION['register_error']);

        $this->view('auth.register', ['error' => $error]);
    }

    /**
     * Procesa el registro directo de un nuevo usuario
     */
    public function register(): void {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $passwordConfirm = trim($_POST['password_confirm'] ?? '');

        if (empty($nombre) || empty($email) || empty($password)) {
            $_SESSION['register_error'] = 'Todos los campos son obligatorios.';
            $this->redirect('/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['register_error'] = 'El formato de correo electrónico no es válido.';
            $this->redirect('/register');
        }

        if (strlen($password) < 6) {
            $_SESSION['register_error'] = 'La contraseña debe contener al menos 6 caracteres.';
            $this->redirect('/register');
        }

        if ($password !== $passwordConfirm) {
            $_SESSION['register_error'] = 'Las contraseñas ingresadas no coinciden.';
            $this->redirect('/register');
        }

        // Verificar si el correo ya está registrado
        if ($this->usuarioModel->findByEmail($email)) {
            $_SESSION['register_error'] = 'El correo electrónico ya se encuentra registrado. Intenta iniciar sesión.';
            $this->redirect('/register');
        }

        try {
            $nuevoId = $this->usuarioModel->crear($nombre, $email, $password, 'profesor');

            // Iniciar sesión directamente al registrarse
            session_regenerate_id(true);

            $_SESSION['usuario_id'] = $nuevoId;
            $_SESSION['usuario_nombre'] = $nombre;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_rol'] = 'profesor';

            $this->redirect('/dashboard');
        } catch (\Exception $e) {
            $_SESSION['register_error'] = 'Error al procesar el registro: ' . $e->getMessage();
            $this->redirect('/register');
        }
    }

    /**
     * Cierra la sesión
     */
    public function logout(): void {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();
        $this->redirect('/login');
    }
}
