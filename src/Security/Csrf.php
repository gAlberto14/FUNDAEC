<?php
namespace App\Security;

/**
 * Proteccion CSRF basada en un token por sesion.
 *
 * El token se guarda en la sesion y se envia en los formularios POST
 * (campo _csrf) o en la cabecera X-CSRF-Token para peticiones AJAX.
 */
final class Csrf
{
    public const FIELD_NAME = '_csrf';
    public const HEADER_NAME = 'HTTP_X_CSRF_TOKEN';
    private const SESSION_KEY = 'csrf_token';

    public static function token(): string
    {
        self::iniciarSesionSiEsNecesario();

        if (empty($_SESSION[self::SESSION_KEY]) || !is_string($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::SESSION_KEY];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="' . self::FIELD_NAME . '" value="'
            . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function tokenDesdeRequest(): string
    {
        $token = $_POST[self::FIELD_NAME] ?? $_SERVER[self::HEADER_NAME] ?? '';

        return is_string($token) ? trim($token) : '';
    }

    public static function validate(?string $token): bool
    {
        if (!is_string($token) || $token === '') {
            return false;
        }

        return hash_equals(self::token(), $token);
    }

    public static function validateRequest(): bool
    {
        return self::validate(self::tokenDesdeRequest());
    }

    public static function rotate(): void
    {
        self::iniciarSesionSiEsNecesario();
        $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
    }

    private static function iniciarSesionSiEsNecesario(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}
