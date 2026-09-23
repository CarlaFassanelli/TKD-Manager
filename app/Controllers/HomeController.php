<?php
/**
 * TKD Manager — Controlador de Página de Inicio Pública
 * Práctica Profesional 3
 */

namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller {
    /**
     * Muestra la página de inicio pública.
     * Si el usuario ya tiene sesión activa, redirige al dashboard.
     */
    public function index(): void {
        if (isset($_SESSION['usuario_id'])) {
            $this->redirect('/dashboard');
        }

        $this->view('home.index');
    }
}
