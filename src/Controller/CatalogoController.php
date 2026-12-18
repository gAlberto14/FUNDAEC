<?php
namespace App\Controller;

use App\Models\Auditoria;
use App\Models\Database;
use PDO;
use PDOException;

/**
 * CRUD generico de catalogos maestros: sedes, municipios, pisos, areas,
 * marcas y modelos. Todos los identificadores SQL salen de la lista blanca DEF,
 * nunca de la peticion.
 */
class CatalogoController
{
    private const DEF = [
        'sedes' => [
            'titulo' => 'Sedes', 'nuevo' => 'Nueva sede', 'tabla' => 'sedes', 'pk' => 'id', 'orden' => 'nombre',
            'campos' => [
                'nombre' => ['label' => 'Nombre', 'tipo' => 'text', 'req' => true, 'max' => 100],
                'direccion' => ['label' => 'Dirección', 'tipo' => 'text', 'req' => false, 'max' => 255],
                'id_municipio' => ['label' => 'Municipio', 'tipo' => 'select', 'req' => true,
                    'fk' => ['tabla' => 'cat_municipios', 'pk' => 'id_municipio', 'texto' => 'nombre']],
                'activo' => ['label' => 'Activa', 'tipo' => 'bool'],
            ],
            'usos' => [['inventario_fisico', 'id_sede'], ['usuarios', 'sede'], ['sedes_zonas', 'id_sede'],
                ['traslados', 'id_sede_origen'], ['traslados', 'id_sede_destino']],
        ],
        'municipios' => [
            'titulo' => 'Municipios', 'nuevo' => 'Nuevo municipio', 'tabla' => 'cat_municipios', 'pk' => 'id_municipio', 'orden' => 'nombre',
            'campos' => [
                'nombre' => ['label' => 'Municipio', 'tipo' => 'text', 'req' => true, 'max' => 100],
                'departamento' => ['label' => 'Departamento', 'tipo' => 'text', 'req' => false, 'max' => 100],
            ],
            'usos' => [['inventario_fisico', 'id_municipio'], ['sedes', 'id_municipio'],
                ['traslados', 'id_municipio_origen'], ['traslados', 'id_municipio_destino']],
        ],
        'pisos' => [
            'titulo' => 'Pisos', 'nuevo' => 'Nuevo piso', 'tabla' => 'cat_pisos', 'pk' => 'id_piso', 'orden' => 'id_piso',
            'campos' => [
                'nombre' => ['label' => 'Piso', 'tipo' => 'text', 'req' => true, 'max' => 50],
            ],
            'usos' => [['inventario_fisico', 'id_piso'],
                ['traslados', 'id_piso_origen'], ['traslados', 'id_piso_destino']],
        ],
        'areas' => [
            'titulo' => 'Áreas', 'nuevo' => 'Nueva área', 'tabla' => 'cat_areas', 'pk' => 'id_area', 'orden' => 'nombre',
            'campos' => [
                'nombre' => ['label' => 'Área / Dependencia', 'tipo' => 'text', 'req' => true, 'max' => 100],
            ],
            'usos' => [['inventario_fisico', 'id_area'],
                ['traslados', 'id_area_origen'], ['traslados', 'id_area_destino']],
        ],
        'marcas' => [
            'titulo' => 'Marcas', 'nuevo' => 'Nueva marca', 'tabla' => 'marca', 'pk' => 'mar_id', 'orden' => 'mar_nombre',
            'campos' => [
                'mar_nombre' => ['label' => 'Marca', 'tipo' => 'text', 'req' => true, 'max' => 255],
            ],
            'usos' => [['inventario_fisico', 'marca'], ['modelos', 'id_marca']],
        ],
        'modelos' => [
            'titulo' => 'Modelos', 'nuevo' => 'Nuevo modelo', 'tabla' => 'modelos', 'pk' => 'id_modelo', 'orden' => 'nombre',
            'campos' => [
                'id_marca' => ['label' => 'Marca', 'tipo' => 'select', 'req' => true,
                    'fk' => ['tabla' => 'marca', 'pk' => 'mar_id', 'texto' => 'mar_nombre']],
                'nombre' => ['label' => 'Modelo', 'tipo' => 'text', 'req' => true, 'max' => 150],
                'activo' => ['label' => 'Activo', 'tipo' => 'bool'],
            ],
            'usos' => [['inventario_fisico', 'id_modelo']],
        ],
    ];

    public function index()
    {
        $tipo = $this->tipoDesde($_GET['tipo'] ?? 'sedes');
        $def = self::DEF[$tipo];
        $catalogos = self::DEF;
        $db = (new Database())->getConnection();

        $columnas = ["t.`{$def['pk']}` AS _id"];
        foreach ($def['campos'] as $col => $campo) {
            $columnas[] = "t.`{$col}`";
            if ($campo['tipo'] === 'select') {
                $fk = $campo['fk'];
                $columnas[] = "(SELECT f.`{$fk['texto']}` FROM `{$fk['tabla']}` f WHERE f.`{$fk['pk']}` = t.`{$col}`) AS `{$col}__texto`";
            }
        }

        $registros = $db->query(
            'SELECT ' . implode(', ', $columnas) . " FROM `{$def['tabla']}` t ORDER BY t.`{$def['orden']}`"
        )->fetchAll(PDO::FETCH_ASSOC);

        $opciones = [];
        foreach ($def['campos'] as $col => $campo) {
            if ($campo['tipo'] === 'select') {
                $fk = $campo['fk'];
                $opciones[$col] = $db->query(
                    "SELECT `{$fk['pk']}` AS id, `{$fk['texto']}` AS texto FROM `{$fk['tabla']}` ORDER BY `{$fk['texto']}`"
                )->fetchAll(PDO::FETCH_ASSOC);
            }
        }

        $modulo = 'Catálogos Maestros';
        $currentView = 'catalogos';

        include __DIR__ . '/../View/Catalogo.php';
    }

    public function guardar()
    {
        $tipo = $this->tipoDesde($_POST['tipo'] ?? '');
        $def = self::DEF[$tipo];
        $db = (new Database())->getConnection();

        try {
            $id = (int) ($_POST['id'] ?? 0);
            $valores = [];

            foreach ($def['campos'] as $col => $campo) {
                $raw = $_POST[$col] ?? '';
                if (!is_scalar($raw)) {
                    $raw = '';
                }

                if ($campo['tipo'] === 'bool') {
                    $valores[$col] = ((string) $raw === '1') ? 1 : 0;
                    continue;
                }

                if ($campo['tipo'] === 'select') {
                    $v = (int) $raw;
                    if ($v <= 0) {
                        if (!empty($campo['req'])) {
                            throw new \InvalidArgumentException("El campo {$campo['label']} es obligatorio.");
                        }
                        $valores[$col] = null;
                        continue;
                    }
                    $fk = $campo['fk'];
                    $stmt = $db->prepare("SELECT COUNT(*) FROM `{$fk['tabla']}` WHERE `{$fk['pk']}` = ?");
                    $stmt->execute([$v]);
                    if ((int) $stmt->fetchColumn() === 0) {
                        throw new \InvalidArgumentException("El valor elegido para {$campo['label']} no existe.");
                    }
                    $valores[$col] = $v;
                    continue;
                }

                $v = trim((string) $raw);
                if ($v === '' && !empty($campo['req'])) {
                    throw new \InvalidArgumentException("El campo {$campo['label']} es obligatorio.");
                }
                if (mb_strlen($v) > $campo['max']) {
                    throw new \InvalidArgumentException("{$campo['label']} no puede superar {$campo['max']} caracteres.");
                }
                $valores[$col] = $v === '' ? null : $v;
            }

            $params = [];
            foreach ($valores as $col => $v) {
                $params[':' . $col] = $v;
            }

            if ($id > 0) {
                $sets = implode(', ', array_map(static fn($c) => "`{$c}` = :{$c}", array_keys($valores)));
                $params[':_id'] = $id;
                $db->prepare("UPDATE `{$def['tabla']}` SET {$sets} WHERE `{$def['pk']}` = :_id")->execute($params);
                $accion = 'EDITAR';
                $verbo = 'actualizado';
            } else {
                $cols = implode(', ', array_map(static fn($c) => "`{$c}`", array_keys($valores)));
                $marcas = implode(', ', array_keys($params));
                $db->prepare("INSERT INTO `{$def['tabla']}` ({$cols}) VALUES ({$marcas})")->execute($params);
                $accion = 'CREAR';
                $verbo = 'creado';
            }

            $etiqueta = (string) ($valores['nombre'] ?? $valores['mar_nombre'] ?? $id);
            (new Auditoria($db))->crear($accion, "Catálogo {$def['titulo']}: registro {$verbo} ({$etiqueta})", 'CATALOGOS');

            header('Location: /catalogos?tipo=' . $tipo . '&success=1');
        } catch (\InvalidArgumentException $e) {
            header('Location: /catalogos?tipo=' . $tipo . '&error=' . urlencode($e->getMessage()));
        } catch (PDOException $e) {
            $mensaje = ((int) ($e->errorInfo[1] ?? 0) === 1062)
                ? 'Ya existe un registro con esos datos.'
                : 'No fue posible guardar el registro.';
            error_log('[CATALOGO] ' . $e->getMessage());
            header('Location: /catalogos?tipo=' . $tipo . '&error=' . urlencode($mensaje));
        }
        exit;
    }

    public function eliminar()
    {
        $tipo = $this->tipoDesde($_POST['tipo'] ?? '');
        $def = self::DEF[$tipo];
        $id = (int) ($_POST['id'] ?? 0);
        $db = (new Database())->getConnection();

        try {
            if ($id <= 0) {
                throw new \InvalidArgumentException('Registro inválido.');
            }

            // Las FK de inventario usan ON DELETE SET NULL: sin esta revision se
            // perderia la ubicacion/marca de los activos en silencio.
            $enUso = 0;
            foreach ($def['usos'] as [$tabla, $columna]) {
                $stmt = $db->prepare("SELECT COUNT(*) FROM `{$tabla}` WHERE `{$columna}` = ?");
                $stmt->execute([$id]);
                $enUso += (int) $stmt->fetchColumn();
            }
            if ($enUso > 0) {
                throw new \InvalidArgumentException(
                    "No se puede eliminar: está en uso por {$enUso} registro(s). Desactívelo si el catálogo lo permite."
                );
            }

            $stmt = $db->prepare("SELECT * FROM `{$def['tabla']}` WHERE `{$def['pk']}` = ?");
            $stmt->execute([$id]);
            $fila = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$fila) {
                throw new \InvalidArgumentException('El registro no existe.');
            }

            $db->prepare("DELETE FROM `{$def['tabla']}` WHERE `{$def['pk']}` = ?")->execute([$id]);

            $etiqueta = (string) ($fila['nombre'] ?? $fila['mar_nombre'] ?? $id);
            (new Auditoria($db))->crear('ELIMINAR', "Catálogo {$def['titulo']}: registro eliminado ({$etiqueta})", 'CATALOGOS');

            header('Location: /catalogos?tipo=' . $tipo . '&deleted=1');
        } catch (\InvalidArgumentException $e) {
            header('Location: /catalogos?tipo=' . $tipo . '&error=' . urlencode($e->getMessage()));
        } catch (PDOException $e) {
            error_log('[CATALOGO] ' . $e->getMessage());
            header('Location: /catalogos?tipo=' . $tipo . '&error=' . urlencode('No fue posible eliminar el registro.'));
        }
        exit;
    }

    private function tipoDesde($valor): string
    {
        return (is_string($valor) && isset(self::DEF[$valor])) ? $valor : 'sedes';
    }
}