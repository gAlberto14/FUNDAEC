<?php
namespace App\Controller;

use App\Models\Database;
use App\Models\Notificacion;
use App\Models\Pqrs;

class PqrsController
{
    private const MAX_IMAGENES = 4;
    private const MAX_IMAGEN_MB = 5;

    private function tieneAccesoPqrs()
    {
        $usuarioCedula = (int) ($_SESSION['user_id'] ?? 0);
        if ($usuarioCedula <= 0) {
            return false;
        }

        try {
            $db = (new Database())->getConnection();
            $stmt = $db->prepare("SELECT r.rol_nombre
                                  FROM usuarios u
                                  LEFT JOIN roles r ON u.rol = r.rol_id
                                  WHERE u.usuario_cedula = :cedula
                                  LIMIT 1");
            $stmt->execute([':cedula' => $usuarioCedula]);
            $rolNombre = (string) ($stmt->fetchColumn() ?: '');
            $rolNombre = mb_strtoupper(trim($rolNombre), 'UTF-8');
            return in_array($rolNombre, ['ADMINISTRADOR', 'RECURSOS HUMANOS'], true);
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function denegarAcceso($esAjax = false)
    {
        if ($esAjax) {
            http_response_code(403);
            $this->responderJson(false, 'No autorizado para gestionar PQRS');
        }

        http_response_code(403);
        header("Location: /");
        exit;
    }

    private function responderJson($success, $message, $extra = [])
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(array_merge([
            'success' => (bool) $success,
            'message' => $message
        ], $extra));
        exit;
    }

    public function index()
    {
        if (!$this->tieneAccesoPqrs()) {
            $this->denegarAcceso(false);
        }

        $db = (new Database())->getConnection();
        $pqrModel = new Pqrs($db);

        $filtro = $_GET['filtro'] ?? 'all';
        $solicitudes = $pqrModel->obtenerTodas($filtro);
        $stats = $pqrModel->estadisticas();

        include __DIR__ . '/../View/Pqrs.php';
    }

    public function gestionar()
    {
        $esAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || (isset($_POST['_ajax']) && $_POST['_ajax'] === '1')
            || (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);

        if (!$this->tieneAccesoPqrs()) {
            $this->denegarAcceso($esAjax);
        }

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                if ($esAjax) {
                    $this->responderJson(false, 'Metodo no permitido');
                }
                header("Location: /pqrs");
                exit;
            }

            $db = (new Database())->getConnection();
            $pqrModel = new Pqrs($db);

            $idPqrs = (int) ($_POST['id_pqrs'] ?? 0);
            $accion = trim($_POST['accion'] ?? '');
            $respuesta = trim($_POST['respuesta'] ?? '');
            $usuarioCedula = $_SESSION['user_id'] ?? null;
            $respuestaImagenes = null;

            if (!$usuarioCedula || $idPqrs <= 0 || $accion === '') {
                if ($esAjax) {
                    $this->responderJson(false, 'Datos incompletos');
                }
                header("Location: /pqrs?error=1");
                exit;
            }

            if (($accion === 'responder_cerrar' || $accion === 'marcar_resuelto') && $respuesta === '') {
                if ($esAjax) {
                    $this->responderJson(false, 'Debe escribir una respuesta para cerrar o resolver la solicitud');
                }
                header("Location: /pqrs?error=2");
                exit;
            }

            $registro = $pqrModel->obtenerPorId($idPqrs);
            if (!$registro) {
                if ($esAjax) {
                    $this->responderJson(false, 'La solicitud no existe');
                }
                header("Location: /pqrs?error=1");
                exit;
            }

            $imagenesActuales = $registro['respuesta_imagenes'] ?? [];
            $eliminarImagenes = [];
            if (isset($_POST['eliminar_imagenes']) && $_POST['eliminar_imagenes'] !== '') {
                $tmpEliminar = json_decode((string) $_POST['eliminar_imagenes'], true);
                if (is_array($tmpEliminar)) {
                    $eliminarImagenes = array_values(array_filter(array_map('strval', $tmpEliminar)));
                }
            }

            $imagenesRestantes = array_values(array_filter($imagenesActuales, function ($img) use ($eliminarImagenes) {
                return !in_array($img, $eliminarImagenes, true);
            }));

            $archivos = [];
            if (isset($_FILES['respuesta_imagenes']) && is_array($_FILES['respuesta_imagenes']['name'] ?? null)) {
                $nombres = $_FILES['respuesta_imagenes']['name'];
                $tmpNames = $_FILES['respuesta_imagenes']['tmp_name'];
                $errores = $_FILES['respuesta_imagenes']['error'];
                $sizes = $_FILES['respuesta_imagenes']['size'];

                for ($i = 0; $i < count($nombres); $i++) {
                    $error = (int) ($errores[$i] ?? UPLOAD_ERR_NO_FILE);
                    if ($error === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }
                    $archivos[] = [
                        'name' => (string) ($nombres[$i] ?? ''),
                        'tmp_name' => (string) ($tmpNames[$i] ?? ''),
                        'error' => $error,
                        'size' => (int) ($sizes[$i] ?? 0),
                    ];
                }
            }

            if (count($imagenesRestantes) + count($archivos) > self::MAX_IMAGENES) {
                $msg = 'Maximo ' . self::MAX_IMAGENES . ' imagenes por respuesta';
                if ($esAjax) {
                    $this->responderJson(false, $msg);
                }
                header("Location: /pqrs?error=8");
                exit;
            }

            $permitidas = ['jpg', 'jpeg', 'png', 'webp'];
            $maxBytes = self::MAX_IMAGEN_MB * 1024 * 1024;
            $nuevasImagenes = [];
            if (!empty($archivos)) {
                $dirPublico = __DIR__ . '/../../public/uploads/pqrs';
                if (!is_dir($dirPublico) && !@mkdir($dirPublico, 0775, true) && !is_dir($dirPublico)) {
                    if ($esAjax) {
                        $this->responderJson(false, 'No fue posible preparar el almacenamiento de imagen');
                    }
                    header("Location: /pqrs?error=5");
                    exit;
                }

                foreach ($archivos as $archivo) {
                    if ($archivo['error'] !== UPLOAD_ERR_OK) {
                        if ($esAjax) {
                            $this->responderJson(false, 'No fue posible subir una de las imagenes');
                        }
                        header("Location: /pqrs?error=3");
                        exit;
                    }

                    if ($archivo['size'] > $maxBytes) {
                        $msg = 'Cada imagen debe pesar maximo ' . self::MAX_IMAGEN_MB . ' MB';
                        if ($esAjax) {
                            $this->responderJson(false, $msg);
                        }
                        header("Location: /pqrs?error=9");
                        exit;
                    }

                    $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
                    if (!in_array($ext, $permitidas, true)) {
                        if ($esAjax) {
                            $this->responderJson(false, 'Formato de imagen no permitido');
                        }
                        header("Location: /pqrs?error=4");
                        exit;
                    }

                    if (!is_uploaded_file($archivo['tmp_name'])) {
                        if ($esAjax) {
                            $this->responderJson(false, 'Archivo de imagen no valido');
                        }
                        header("Location: /pqrs?error=6");
                        exit;
                    }

                    $suffix = substr(md5(uniqid((string) mt_rand(), true)), 0, 8);
                    $nombreFinal = 'pqr_' . $idPqrs . '_' . date('YmdHis') . '_' . $suffix . '.' . $ext;
                    $destino = $dirPublico . '/' . $nombreFinal;
                    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
                        if ($esAjax) {
                            $this->responderJson(false, 'No fue posible guardar una de las imagenes');
                        }
                        header("Location: /pqrs?error=7");
                        exit;
                    }

                    $nuevasImagenes[] = '/uploads/pqrs/' . $nombreFinal;
                }
            }

            foreach ($eliminarImagenes as $imgEliminar) {
                if (strpos($imgEliminar, '/uploads/pqrs/') === 0) {
                    $rutaFisica = __DIR__ . '/../../public' . $imgEliminar;
                    if (is_file($rutaFisica)) {
                        @unlink($rutaFisica);
                    }
                }
            }

            $imagenesFinales = array_values(array_merge($imagenesRestantes, $nuevasImagenes));
            $respuestaImagenes = json_encode($imagenesFinales, JSON_UNESCAPED_SLASHES);

            $ok = $pqrModel->gestionar(
                $idPqrs,
                $respuesta !== '' ? $respuesta : null,
                $accion,
                $usuarioCedula,
                $respuestaImagenes
            );

            if ($ok) {
                $estadoFinal = 'Pendiente';
                if ($accion === 'guardar_proceso') {
                    $estadoFinal = 'En proceso';
                } elseif ($accion === 'marcar_resuelto') {
                    $estadoFinal = 'Resuelto';
                } elseif ($accion === 'responder_cerrar') {
                    $estadoFinal = 'Cerrado';
                }

                $destinatario = (int) ($registro['usuario_cedula'] ?? 0);
                $codigo = trim((string) ($registro['codigo'] ?? ''));
                $tipo = trim((string) ($registro['tipo'] ?? 'PQR'));
                $categoria = trim((string) ($registro['categoria'] ?? ''));
                
                // Obtener nombre del respondedor
                $sqlRespondedor = "SELECT CONCAT(primer_nombre, ' ', primer_apellido) as nombre
                                   FROM usuarios WHERE usuario_cedula = ?";
                $stmtResp = $db->prepare($sqlRespondedor);
                $stmtResp->execute([$usuarioCedula]);
                $respondio = $stmtResp->fetchColumn() ?: 'Equipo de soporte';
                
                $respuestaNotificacion = $respuesta !== '' ? $respuesta : 'Sin respuesta escrita';

                if ($destinatario > 0) {
                    // ✅ Notificación PARA EL USUARIO que creó la PQRS
                    $tituloNotif = 'Actualización de tu PQRS' . ($codigo !== '' ? " ({$codigo})" : '');
                    $descripcionNotif = "Estado actual: {$estadoFinal}\n";
                    $descripcionNotif .= "Tipo: {$tipo}" . ($categoria !== '' ? " - {$categoria}" : '') . "\n";
                    $descripcionNotif .= "Respondió: {$respondio}\n";
                    $descripcionNotif .= "Respuesta oficial:\n{$respuestaNotificacion}";

                    $notificacionModel = new Notificacion($db);
                    $notificacionModel->crear(
                        'sistema',
                        $tituloNotif,
                        $descripcionNotif,
                        $estadoFinal === 'Cerrado' ? 'alta' : 'media',
                        $idPqrs,
                        'pqrs',
                        $destinatario // ✅ Dirigida al usuario creador
                    );
                    
                    // ✅ Notificación PARA RECURSOS HUMANOS Y ADMINISTRADORES
                    $notificacionModel->crear(
                        'sistema',
                        "PQRS {$codigo} Actualizada",
                        "La PQRS de {$tipo} ha sido actualizada al estado: {$estadoFinal}. Respondida por: {$respondio}",
                        'baja',
                        $idPqrs,
                        'pqrs'
                        // NULL = visible para admins y RH
                    );
                }
            }

            if ($esAjax) {
                $this->responderJson(
                    (bool) $ok,
                    $ok ? 'Solicitud actualizada correctamente' : 'No fue posible actualizar la solicitud',
                    ['imagenes' => $imagenesFinales, 'max_imagenes' => self::MAX_IMAGENES, 'max_mb' => self::MAX_IMAGEN_MB]
                );
            }

            header("Location: /pqrs" . ($ok ? "?ok=1" : "?error=1"));
            exit;
        } catch (\Throwable $e) {
            if ($esAjax) {
                $this->responderJson(false, 'Error interno al procesar la solicitud');
            }
            header("Location: /pqrs?error=1");
            exit;
        }
    }

    public function crear()
    {
        $esAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || (isset($_POST['_ajax']) && $_POST['_ajax'] === '1')
            || (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                if ($esAjax) {
                    $this->responderJson(false, 'Metodo no permitido');
                }
                header("Location: /");
                exit;
            }

            $usuarioCedula = $_SESSION['user_id'] ?? null;
            $tipo = $_POST['tipo'] ?? '';
            $categoria = $_POST['categoria'] ?? '';
            $mensaje = $_POST['mensaje'] ?? '';
            $prioridad = $_POST['prioridad'] ?? 'Normal';
            $archivos = [];

            if (!$usuarioCedula) {
                if ($esAjax) {
                    $this->responderJson(false, 'Sesion no valida');
                }
                header("Location: /");
                exit;
            }

            if (isset($_FILES['mensaje_imagenes']) && is_array($_FILES['mensaje_imagenes']['name'] ?? null)) {
                $nombres = $_FILES['mensaje_imagenes']['name'];
                $tmpNames = $_FILES['mensaje_imagenes']['tmp_name'];
                $errores = $_FILES['mensaje_imagenes']['error'];
                $sizes = $_FILES['mensaje_imagenes']['size'];

                for ($i = 0; $i < count($nombres); $i++) {
                    $error = (int) ($errores[$i] ?? UPLOAD_ERR_NO_FILE);
                    if ($error === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }
                    $archivos[] = [
                        'name' => (string) ($nombres[$i] ?? ''),
                        'tmp_name' => (string) ($tmpNames[$i] ?? ''),
                        'error' => $error,
                        'size' => (int) ($sizes[$i] ?? 0),
                    ];
                }
            }

            if (count($archivos) > self::MAX_IMAGENES) {
                $msg = 'Maximo ' . self::MAX_IMAGENES . ' imagenes por solicitud';
                if ($esAjax) {
                    $this->responderJson(false, $msg);
                }
                header("Location: /pqrs?error=8");
                exit;
            }

            $permitidas = ['jpg', 'jpeg', 'png', 'webp'];
            $maxBytes = self::MAX_IMAGEN_MB * 1024 * 1024;
            foreach ($archivos as $archivo) {
                if ($archivo['error'] !== UPLOAD_ERR_OK) {
                    if ($esAjax) {
                        $this->responderJson(false, 'No fue posible subir una de las imagenes');
                    }
                    header("Location: /pqrs?error=3");
                    exit;
                }

                if ($archivo['size'] > $maxBytes) {
                    $msg = 'Cada imagen debe pesar maximo ' . self::MAX_IMAGEN_MB . ' MB';
                    if ($esAjax) {
                        $this->responderJson(false, $msg);
                    }
                    header("Location: /pqrs?error=9");
                    exit;
                }

                $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $permitidas, true)) {
                    if ($esAjax) {
                        $this->responderJson(false, 'Formato de imagen no permitido');
                    }
                    header("Location: /pqrs?error=4");
                    exit;
                }

                if (!is_uploaded_file($archivo['tmp_name'])) {
                    if ($esAjax) {
                        $this->responderJson(false, 'Archivo de imagen no valido');
                    }
                    header("Location: /pqrs?error=6");
                    exit;
                }
            }

            $db = (new Database())->getConnection();
            $pqrModel = new Pqrs($db);
            $creado = $pqrModel->crear($usuarioCedula, $tipo, $categoria, $mensaje, $prioridad);

            if (!$creado) {
                if ($esAjax) {
                    $this->responderJson(false, 'No fue posible crear la solicitud');
                }
                header("Location: /?error=1");
                exit;
            }

            $imagenesMensaje = [];
            if (!empty($archivos)) {
                $idPqrs = (int) ($creado['id_pqrs'] ?? 0);
                $codigo = (string) ($creado['codigo'] ?? ('PQR-' . time()));
                $codigoSeguro = preg_replace('/[^A-Z0-9\-]/i', '', $codigo) ?: ('PQR' . time());

                $dirPublico = __DIR__ . '/../../public/uploads/pqrs';
                if (!is_dir($dirPublico) && !@mkdir($dirPublico, 0775, true) && !is_dir($dirPublico)) {
                    if ($esAjax) {
                        $this->responderJson(false, 'No fue posible preparar el almacenamiento de imagen');
                    }
                    header("Location: /pqrs?error=5");
                    exit;
                }

                foreach ($archivos as $archivo) {
                    $ext = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
                    $suffix = substr(md5(uniqid((string) mt_rand(), true)), 0, 8);
                    $nombreFinal = 'pqr_req_' . $codigoSeguro . '_' . $suffix . '.' . $ext;
                    $destino = $dirPublico . '/' . $nombreFinal;

                    if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
                        if ($esAjax) {
                            $this->responderJson(false, 'No fue posible guardar una de las imagenes');
                        }
                        header("Location: /pqrs?error=7");
                        exit;
                    }

                    $imagenesMensaje[] = '/uploads/pqrs/' . $nombreFinal;
                }

                if ($idPqrs > 0 && !empty($imagenesMensaje)) {
                    $okImgs = $pqrModel->actualizarImagenesMensaje($idPqrs, json_encode($imagenesMensaje, JSON_UNESCAPED_SLASHES));
                    if (!$okImgs) {
                        if ($esAjax) {
                            $this->responderJson(false, 'La solicitud se creo, pero no fue posible guardar las imagenes adjuntas');
                        }
                        header("Location: /pqrs?error=7");
                        exit;
                    }
                }
            }

            // ✅ Notificación PARA EL USUARIO que creó la PQRS
            $notificacionModel = new Notificacion($db);
            $notificacionModel->crear(
                'sistema',
                'PQRS Creada Exitosamente',
                "Tu {$tipo} ha sido registrada con el código {$creado['codigo']}. Recibirás actualizaciones cuando sea atendida.",
                'media',
                $creado['id_pqrs'],
                'pqrs',
                $usuarioCedula // ✅ Dirigida al usuario creador
            );
            
            // ✅ Notificación PARA RECURSOS HUMANOS Y ADMINISTRADORES
            $sqlUsuario = "SELECT CONCAT(primer_nombre, ' ', primer_apellido) as nombre
                           FROM usuarios WHERE usuario_cedula = ?";
            $stmtUsr = $db->prepare($sqlUsuario);
            $stmtUsr->execute([$usuarioCedula]);
            $nombreUsuario = $stmtUsr->fetchColumn() ?: "Usuario {$usuarioCedula}";
            
            $notificacionModel->crear(
                'sistema',
                "Nueva PQRS: {$creado['codigo']}",
                "Nueva {$tipo} creada por {$nombreUsuario}. Categoría: {$categoria}. Prioridad: {$prioridad}",
                $prioridad === 'Urgente' ? 'alta' : 'media',
                $creado['id_pqrs'],
                'pqrs'
                // NULL = visible para admins y RH
            );

            if ($esAjax) {
                $this->responderJson(true, 'PQRS creada correctamente', array_merge($creado, [
                    'imagenes' => $imagenesMensaje,
                    'max_imagenes' => self::MAX_IMAGENES,
                    'max_mb' => self::MAX_IMAGEN_MB
                ]));
                
            }

            header("Location: /pqrs");
            exit;
        } catch (\Throwable $e) {
            if ($esAjax) {
                $this->responderJson(false, 'Error interno al crear la solicitud');
            }
            header("Location: /?error=1");
            exit;
        }
    }

    public function detalle()
    {
        $esAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false);

        if (!$esAjax) {
            http_response_code(405);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['success' => false, 'message' => 'Metodo no permitido']);
            exit;
        }

        try {
            $idPqrs = (int) ($_GET['id'] ?? 0);
            $usuarioCedula = (int) ($_SESSION['user_id'] ?? 0);

            if ($idPqrs <= 0 || $usuarioCedula <= 0) {
                $this->responderJson(false, 'Datos incompletos');
            }

            $db = (new Database())->getConnection();
            $pqrModel = new Pqrs($db);
            $registro = $pqrModel->obtenerPorId($idPqrs);

            if (!$registro) {
                $this->responderJson(false, 'La solicitud no existe');
            }

            $esGestor = $this->tieneAccesoPqrs();
            $esPropietario = (int) ($registro['usuario_cedula'] ?? 0) === $usuarioCedula;
            if (!$esGestor && !$esPropietario) {
                http_response_code(403);
                $this->responderJson(false, 'No autorizado para ver esta PQRS');
            }

            $stmt = $db->prepare("SELECT u.primer_nombre, u.primer_apellido, r.rol_nombre,
                                         ru.primer_nombre AS respondido_primer_nombre, ru.primer_apellido AS respondido_primer_apellido
                                  FROM pqrs p
                                  INNER JOIN usuarios u ON p.usuario_cedula = u.usuario_cedula
                                  LEFT JOIN roles r ON u.rol = r.rol_id
                                  LEFT JOIN usuarios ru ON p.respondido_por = ru.usuario_cedula
                                  WHERE p.id_pqrs = :id
                                  LIMIT 1");
            $stmt->execute([':id' => $idPqrs]);
            $meta = $stmt->fetch(\PDO::FETCH_ASSOC) ?: [];

            $payload = array_merge($registro, $meta, [
                'respondido_por_nombre' => trim(
                    ((string) ($meta['respondido_primer_nombre'] ?? '')) . ' ' . ((string) ($meta['respondido_primer_apellido'] ?? ''))
                )
            ]);

            $this->responderJson(true, 'Detalle obtenido', ['item' => $payload]);
        } catch (\Throwable $e) {
            $this->responderJson(false, 'Error interno al consultar detalle');
        }
    }
}