<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\cotizacionModel;
use App\Models\productosregistradosModel;

class registro_cotizacionesController
{
    // Tabla donde se guardan los productos de cada cotización
    private $tablaDetalle = 'detalle_cotizacion';
    private $colDetalle = [
        'cotizacion' => 'id_cot_pk',
        'producto'   => 'id_pro_pk',
        'cantidad'   => 'cantidadProductos_dcot',
        'precio'     => 'precioUnitario_dcot',
        'subtotal'   => 'subtotal_dcot',
    ];

    // Días de vigencia que se suman a la fecha de solicitud
    private $diasVigencia = 10;

    // Plazo en días que permanece desactivada/vencida antes de poder eliminarse
    private $diasRetencionDesactivada = 90;

    private function sinSesion()
    {
        return !session()->has('usuario_id');
    }

    // < 0.47 baja al entero; >= 0.47 y <= 0.50 cobra .50; > 0.50 sube al siguiente entero
    private function aplicarReglaCentavos(float $monto): float
    {
        $montoRedondeado = round($monto, 2);
        $entero          = (int) floor($montoRedondeado);
        $centavos        = round($montoRedondeado - $entero, 2);

        if ($centavos > 0.50) {
            return (float) ($entero + 1);
        }

        if ($centavos >= 0.47) {
            return (float) ($entero + 0.50);
        }

        return (float) $entero;
    }

    // Detecta las columnas nombre / apellido paterno / apellido materno de clientes
    private function columnasCliente()
    {
        $r = ['nombre' => null, 'paterno' => null, 'materno' => null];
        foreach (Schema::connection('mysql')->getColumnListing('clientes') as $col) {
            if (preg_match('/paterno/i', $col)) {
                $r['paterno'] = $r['paterno'] ?? $col;
            } elseif (preg_match('/materno/i', $col)) {
                $r['materno'] = $r['materno'] ?? $col;
            } elseif (preg_match('/^nombre/i', $col)) {
                $r['nombre'] = $r['nombre'] ?? $col;
            }
        }
        return $r;
    }

    // Busca al cliente por nombre completo; si no existe lo crea. Regresa su id.
    private function buscarOCrearCliente($nombre, $paterno, $materno)
    {
        if (!Schema::connection('mysql')->hasTable('clientes')) {
            throw new \Exception("No existe la tabla 'clientes'.");
        }

        $cols = $this->columnasCliente();
        if (!$cols['nombre']) {
            throw new \Exception("No se encontró la columna del nombre en la tabla 'clientes'.");
        }

        $q = DB::connection('mysql')->table('clientes')->where($cols['nombre'], $nombre);

        if ($cols['paterno']) {
            $q->where($cols['paterno'], $paterno);
        }
        if ($cols['materno']) {
            $c = $cols['materno'];
            if ($materno === '') {
                $q->where(function ($w) use ($c) {
                    $w->whereNull($c)->orWhere($c, '');
                });
            } else {
                $q->where($c, $materno);
            }
        }

        $id = $q->value('id_cli_pk');
        if ($id) {
            return $id;
        }

        $datos = [$cols['nombre'] => $nombre];
        if ($cols['paterno']) {
            $datos[$cols['paterno']] = $paterno;
        }
        if ($cols['materno']) {
            $datos[$cols['materno']] = ($materno === '') ? null : $materno;
        }

        foreach (DB::connection('mysql')->select('SHOW COLUMNS FROM `clientes`') as $col) {
            $nombreCol   = $col->Field;
            $extra       = strtolower((string) $col->Extra);
            $obligatoria = ($col->Null === 'NO')
                && ($col->Default === null)
                && strpos($extra, 'auto_increment') === false
                && strpos($extra, 'generated') === false;

            if (!$obligatoria || $nombreCol === 'id_cli_pk' || array_key_exists($nombreCol, $datos)) {
                continue;
            }

            $tipo = strtolower($col->Type);
            if (preg_match('/int|decimal|numeric|float|double|bit|year/', $tipo)) {
                $datos[$nombreCol] = 0;
            } elseif (strpos($tipo, 'datetime') === 0 || strpos($tipo, 'timestamp') === 0) {
                $datos[$nombreCol] = date('Y-m-d H:i:s');
            } elseif (strpos($tipo, 'date') === 0) {
                $datos[$nombreCol] = date('Y-m-d');
            } elseif (strpos($tipo, 'time') === 0) {
                $datos[$nombreCol] = '00:00:00';
            } elseif (strpos($tipo, 'enum(') === 0 && preg_match("/enum\('([^']*)'/i", $col->Type, $m)) {
                $datos[$nombreCol] = $m[1];
            } else {
                $datos[$nombreCol] = '';
            }
        }

        return DB::connection('mysql')->table('clientes')->insertGetId($datos, 'id_cli_pk');
    }

    // Nombre, apellido paterno y materno de un cliente (para llenar el formulario al editar)
    private function datosCliente($idCliente)
    {
        $vacio = ['nombre' => '', 'paterno' => '', 'materno' => ''];

        if (!$idCliente || !Schema::connection('mysql')->hasTable('clientes')) {
            return $vacio;
        }

        $cols = $this->columnasCliente();
        $fila = DB::connection('mysql')->table('clientes')->where('id_cli_pk', $idCliente)->first();
        if (!$fila) {
            return $vacio;
        }

        return [
            'nombre'  => $cols['nombre']  ? ($fila->{$cols['nombre']}  ?? '') : '',
            'paterno' => $cols['paterno'] ? ($fila->{$cols['paterno']} ?? '') : '',
            'materno' => $cols['materno'] ? ($fila->{$cols['materno']} ?? '') : '',
        ];
    }

    // Clasificaciones activas para el primer select en cascada
    private function catalogoClasificaciones()
    {
        try {
            if (!Schema::connection('mysql')->hasTable('clasificaciones')) {
                return [];
            }

            $q = DB::connection('mysql')->table('clasificaciones');
            if (Schema::connection('mysql')->hasColumn('clasificaciones', 'estado_clas')) {
                $q->where('estado_clas', 1);
            }

            return $q->orderBy('id_clasificacion_pk')
                ->get(['id_clasificacion_pk', 'nombre_clasificacion'])
                ->map(function ($cl) {
                    return [
                        'id'     => (int) $cl->id_clasificacion_pk,
                        'nombre' => trim((string) $cl->nombre_clasificacion),
                    ];
                })
                ->values()
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    // Catálogo de productos activos con su clasificación, tipo, rendimiento, precio y stock
    private function catalogoProductos()
    {
        try {
            $cols = Schema::connection('mysql')->getColumnListing('productos');
            $colCla = in_array('id_clasificacion_pk', $cols)
                ? 'id_clasificacion_pk'
                : (in_array('id_clasificacion_fk', $cols) ? 'id_clasificacion_fk' : 'id_clasificacion_pk');

            $query = productosregistradosModel::query();
            if (in_array('estado_pro', $cols)) {
                $query->whereIn('estado_pro', ['1', 1, 'Activo', 'activo', true]);
            }

            return $query->orderBy('nombre_pro')
                ->get()
                ->map(function ($p) use ($colCla) {
                    $rendimiento = (float) ($p->rendimiento_caja_pro ?? 0);
                    $usaCajasM2  = $rendimiento > 0;
                    $precioRef   = $usaCajasM2
                        ? (float) ($p->precio_m2_pro ?? 0)
                        : (float) ($p->precioUnitario_pro ?? 0);

                    return [
                        'id'               => (int) $p->id_pro_pk,
                        'id_clasificacion' => (int) ($p->{$colCla} ?? 0),
                        'nombre'           => trim((string) ($p->nombre_pro ?? '')),
                        'color'            => trim((string) ($p->color_pro ?? '')),
                        'tipo'             => trim((string) ($p->tipo_pro ?? '')),
                        'formato'          => trim((string) ($p->formato_pro ?? '')),
                        'unidad'           => trim((string) ($p->unidadMedida ?? '')),
                        'rendimiento'      => $rendimiento,
                        'usa_m2'           => $usaCajasM2,
                        'precio'           => $precioRef,
                        'stock'            => (int) ($p->stock_actual ?? 0),
                    ];
                })
                ->values()
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    // Busca el modelo completo del producto registrado para obtener su ID y rendimiento real
    private function buscarProductoRegistrado(array $it)
    {
        if (!empty($it['id_pro']) && is_numeric($it['id_pro'])) {
            $prod = productosregistradosModel::where('id_pro_pk', (int) $it['id_pro'])->first();
            if ($prod) {
                return $prod;
            }
        }

        $q = productosregistradosModel::where('estado_pro', '1')->where('nombre_pro', $it['nombre']);
        if (!empty($it['id_clasificacion'])) {
            $q->where('id_clasificacion_pk', (int) $it['id_clasificacion']);
        }
        if (!empty($it['tipo'])) {
            $q->where('tipo_pro', $it['tipo']);
        }
        if (!empty($it['unidad'])) {
            $q->where('unidadMedida', $it['unidad']);
        }
        if (!empty($it['color'])) {
            $q->where('color_pro', $it['color']);
        }

        $prod = $q->orderBy('id_pro_pk')->first();
        if (!$prod) {
            throw new \Exception(
                "El producto '{$it['nombre']}' ({$it['tipo']}, {$it['unidad']}"
                . (!empty($it['color']) ? ", {$it['color']}" : '')
                . ") no está registrado."
            );
        }

        return $prod;
    }

    // Productos de una cotización existente (para mostrarlos al editar)
    private function productosDeCotizacion($idCotizacion)
    {
        if (!Schema::connection('mysql')->hasTable($this->tablaDetalle)) {
            return [];
        }

        $c = $this->colDetalle;

        $filas = DB::connection('mysql')->table($this->tablaDetalle)
            ->where($c['cotizacion'], $idCotizacion)
            ->get();

        $ids   = $filas->pluck($c['producto'])->unique()->all();
        $prods = productosregistradosModel::whereIn('id_pro_pk', $ids)->get()->keyBy('id_pro_pk');

        return $filas->map(function ($r) use ($c, $prods) {
            $idPro        = $r->{$c['producto']};
            $p            = $prods->get($idPro);
            $rendimiento  = (float) ($p->rendimiento_caja_pro ?? 0);
            $cajasOPiezas = (int) ($r->{$c['cantidad']} ?? 1);
            $precio       = (float) ($r->{$c['precio']} ?? 0);
            $metrosReales = $rendimiento > 0 ? round($cajasOPiezas * $rendimiento, 4) : null;
            $subtotal     = (float) ($r->{$c['subtotal']} ?? 0);

            return [
                'id_pro'           => (int) $idPro,
                'id_clasificacion' => (int) ($p->id_clasificacion_pk ?? 0),
                'nombre'           => $p->nombre_pro ?? '',
                'color'            => $p->color_pro ?? '',
                'tipo'             => $p->tipo_pro ?? '',
                'unidad'           => $p->unidadMedida ?? '',
                'rendimiento'      => $rendimiento,
                'm2_solicitados'   => $metrosReales,
                'metros_reales'    => $metrosReales,
                'cantidad'         => $cajasOPiezas,
                'precio'           => $precio,
                'subtotal'         => $subtotal,
                'stock'            => (int) ($p->stock_actual ?? 0),
            ];
        })->values()->all();
    }

    // Valida y recalcula los productos con la lógica de negocio
    private function leerProductos($json)
    {
        $lista = json_decode((string) $json, true);

        if (!is_array($lista) || count($lista) === 0) {
            return [null, 0, 'Agrega al menos un producto a la cotización'];
        }

        $items = [];
        $total = 0;

        foreach ($lista as $i => $p) {
            $nombre = trim((string) ($p['nombre'] ?? ''));
            $tipo   = trim((string) ($p['tipo'] ?? ''));
            $unidad = trim((string) ($p['unidad'] ?? ''));
            $color  = trim((string) ($p['color'] ?? ''));
            $precio = $p['precio'] ?? null;

            if ($nombre === '' || $tipo === '' || $unidad === '') {
                return [null, 0, 'El producto #' . ($i + 1) . ' está incompleto'];
            }
            if (!is_numeric($precio) || (float) $precio < 0) {
                return [null, 0, 'El precio del producto #' . ($i + 1) . ' no es válido'];
            }

            try {
                $prodDb = $this->buscarProductoRegistrado([
                    'id_pro'           => $p['id_pro'] ?? null,
                    'id_clasificacion' => $p['id_clasificacion'] ?? null,
                    'nombre'           => $nombre,
                    'tipo'             => $tipo,
                    'unidad'           => $unidad,
                    'color'            => $color,
                ]);
            } catch (\Throwable $e) {
                return [null, 0, $e->getMessage()];
            }

            $rendimiento = (float) ($prodDb->rendimiento_caja_pro ?? 0);
            $precio      = round((float) $precio, 2);

            if ($rendimiento > 0) {
                $m2Solicitados = $p['m2_solicitados'] ?? $p['cantidad'] ?? null;
                if (!is_numeric($m2Solicitados) || (float) $m2Solicitados <= 0) {
                    return [null, 0, 'Ingresa los metros cuadrados requeridos para el producto #' . ($i + 1)];
                }

                $m2Solicitados = (float) $m2Solicitados;
                $cajas         = (int) ceil($m2Solicitados / $rendimiento);
                $metrosReales  = round($cajas * $rendimiento, 4);
                $subtotal      = $this->aplicarReglaCentavos($metrosReales * $precio);

                $items[] = [
                    'id_pro'           => $prodDb->id_pro_pk,
                    'id_clasificacion' => (int) ($prodDb->id_clasificacion_pk ?? 0),
                    'nombre'           => $nombre,
                    'color'            => $color,
                    'tipo'             => $tipo,
                    'unidad'           => $unidad,
                    'rendimiento'      => $rendimiento,
                    'm2_solicitados'   => $m2Solicitados,
                    'metros_reales'    => $metrosReales,
                    'cantidad'         => $cajas,
                    'precio'           => $precio,
                    'subtotal'         => $subtotal,
                ];
            } else {
                $cantidad = $p['cantidad'] ?? null;
                if (!is_numeric($cantidad) || (int) $cantidad < 1) {
                    return [null, 0, 'La cantidad del producto #' . ($i + 1) . ' no es válida'];
                }

                $cantidad = (int) $cantidad;
                $subtotal = $this->aplicarReglaCentavos($cantidad * $precio);

                $items[] = [
                    'id_pro'           => $prodDb->id_pro_pk,
                    'id_clasificacion' => (int) ($prodDb->id_clasificacion_pk ?? 0),
                    'nombre'           => $nombre,
                    'color'            => $color,
                    'tipo'             => $tipo,
                    'unidad'           => $unidad,
                    'rendimiento'      => 0,
                    'm2_solicitados'   => null,
                    'metros_reales'    => null,
                    'cantidad'         => $cantidad,
                    'precio'           => $precio,
                    'subtotal'         => $subtotal,
                ];
            }

            $total += $subtotal;
        }

        return [$items, round($total, 2), null];
    }

    private function guardarDetalle($idCotizacion, array $items)
    {
        $c     = $this->colDetalle;
        $filas = [];

        foreach ($items as $it) {
            $filas[] = [
                $c['cotizacion'] => $idCotizacion,
                $c['producto']   => $it['id_pro'],
                $c['cantidad']   => $it['cantidad'],
                $c['precio']     => $it['precio'],
                $c['subtotal']   => $it['subtotal'],
            ];
        }

        DB::connection('mysql')->table($this->tablaDetalle)->insert($filas);
    }

    private function reglas()
    {
        return [
            'nombre'           => 'required|string|max:100',
            'apellido_paterno' => 'required|string|max:100',
            'apellido_materno' => 'nullable|string|max:100',
            'fecha'            => 'required|date_format:d/m/Y',
            'productos_json'   => 'required|string',
        ];
    }

    private function mensajes()
    {
        return [
            'nombre.required'           => 'Ingresa el nombre del cliente',
            'apellido_paterno.required' => 'Ingresa el apellido paterno',
            'fecha.required'            => 'Selecciona la fecha de solicitud',
            'fecha.date_format'         => 'La fecha debe tener el formato dd/mm/aaaa',
            'productos_json.required'   => 'Agrega al menos un producto a la cotización',
        ];
    }

    private function sinTablaDetalle()
    {
        return !Schema::connection('mysql')->hasTable($this->tablaDetalle);
    }

    private function mensajeSinTablaDetalle()
    {
        return "No existe la tabla '{$this->tablaDetalle}'.";
    }

    public function MiInterfaz8()
    {
        return $this->vistacrearcotizacion();
    }

    public function vistacrearcotizacion()
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        $cotizacion      = null;
        $cliente         = ['nombre' => '', 'paterno' => '', 'materno' => ''];
        $productos       = [];
        $clasificaciones = $this->catalogoClasificaciones();
        $catalogo        = $this->catalogoProductos();

        return view('registro_cotizaciones', compact('cotizacion', 'cliente', 'productos', 'clasificaciones', 'catalogo'));
    }

    public function guardarcotizacion(Request $request)
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        $request->validate($this->reglas(), $this->mensajes());

        [$items, $total, $errorProd] = $this->leerProductos($request->productos_json);
        if ($errorProd) {
            return back()->withInput()->with('error', $errorProd);
        }
        if ($this->sinTablaDetalle()) {
            return back()->withInput()->with('error', $this->mensajeSinTablaDetalle());
        }

        $fecha    = \DateTime::createFromFormat('d/m/Y', $request->fecha);
        $fechaSql = $fecha->format('Y-m-d');
        $vence    = (clone $fecha)->modify('+' . $this->diasVigencia . ' days')->format('Y-m-d');

        try {
            DB::connection('mysql')->transaction(function () use ($request, $items, $total, $fechaSql, $vence) {
                $idCli = $this->buscarOCrearCliente(
                    trim($request->nombre),
                    trim($request->apellido_paterno),
                    trim((string) $request->apellido_materno)
                );

                $datosCot = [
                    'id_cli_pk'            => $idCli,
                    'id_usu_pk'            => session('usuario_id'),
                    'fecha_cot'            => $fechaSql,
                    'fechaVencimiento_cot' => $vence,
                    'total_cot'            => $total,
                ];

                if (Schema::connection('mysql')->hasColumn('cotizaciones', 'estado_cot')) {
                    $datosCot['estado_cot'] = 1;
                }

                $idCot = cotizacionModel::insertGetId($datosCot, 'id_cot_pk');

                $this->guardarDetalle($idCot, $items);
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'No se pudo guardar: ' . $e->getMessage());
        }

        return redirect('/cotizacion')->with('ok', 'La cotización se registró con éxito');
    }

    public function vistaeditarcotizacion($id)
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        try {
            $cotizacion = cotizacionModel::where('id_cot_pk', $id)->first();

            if (!$cotizacion) {
                return redirect('/cotizacion')->with('error', 'La cotización no existe');
            }

            $cliente         = $this->datosCliente($cotizacion->id_cli_pk);
            $productos       = $this->productosDeCotizacion($id);
            $clasificaciones = $this->catalogoClasificaciones();
            $catalogo        = $this->catalogoProductos();
        } catch (\Throwable $e) {
            return response("Error al consultar la base de datos: " . $e->getMessage(), 500);
        }

        return view('registro_cotizaciones', compact('cotizacion', 'cliente', 'productos', 'clasificaciones', 'catalogo'));
    }

    public function actualizarcotizacion(Request $request, $id)
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        $request->validate($this->reglas(), $this->mensajes());

        [$items, $total, $errorProd] = $this->leerProductos($request->productos_json);
        if ($errorProd) {
            return back()->withInput()->with('error', $errorProd);
        }
        if ($this->sinTablaDetalle()) {
            return back()->withInput()->with('error', $this->mensajeSinTablaDetalle());
        }

        $fecha    = \DateTime::createFromFormat('d/m/Y', $request->fecha);
        $fechaSql = $fecha->format('Y-m-d');
        $vence    = (clone $fecha)->modify('+' . $this->diasVigencia . ' days')->format('Y-m-d');

        try {
            DB::connection('mysql')->transaction(function () use ($request, $id, $items, $total, $fechaSql, $vence) {
                $idCli = $this->buscarOCrearCliente(
                    trim($request->nombre),
                    trim($request->apellido_paterno),
                    trim((string) $request->apellido_materno)
                );

                $datosActualizacion = [
                    'id_cli_pk'            => $idCli,
                    'fecha_cot'            => $fechaSql,
                    'fechaVencimiento_cot' => $vence,
                    'total_cot'            => $total,
                ];

                if (Schema::connection('mysql')->hasColumn('cotizaciones', 'estado_cot')) {
                    $datosActualizacion['estado_cot'] = 1;
                }
                if (Schema::connection('mysql')->hasColumn('cotizaciones', 'fechaDesactivacion_cot')) {
                    $datosActualizacion['fechaDesactivacion_cot'] = null;
                }

                cotizacionModel::where('id_cot_pk', $id)->update($datosActualizacion);

                DB::connection('mysql')->table($this->tablaDetalle)
                    ->where($this->colDetalle['cotizacion'], $id)->delete();

                $this->guardarDetalle($id, $items);
            });
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'No se pudo actualizar: ' . $e->getMessage());
        }

        return redirect('/cotizacion')->with('ok', 'La cotización se actualizó con éxito');
    }

    public function desactivarcotizacion($id)
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        try {
            if (!Schema::connection('mysql')->hasColumn('cotizaciones', 'estado_cot')) {
                return redirect('/cotizacion')->with('error', 'Agrega primero la columna estado_cot en la tabla cotizaciones.');
            }

            $datos = ['estado_cot' => 0];
            if (Schema::connection('mysql')->hasColumn('cotizaciones', 'fechaDesactivacion_cot')) {
                $datos['fechaDesactivacion_cot'] = date('Y-m-d');
            }

            cotizacionModel::where('id_cot_pk', $id)->update($datos);
        } catch (\Throwable $e) {
            return redirect('/cotizacion')->with('error', 'No se pudo desactivar: ' . $e->getMessage());
        }

        return redirect('/cotizacion')->with(
            'ok',
            'La cotización se desactivó y se conservará por ' . $this->diasRetencionDesactivada . ' días antes de poder eliminarse.'
        );
    }

    public function reactivarcotizacion($id)
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        try {
            $nuevaVigencia = (new \DateTime('today'))
                ->modify('+' . $this->diasVigencia . ' days')
                ->format('Y-m-d');

            $datos = [
                'fechaVencimiento_cot' => $nuevaVigencia,
            ];

            if (Schema::connection('mysql')->hasColumn('cotizaciones', 'estado_cot')) {
                $datos['estado_cot'] = 1;
            }
            if (Schema::connection('mysql')->hasColumn('cotizaciones', 'fechaDesactivacion_cot')) {
                $datos['fechaDesactivacion_cot'] = null;
            }

            cotizacionModel::where('id_cot_pk', $id)->update($datos);
        } catch (\Throwable $e) {
            return redirect('/cotizacion')->with('error', 'No se pudo reactivar: ' . $e->getMessage());
        }

        return redirect('/cotizacion')->with(
            'ok',
            'La cotización se reactivó con nueva vigencia. Entra a Editar si necesitas actualizar precios.'
        );
    }

    public function eliminarcotizacion($id)
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        try {
            $cot = cotizacionModel::where('id_cot_pk', $id)->first();
            if (!$cot) {
                return redirect('/cotizacion')->with('error', 'La cotización no existe');
            }

            $estado = (int) ($cot->estado_cot ?? 1);
            $fechaReferencia = null;

            if ($estado === 0 && !empty($cot->fechaDesactivacion_cot)) {
                $fechaReferencia = new \DateTime($cot->fechaDesactivacion_cot);
            } elseif (!empty($cot->fechaVencimiento_cot)) {
                $fechaReferencia = new \DateTime($cot->fechaVencimiento_cot);
            }

            if ($fechaReferencia) {
                $diasTranscurridos = (int) $fechaReferencia->diff(new \DateTime('today'))->format('%r%a');
                if ($diasTranscurridos < $this->diasRetencionDesactivada) {
                    $faltan = $this->diasRetencionDesactivada - $diasTranscurridos;
                    return redirect('/cotizacion')->with(
                        'error',
                        "Aún no cumplen los {$this->diasRetencionDesactivada} días de espera para eliminar esta cotización (faltan {$faltan} días). Primero desactívala si ya no se usará."
                    );
                }
            }

            DB::connection('mysql')->transaction(function () use ($id) {
                if (!$this->sinTablaDetalle()) {
                    DB::connection('mysql')->table($this->tablaDetalle)
                        ->where($this->colDetalle['cotizacion'], $id)->delete();
                }
                cotizacionModel::where('id_cot_pk', $id)->delete();
            });
        } catch (\Throwable $e) {
            return redirect('/cotizacion')->with('error', 'No se pudo eliminar: ' . $e->getMessage());
        }

        return redirect('/cotizacion')->with('ok', 'La cotización se eliminó con éxito');
    }
}