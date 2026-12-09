<?php
namespace App\Controller;

use App\Models\Auditoria;
use App\Models\Database;
use PDO;

class TrasladoController
{
    /** Estados en los que un activo NO se puede trasladar: 4 alquiler, 5 prestamo, 7 baja. */
    private const ESTADOS_BLOQUEADOS = [4, 5, 7];

    public function index()
    {
        $db = (new Database())->getConnection();

        $sql = "SELECT t.*, f.nombre_activo, f.codigo,
                       CONCAT(u.primer_nombre, ' ', u.primer_apellido) AS usuario,
                       so.nombre AS sede_o, mo.nombre AS municipio_o, po.nombre AS piso_o,
                       ao.nombre AS area_o, zo.nombre AS zona_o,
                       sd.nombre AS sede_d, md.nombre AS municipio_d, pd.nombre AS piso_d,
                       ad.nombre AS area_d, zd.nombre AS zona_d
                FROM traslados t
                JOIN inventario_fisico f ON f.id = t.id_activo
                JOIN usuarios u ON u.usuario_cedula = t.realizado_por
                LEFT JOIN sedes so ON so.id = t.id_sede_origen
                LEFT JOIN cat_municipios mo ON mo.id_municipio = t.id_municipio_origen
                LEFT JOIN cat_pisos po ON po.id_piso = t.id_piso_origen
                LEFT JOIN cat_areas ao ON ao.id_area = t.id_area_origen
                LEFT JOIN sedes_zonas zo ON zo.id_zona = t.id_zona_origen
                LEFT JOIN sedes sd ON sd.id = t.id_sede_destino
                LEFT JOIN cat_municipios md ON md.id_municipio = t.id_municipio_destino
                LEFT JOIN cat_pisos pd ON pd.id_piso = t.id_piso_destino
                LEFT JOIN cat_areas ad ON ad.id_area = t.id_area_destino
                LEFT JOIN sedes_zonas zd ON zd.id_zona = t.id_zona_destino
                ORDER BY t.fecha_traslado DESC
                LIMIT 300";

        $traslados = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $currentView = 'traslados';

        include __DIR__ . '/../View/Traslados.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /inventario/fisico');
            exit;
        }

        $db = (new Database())->getConnection();

        try {
            $db->beginTransaction();

            $idActivo = (int) ($_POST['id_activo'] ?? 0);
            $destino = [
                'sede' => (int) ($_POST['id_sede'] ?? 0),
                'municipio' => (int) ($_POST['id_municipio'] ?? 0),
                'piso' => (int) ($_POST['id_piso'] ?? 0),
                'area' => (int) ($_POST['id_area'] ?? 0),
                'zona' => (int) ($_POST['id_zona'] ?? 0),
            ];
            $motivo = trim((string) ($_POST['motivo'] ?? ''));

            if ($idActivo <= 0 || in_array(0, $destino, true)) {
                throw new \InvalidArgumentException('Debe indicar sede, municipio, zona, piso y área de destino.');
            }
            if ($motivo === '') {
                throw new \InvalidArgumentException('El motivo del traslado es obligatorio.');
            }
            if (mb_strlen($motivo) > 255) {
                throw new \InvalidArgumentException('El motivo no puede superar 255 caracteres.');
            }

            $this->exigirExistencia($db, 'sedes', 'id', $destino['sede'], 'La sede');
            $this->exigirExistencia($db, 'cat_municipios', 'id_municipio', $destino['municipio'], 'El municipio');
            $this->exigirExistencia($db, 'cat_pisos', 'id_piso', $destino['piso'], 'El piso');
            $this->exigirExistencia($db, 'cat_areas', 'id_area', $destino['area'], 'El área');
            $this->exigirZonaDeSede($db, $destino['zona'], $destino['sede']);

            $stmt = $db->prepare(
                'SELECT id, nombre_activo, codigo, estado, id_sede, id_municipio, id_piso, id_area, id_zona
                 FROM inventario_fisico WHERE id = ? FOR UPDATE'
            );
            $stmt->execute([$idActivo]);
            $activo = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$activo) {
                throw new \InvalidArgumentException('El activo no existe.');
            }
            if (in_array((int) $activo['estado'], self::ESTADOS_BLOQUEADOS, true)) {
                throw new \InvalidArgumentException(
                    'No se puede trasladar un activo en préstamo, en alquiler o dado de baja.'
                );
            }

            $igual = (int) $activo['id_sede'] === $destino['sede']
                && (int) $activo['id_municipio'] === $destino['municipio']
                && (int) $activo['id_piso'] === $destino['piso']
                && (int) $activo['id_area'] === $destino['area']
                && (int) $activo['id_zona'] === $destino['zona'];
            if ($igual) {
                throw new \InvalidArgumentException('El destino es igual a la ubicación actual.');
            }

            $usuario = (int) ($_SESSION['user_id'] ?? 0);

            $db->prepare(
                'INSERT INTO traslados
                    (id_activo, id_sede_origen, id_municipio_origen, id_piso_origen, id_area_origen, id_zona_origen,
                     id_sede_destino, id_municipio_destino, id_piso_destino, id_area_destino, id_zona_destino,
                     motivo, realizado_por)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $idActivo,
                $activo['id_sede'], $activo['id_municipio'], $activo['id_piso'], $activo['id_area'], $activo['id_zona'],
                $destino['sede'], $destino['municipio'], $destino['piso'], $destino['area'], $destino['zona'],
                $motivo, $usuario,
            ]);

            $db->prepare(
                'UPDATE inventario_fisico
                 SET id_sede = ?, id_municipio = ?, id_piso = ?, id_area = ?, id_zona = ?, motivo_cambio = ?
                 WHERE id = ?'
            )->execute([
                $destino['sede'], $destino['municipio'], $destino['piso'], $destino['area'],
                $destino['zona'], $motivo, $idActivo,
            ]);

            $db->prepare('INSERT INTO historial_inventario (id_inventario, accion, observacion) VALUES (?, ?, ?)')
                ->execute([$idActivo, 'Traslado', mb_substr($motivo, 0, 255)]);

            (new Auditoria($db))->crear(
                'TRASLADAR',
                mb_substr("Traslado de {$activo['nombre_activo']} ({$activo['codigo']}). Motivo: {$motivo}", 0, 255),
                'TRASLADOS'
            );

            $db->commit();
            header('Location: /inventario/fisico?msg=trasladado');
        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $mensaje = $e instanceof \InvalidArgumentException
                ? $e->getMessage()
                : 'No fue posible registrar el traslado.';
            if (!($e instanceof \InvalidArgumentException)) {
                error_log('[TRASLADO] ' . $e->getMessage());
            }
            header('Location: /inventario/fisico?error=' . urlencode($mensaje));
        }
        exit;
    }

    private function exigirExistencia(PDO $db, string $tabla, string $pk, int $id, string $nombre): void
    {
        $stmt = $db->prepare("SELECT COUNT(*) FROM `{$tabla}` WHERE `{$pk}` = ?");
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() === 0) {
            throw new \InvalidArgumentException("{$nombre} seleccionado no existe.");
        }
    }

    private function exigirZonaDeSede(PDO $db, int $idZona, int $idSede): void
    {
        $stmt = $db->prepare('SELECT COUNT(*) FROM sedes_zonas WHERE id_zona = ? AND id_sede = ? AND activo = 1');
        $stmt->execute([$idZona, $idSede]);
        if ((int) $stmt->fetchColumn() === 0) {
            throw new \InvalidArgumentException('La zona seleccionada no pertenece a la sede de destino.');
        }
    }
}