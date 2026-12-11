<?php
namespace App\Security;

/**
 * Regla unica de fortaleza de contrasenas para perfil y gestion de usuarios.
 */
final class Password
{
    public const MIN_LENGTH = 8;

    public static function esValida(string $password): bool
    {
        return mb_strlen($password) >= self::MIN_LENGTH
            && preg_match('/[A-Za-z]/', $password) === 1
            && preg_match('/\d/', $password) === 1;
    }

    public static function mensaje(): string
    {
        return 'La contrasena debe tener al menos 8 caracteres, con letras y numeros.';
    }
}
