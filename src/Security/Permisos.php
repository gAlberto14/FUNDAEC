<?php
namespace App\Security;

/**
 * Control de acceso central por rol con permisos granulares.
 *
 * Los permisos se leen de la tabla `permisos` y se asignan a cada rol en
 * `rol_permiso`. El rol ADMINISTRADOR siempre conserva todos los permisos
 * activos. Cada ruta del sistema exige una clave concreta.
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

    /** @var array<string, array<int, string>> */
    private static array $cache = [];

    /** @var \PDO|null */
    private static $conexion = null;

    /**
     * Mapa ruta => permisos requeridos (basta con tener al menos uno).
     * Un arreglo vacio significa acceso permitido para cualquier usuario
     * autenticado. Las rutas no listadas se deniegan por defecto.
     *
     * @return array<string, array<int, string>>
     */
    private static function rutas(): array
    {
        return [
            '/' => [],
            '/index.php' => [],
            '/auth/login' => [],
            '/logout' => [],
            '/perfil' => [],
            '/perfil/datos' => [],
            '/perfil/password' => [],
            '/buscar' => [],

            '/usuarios' => ['usuarios.ver', 'roles.gestionar'],
            '/usuarios/guardar' => ['usuarios.gestionar'],
            '/usuarios/actualizar' => ['usuarios.gestionar'],
            '/usuarios/cambiarEstado' => ['usuarios.gestionar'],
            '/roles/guardar' => ['roles.gestionar'],
            '/roles/actualizar' => ['roles.gestionar'],
            '/permisos/guardar' => ['roles.gestionar'],
            '/permisos/actualizar' => ['roles.gestionar'],

            '/inventario/fisico' => ['inventario_fisico.ver'],
            '/inventario/fisico/unidades-disponibles' => ['inventario_fisico.ver'],
            '/inventario/fisico/guardar' => ['inventario_fisico.crear'],
            '/inventario/fisico/actualizar' => ['inventario_fisico.editar'],
            '/inventario/fisico/novedad' => ['inventario_fisico.registrar_novedad'],
            '/inventario/fisico/eliminar' => ['inventario_fisico.eliminar'],
            '/inventario/fisico/siguiente-serial' => ['inventario_fisico.crear', 'inventario_fisico.editar'],
            '/actualizar-estado' => ['inventario_fisico.editar'],

            '/inventario/digital' => ['inventario_digital.ver'],
            '/inventario/digital/guardar' => ['inventario_digital.crear'],

            '/catalogos' => ['catalogos.ver'],
            '/catalogos/guardar' => ['catalogos.gestionar'],
            '/catalogos/eliminar' => ['catalogos.gestionar'],

            '/traslados' => ['traslados.ver'],
            '/traslados/guardar' => ['traslados.registrar'],

            '/prestamos' => ['prestamos.ver'],
            '/prestamos/guardar' => ['prestamos.crear'],
            '/prestamos/finalizar' => ['prestamos.finalizar'],
            '/prestamos/unidades-disponibles' => ['prestamos.ver', 'prestamos.crear'],

            '/alquileres' => ['alquileres.ver'],
            '/alquileres/guardar' => ['alquileres.crear'],
            '/alquileres/cambiarEstado' => ['alquileres.gestionar'],
            '/alquileres/unidades-disponibles' => ['alquileres.ver', 'alquileres.crear', 'alquileres.gestionar'],

            '/calendar' => ['calendario.ver'],
            '/calendar/operaciones/guardar' => ['calendario.crear'],
            '/calendar/operaciones/actualizar' => ['calendario.editar'],
            '/calendar/operaciones/eliminar' => ['calendario.eliminar'],

            '/pqrs' => ['pqrs.ver', 'pqrs.gestionar'],
            '/pqrs/crear' => ['pqrs.crear'],
            '/pqrs/gestionar' => ['pqrs.gestionar'],
            '/pqrs/detalle' => ['pqrs.ver', 'pqrs.gestionar', 'pqrs.crear'],

            '/notificaciones' => ['notificaciones.ver'],
            '/notificaciones/detalle' => ['notificaciones.ver'],
            '/notificaciones/checkVencimientos' => ['notificaciones.ver'],
            '/notificaciones/marcarLeida' => ['notificaciones.marcar_leida'],
            '/notificaciones/marcarTodasLeidas' => ['notificaciones.marcar_leida'],
            '/notificaciones/marcarRevisada' => ['notificaciones.revisar'],
            '/notificaciones/eliminar' => ['notificaciones.eliminar'],

            '/auditoria' => ['auditoria.ver'],
            '/auditoria/exportar' => ['auditoria.exportar'],

            '/reportes' => ['reportes.ver'],
            '/reportes/exportar' => ['reportes.exportar'],
            '/reportes/api/datos' => ['reportes.ver'],

            '/economico' => ['economico.ver'],
            '/economico/pdf' => ['economico.exportar'],
            '/economico/imprimir' => ['economico.ver'],

            '/configuracion' => ['configuracion.ver'],
            '/configuracion/guardar' => ['configuracion.gestionar'],
        ];
    }

    public static function normalizarRol(string $rol): string
    {
        $rol = mb_strtoupper(trim($rol), 'UTF-8');

        return self::ALIAS[$rol] ?? $rol;
    }

    public static function limpiarCache(): void
    {
        self::$cache = [];
        self::$conexion = null;
    }

    private static function obtenerConexion(): ?\PDO
    {
        if (self::$conexion instanceof \PDO) {
            return self::$conexion;
        }

        try {
            self::$conexion = (new \App\Models\Database())->getConnection();
        } catch (\Throwable $e) {
            error_log('[PERMISOS] No fue posible conectar con la base de datos: ' . $e->getMessage());
            return null;
        }

        return self::$conexion;
    }

    /**
     * @return array<int, string>
     */
    private static function clavesDeRol(string $rol): array
    {
        $rol = self::normalizarRol($rol);
        if ($rol === '') {
            return [];
        }

        $claveCache = $rol === self::ADMIN ? '__TODOS__' : $rol;
        if (array_key_exists($claveCache, self::$cache)) {
            return self::$cache[$claveCache];
        }

        $db = self::obtenerConexion();
        if (!$db) {
            return self::$cache[$claveCache] = [];
        }

        try {
            if ($rol === self::ADMIN) {
                $stmt = $db->query(
                    "SELECT clave
                     FROM permisos
                     WHERE activo = 1 AND clave IS NOT NULL AND clave <> ''
                     ORDER BY orden, id"
                );
            } else {
                $stmt = $db->prepare(
                    "SELECT p.clave
                     FROM permisos p
                     JOIN rol_permiso rp ON rp.permiso_id = p.id
                     JOIN roles r ON r.rol_id = rp.rol_id
                     WHERE UPPER(TRIM(r.rol_nombre)) = ?
                       AND p.activo = 1
                       AND p.clave IS NOT NULL
                       AND p.clave <> ''
                     ORDER BY p.orden, p.id"
                );
                $stmt->execute([$rol]);
            }

            $claves = array_values(array_unique(array_map('strval', $stmt->fetchAll(\PDO::FETCH_COLUMN))));
        } catch (\Throwable $e) {
            error_log('[PERMISOS] Error al consultar permisos del rol: ' . $e->getMessage());
            $claves = [];
        }

        return self::$cache[$claveCache] = $claves;
    }

    /**
     * @return array<int, string>|null
     */
    private static function permisosDeRuta(string $ruta): ?array
    {
        $ruta = '/' . ltrim(trim($ruta), '/');
        if ($ruta === '//') {
            $ruta = '/';
        }

        $rutas = self::rutas();
        return array_key_exists($ruta, $rutas) ? $rutas[$ruta] : null;
    }

    public static function permite(string $rol, string $ruta, string $metodo = 'GET'): bool
    {
        $rol = self::normalizarRol($rol);
        if ($rol === '') {
            return false;
        }

        $requeridos = self::permisosDeRuta($ruta);
        if ($requeridos === null) {
            return false;
        }
        if ($requeridos === []) {
            return true;
        }

        $claves = self::clavesDeRol($rol);
        foreach ($requeridos as $permiso) {
            if (in_array($permiso, $claves, true)) {
                return true;
            }
        }

        return false;
    }

    public static function puede(string $permiso, ?string $rol = null): bool
    {
        $rol = self::normalizarRol((string) ($rol ?? ($_SESSION['user_role'] ?? '')));
        if ($rol === '') {
            return false;
        }

        return in_array($permiso, self::clavesDeRol($rol), true);
    }

    /**
     * Permisos de accion que exigen tener tambien el permiso Ver del modulo.
     *
     * @return array<string, array<int, string>>
     */
    public static function dependenciasVer(): array
    {
        return [
            'inventario_fisico.crear' => ['inventario_fisico.ver'],
            'inventario_fisico.editar' => ['inventario_fisico.ver'],
            'inventario_fisico.eliminar' => ['inventario_fisico.ver'],
            'inventario_fisico.registrar_novedad' => ['inventario_fisico.ver'],
            'traslados.registrar' => ['traslados.ver', 'inventario_fisico.ver'],
            'inventario_digital.crear' => ['inventario_digital.ver'],
            'prestamos.crear' => ['prestamos.ver'],
            'prestamos.finalizar' => ['prestamos.ver'],
            'alquileres.crear' => ['alquileres.ver'],
            'alquileres.gestionar' => ['alquileres.ver'],
            'calendario.crear' => ['calendario.ver'],
            'calendario.editar' => ['calendario.ver'],
            'calendario.eliminar' => ['calendario.ver'],
            'pqrs.gestionar' => ['pqrs.ver'],
            'notificaciones.marcar_leida' => ['notificaciones.ver'],
            'notificaciones.revisar' => ['notificaciones.ver'],
            'notificaciones.eliminar' => ['notificaciones.ver'],
            'auditoria.exportar' => ['auditoria.ver'],
            'reportes.exportar' => ['reportes.ver'],
            'economico.exportar' => ['economico.ver'],
            'catalogos.gestionar' => ['catalogos.ver'],
            'usuarios.gestionar' => ['usuarios.ver'],
            'roles.gestionar' => ['usuarios.ver'],
            'configuracion.gestionar' => ['configuracion.ver'],
        ];
    }

    /**
     * @param array<int, string> $permisos
     */
    public static function puedeAlguno(array $permisos, ?string $rol = null): bool
    {
        $rol = self::normalizarRol((string) ($rol ?? ($_SESSION['user_role'] ?? '')));
        if ($rol === '') {
            return false;
        }

        $claves = self::clavesDeRol($rol);
        foreach ($permisos as $permiso) {
            if (in_array($permiso, $claves, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<int, string>
     */
    public static function permisosDe(string $rol): array
    {
        return self::clavesDeRol($rol);
    }

    public static function puedeEscribir(string $rol): bool
    {
        return self::puede('inventario_fisico.crear', $rol)
            || self::puede('inventario_fisico.editar', $rol);
    }

    public static function puedeEliminarActivos(string $rol): bool
    {
        return self::puede('inventario_fisico.eliminar', $rol);
    }
}
