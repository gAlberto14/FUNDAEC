<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Etiqueta Activo - FUNDAEC</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }
        .etiqueta {
            width: 76mm;
            min-height: 50mm;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 7mm 6mm;
            display: flex;
            gap: 5mm;
            align-items: center;
        }
        .etiqueta__info { flex: 1; min-width: 0; }
        .etiqueta__marca {
            font-size: 7px;
            font-weight: 800;
            letter-spacing: .18em;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 1.5mm;
        }
        .etiqueta__nombre {
            font-size: 11px;
            font-weight: 800;
            line-height: 1.15;
            margin: 0 0 1.5mm;
            word-break: break-word;
        }
        .etiqueta__codigo {
            font-family: "Courier New", monospace;
            font-size: 10px;
            font-weight: 700;
            margin: 0 0 1mm;
        }
        .etiqueta__dato {
            font-size: 7.5px;
            line-height: 1.3;
            color: #334155;
            margin: 0;
            word-break: break-word;
        }
        @media print {
            @page { size: 80mm 60mm; margin: 2mm; }
            body { background: #fff; padding: 0; display: block; }
            .etiqueta { border: 0; border-radius: 0; width: 100%; min-height: auto; padding: 2mm; }
        }
    </style>
</head>
<body>
    <div class="etiqueta">
        <div class="etiqueta__info">
            <p class="etiqueta__marca">FUNDAEC · Inventario</p>
            <p class="etiqueta__nombre"><?= $e($activo['nombre_activo']) ?></p>
            <p class="etiqueta__codigo"><?= $e($codigo) ?></p>
            <p class="etiqueta__dato">Sede: <?= $e($activo['sede_nombre'] ?? 'Sin sede') ?></p>
            <p class="etiqueta__dato">Piso: <?= $e($activo['piso_nombre'] ?? '—') ?></p>
            <p class="etiqueta__dato">Área: <?= $e($activo['area_nombre'] ?? '—') ?></p>
            <p class="etiqueta__dato">Estado: <?= $e($activo['estado_nombre'] ?? '—') ?></p>
        </div>
    </div>

    <div class="acciones" style="margin-top: 20px;">
        <a href="/inventario/fisico" style="margin-right: 10px;">Volver</a>
        <button type="button" onclick="window.print()">Imprimir etiqueta</button>
    </div>
</body>
</html>