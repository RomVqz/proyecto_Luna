<?php

declare(strict_types=1);

namespace Core\Middleware;

use Core\Request;
use Core\Response;
use Core\Session;

/**
 * Redirects to login if user is not authenticated. Use before protected routes.
 */
final class AuthMiddleware
{
    private const LOGIN_PATH = '/login';

    public static function handle(Request $request, Response $response): ?Response
    {
        $userId = Session::get('user_id');
        if ($userId !== null && $userId !== '') {
            return null;
        }

        $returnUrl = $request->getPath();
        $loginUrl = self::LOGIN_PATH;
        if ($returnUrl !== '/' && $returnUrl !== '') {
            $loginUrl .= '?redirect=' . rawurlencode($returnUrl);
        }
        return $response->redirect($loginUrl, 302);
    }
}
