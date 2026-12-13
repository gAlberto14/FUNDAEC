<?php
namespace App\Security;

/**
 * Control de acceso central por rol (P1-04).
 *
 * Tres perfiles institucionales:
 *  - ADMINISTRADOR:         acceso total.
 *  - OPERARIO/DIGITADOR:    lee y escribe en inventario, prestamos, alquileres,
 *                           calendario y traslados. No ve auditoria, reportes,
 *                           economico, usuarios ni configuracion.
 *  - AUDITOR INSTITUCIONAL: solo lectura de inventario, operaciones
 *                           (alquileres, prestamos, calendario y traslados),
 *                           auditoria, reportes y economico.
 *  - RECURSOS HUMANOS (heredado): solo bandeja PQRS y modulos de lectura.
 *
 * Cualquier rol desconocido queda con el minimo privilegio: solo lectura
 * de los modulos operativos.
 */
final class Permisos
{
    public const ADMIN = 'ADMINISTRADOR';
    public const OPERARIO = 'OPERARIO/DIGITADOR';
    public const AUDITOR = 'AUDITOR INSTITUCIONAL';
    public const RRHH = 'RECURSOS HUMANOS';

    /** Nombres antiguos que se tratan como el rol nuevo. */
    private const ALIAS = [
        'OPERADOR LOGISTICO' => self::OPERARIO,
    ];

    public static function normalizarRol(string $rol): string
    {
        $rol = mb_strtoupper(trim($rol), 'UTF-8');

        return self::ALIAS[$rol] ?? $rol;
    }

    /**
     * Reglas evaluadas en orden; la primera que coincide en ruta y metodo decide.
     * roles = null significa "cualquier usuario autenticado".
     *
     * @return array<int, array{0:string,1:?array,2:?array}>
     */
    private static function reglas(): array
    {
        $lectura = ['GET', 'HEAD'];
        $operativos = '(inventario|alquileres|prestamos|calendar|traslados|actualizar-estado)';

        return [
            ['#^/(usuarios|roles|permisos|configuracion|catalogos)(/|$)#', null, [self::ADMIN]],
            // La eliminacion de activos es irreversible: solo el administrador la ejecuta.
            ['#^/inventario/fisico/eliminar(/|$)#', ['POST'], [self::ADMIN]],
            ['#^/(auditoria|reportes|economico)(/|$)#', null, [self::ADMIN, self::AUDITOR]],
            ['#^/pqrs/(crear|detalle)$#', null, null],
            ['#^/pqrs(/|$)#', null, [self::ADMIN, self::RRHH]],
            ['#^/(perfil|notificaciones|buscar|privacidad)(/|$)#', null, null],
            ['#^/' . $operativos . '(/|$)#', $lectura, null],
            ['#^/' . $operativos . '(/|$)#', ['POST'], [self::ADMIN, self::OPERARIO]],
            ['#^/(index\.php)?$#', $lectura, null],
        ];
    }

    public static function permite(string $rol, string $ruta, string $metodo): bool
    {
        $rol = self::normalizarRol($rol);
        $metodo = strtoupper($metodo);

        if ($rol === '') {
            return false;
        }

        foreach (self::reglas() as [$patron, $metodos, $roles]) {
            if (!preg_match($patron, $ruta)) {
                continue;
            }
            if ($metodos !== null && !in_array($metodo, $metodos, true)) {
                continue;
            }

            return $roles === null || in_array($rol, $roles, true);
        }

        return false;
    }

    public static function puedeEscribir(string $rol): bool
    {
        return self::permite($rol, '/inventario/fisico/guardar', 'POST');
    }

    public static function puedeEliminarActivos(string $rol): bool
    {
        return self::permite($rol, '/inventario/fisico/eliminar', 'POST');
    }
}