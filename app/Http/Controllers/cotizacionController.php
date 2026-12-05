<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class cotizacionController
{
    private $diasRetencion = 90;

    private function expresionCliente(bool $hayClientes): string
    {
        if ($hayClientes) {
            try {
                $partes = [];
                foreach (Schema::connection('mysql')->getColumnListing('clientes') as $col) {
                    if (preg_match('/^(nombre|apellido)/i', $col)) {
                        $partes[] = 'cl.`' . str_replace('`', '', $col) . '`';
                    }
                }
                if ($partes) {
                    return "TRIM(CONCAT_WS(' ', " . implode(', ', $partes) . "))";
                }
            } catch (\Throwable $e) {
            }
        }
        return "CONCAT('Cliente ', c.id_cli_pk)";
    }

    private function construirConsultaBase(Request $request, bool $hayClientes, bool $tieneEstado, bool $tieneFechaDesact)
    {
        $cliente  = $this->expresionCliente($hayClientes);
        $vendedor = "TRIM(CONCAT_WS(' ', u.nombre, u.apellidoPaterno, u.apellidoMaterno))";
        $busqueda = trim((string) $request->input('q', ''));

        $consulta = DB::connection('mysql')->table('cotizaciones as c');

        if ($hayClientes) {
            $consulta->leftJoin('clientes as cl', 'cl.id_cli_pk', '=', 'c.id_cli_pk');
        }
        $consulta->leftJoin('usuarios as u', 'u.id_usu_pk', '=', 'c.id_usu_pk');

        $columnas = [
            'c.id_cot_pk',
            'c.fecha_cot',
            'c.total_cot',
            'c.fechaVencimiento_cot',
            'c.id_cli_pk',
            'c.id_usu_pk',
        ];
        if ($tieneEstado) {
            $columnas[] = 'c.estado_cot';
        }
        if ($tieneFechaDesact) {
            $columnas[] = 'c.fechaDesactivacion_cot';
        }

        $consulta->select($columnas);
        $consulta->selectRaw($cliente . ' as cliente_cot');
        $consulta->selectRaw($vendedor . ' as vendedor_cot');

        if ($busqueda !== '') {
            $like = '%' . $busqueda . '%';
            $consulta->whereRaw(
                "($cliente LIKE ? OR $vendedor LIKE ? OR c.id_cot_pk LIKE ? OR c.fecha_cot LIKE ? OR c.fechaVencimiento_cot LIKE ?)",
                [$like, $like, $like, $like, $like]
            );
        }

        return [$consulta, $busqueda];
    }

    private function enriquecerCotizaciones($filas, bool $tieneEstado, bool $tieneFechaDesact)
    {
        $hoy = new \DateTime('today');

        return $filas->map(function ($fila) use ($hoy, $tieneEstado, $tieneFechaDesact) {
            $estado = $tieneEstado ? (int) ($fila->estado_cot ?? 1) : 1;
            $vencidaPorFecha = false;
            $fechaVence = null;

            if (!empty($fila->fechaVencimiento_cot)) {
                $fechaVence = \DateTime::createFromFormat('Y-m-d', substr((string) $fila->fechaVencimiento_cot, 0, 10))
                    ?: new \DateTime($fila->fechaVencimiento_cot);
                $vencidaPorFecha = $fechaVence < $hoy;
            }

            $esCaducada = ($estado === 0) || $vencidaPorFecha;

            $fechaReferencia = null;
            if ($estado === 0 && $tieneFechaDesact && !empty($fila->fechaDesactivacion_cot)) {
                $fechaReferencia = \DateTime::createFromFormat('Y-m-d', substr((string) $fila->fechaDesactivacion_cot, 0, 10))
                    ?: new \DateTime($fila->fechaDesactivacion_cot);
            } elseif ($fechaVence) {
                $fechaReferencia = $fechaVence;
            }

            $diasTranscurridos = 0;
            if ($fechaReferencia) {
                $diasTranscurridos = max(0, (int) $fechaReferencia->diff($hoy)->format('%r%a'));
            }

            $diasRestantes = max(0, $this->diasRetencion - $diasTranscurridos);
            $puedeEliminar = $esCaducada && ($diasTranscurridos >= $this->diasRetencion);

            $fila->estado_normalizado  = $estado;
            $fila->vencida_por_fecha   = $vencidaPorFecha;
            $fila->es_caducada         = $esCaducada;
            $fila->dias_transcurridos  = $diasTranscurridos;
            $fila->dias_restantes_90   = $diasRestantes;
            $fila->puede_eliminar_90   = $puedeEliminar;

            return $fila;
        });
    }

    // Listado principal: cotizaciones activas y vigentes
    public function MiInterfaz(Request $request)
    {
        if (!session()->has('usuario_id')) {
            return redirect('/login');
        }

        try {
            $hayClientes      = Schema::connection('mysql')->hasTable('clientes');
            $colsCot          = Schema::connection('mysql')->getColumnListing('cotizaciones');
            $tieneEstado      = in_array('estado_cot', $colsCot);
            $tieneFechaDesact = in_array('fechaDesactivacion_cot', $colsCot);

            [$consultaActivas, $busqueda] = $this->construirConsultaBase($request, $hayClientes, $tieneEstado, $tieneFechaDesact);
            if ($tieneEstado) {
                $consultaActivas->where('c.estado_cot', 1);
            }
            $consultaActivas->whereDate('c.fechaVencimiento_cot', '>=', date('Y-m-d'));
            $todasActivas = $this->enriquecerCotizaciones(
                $consultaActivas->orderBy('c.id_cot_pk', 'desc')->get(),
                $tieneEstado,
                $tieneFechaDesact
            );

            // Conteo total de caducadas (vencidas por fecha o desactivadas) para el badge de navegación
            $consultaCad = DB::connection('mysql')->table('cotizaciones as c');
            $consultaCad->where(function ($q) use ($tieneEstado) {
                $q->whereDate('c.fechaVencimiento_cot', '<', date('Y-m-d'));
                if ($tieneEstado) {
                    $q->orWhere('c.estado_cot', 0);
                }
            });
            $totalCaducadas = (int) $consultaCad->count();
        } catch (\Throwable $e) {
            return response("Error al consultar la base de datos: " . $e->getMessage(), 500);
        }

        $titulo        = "Grupo Morami";
        $resCotizacion = $todasActivas;

        return view("cotizacion", compact('titulo', 'resCotizacion', 'busqueda', 'totalCaducadas'));
    }

    // Vista de cotizaciones caducadas (vencidas o desactivadas, en espera de reactivar o cumplir 90 días)
    public function caducadas(Request $request)
    {
        if (!session()->has('usuario_id')) {
            return redirect('/login');
        }

        try {
            $hayClientes      = Schema::connection('mysql')->hasTable('clientes');
            $colsCot          = Schema::connection('mysql')->getColumnListing('cotizaciones');
            $tieneEstado      = in_array('estado_cot', $colsCot);
            $tieneFechaDesact = in_array('fechaDesactivacion_cot', $colsCot);

            [$consulta, $busqueda] = $this->construirConsultaBase($request, $hayClientes, $tieneEstado, $tieneFechaDesact);

            $consulta->where(function ($q) use ($tieneEstado) {
                $q->whereDate('c.fechaVencimiento_cot', '<', date('Y-m-d'));
                if ($tieneEstado) {
                    $q->orWhere('c.estado_cot', 0);
                }
            });

            $filas = $this->enriquecerCotizaciones(
                $consulta->orderBy('c.id_cot_pk', 'desc')->get(),
                $tieneEstado,
                $tieneFechaDesact
            );
        } catch (\Throwable $e) {
            return response("Error al consultar la base de datos: " . $e->getMessage(), 500);
        }

        $titulo        = "Grupo Morami | Cotizaciones caducadas";
        $resCaducadas  = $filas;
        $diasRetencion = $this->diasRetencion;

        return view("cotizaciones_caducadas", compact('titulo', 'resCaducadas', 'busqueda', 'diasRetencion'));
    }

    // ===================== NUEVO: inicio del método PDF =====================
    // Muestra la cotización con su desglose lista para imprimir o guardar como PDF
    // (no requiere instalar ninguna librería)
    public function pdf($id)
    {
        if (!session()->has('usuario_id')) {
            return redirect('/login');
        }

        try {
            $hayClientes      = Schema::connection('mysql')->hasTable('clientes');
            $colsCot          = Schema::connection('mysql')->getColumnListing('cotizaciones');
            $tieneEstado      = in_array('estado_cot', $colsCot);
            $tieneFechaDesact = in_array('fechaDesactivacion_cot', $colsCot);

            // Reutiliza la consulta base (ya trae cliente_cot y vendedor_cot)
            [$consulta] = $this->construirConsultaBase(new Request(), $hayClientes, $tieneEstado, $tieneFechaDesact);
            $cotizacion = $consulta->where('c.id_cot_pk', $id)->first();

            if (!$cotizacion) {
                return redirect('/cotizacion')->with('error', 'La cotización #' . $id . ' no existe.');
            }

            // Desglose (partidas) desde el modelo
            $detalle = \App\Models\cotizacionModel::detalle($id);
            $diagnostico = $detalle->isEmpty() ? \App\Models\cotizacionModel::diagnostico() : [];
        } catch (\Throwable $e) {
            return response("Error al generar la cotización: " . $e->getMessage(), 500);
        }

        return view('cotizacion_pdf', compact('cotizacion', 'detalle', 'diagnostico'));
    }
    

} 