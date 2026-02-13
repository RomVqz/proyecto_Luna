<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\UserAdmin;
use Core\Csrf;
use Core\Logger;
use Core\Request;
use Core\Response;
use Core\Session;
use Core\View;

/**
 * Handles login form (GET), login submit (POST), and logout (GET).
 */
class AuthController
{
    private const EMAIL_MAX_LENGTH = 255;
    private const PASSWORD_MIN_LENGTH = 8;

    public function __construct(
        private Request $request,
        private Response $response,
        private UserAdmin $userAdmin,
        private string $basePath,
        private Logger $logger
    ) {
    }

    public function showLogin(): Response
    {
        $csrfToken = Csrf::getToken();
        $error = Session::get('login_error');
        Session::remove('login_error');
        $body = View::render($this->basePath, 'auth/login', [
            'csrfToken' => $csrfToken,
            'error' => $error,
        ]);
        return $this->response->setBody($body);
    }

    public function login(): Response
    {
        $csrfToken = $this->request->getPostParam('csrf_token');
        if (!Csrf::validate($csrfToken)) {
            Session::set('login_error', 'Solicitud inválida. Intente de nuevo.');
            return $this->response->redirect('/login', 302);
        }

        $email = $this->request->getPostParam('email');
        $password = $this->request->getPostParam('password');

        if (!$this->validateLoginInput($email, $password)) {
            Session::set('login_error', 'Credenciales incorrectas.');
            return $this->response->redirect('/login', 302);
        }

        $user = $this->userAdmin->findByEmailForAuth($email);
        if ($user === null || !$this->userAdmin->verifyPassword($password, $user['password_hash'])) {
            $this->logger->warning('Login failed', ['email' => $email]);
            Session::set('login_error', 'Credenciales incorrectas.');
            return $this->response->redirect('/login', 302);
        }

        Session::regenerate();
        Session::set('user_id', (int) $user['id']);
        Session::set('user_name', $user['name']);

        return $this->response->redirect('/', 302);
    }

    public function logout(): Response
    {
        Session::destroy();
        return $this->response->redirect('/login', 302);
    }

    private function validateLoginInput(string $email, string $password): bool
    {
        if (strlen($email) > self::EMAIL_MAX_LENGTH) {
            return false;
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }
        if (strlen($password) < self::PASSWORD_MIN_LENGTH) {
            return false;
        }
        return true;
    }
}
