<?php

namespace App\Http\Controllers;

use App\Models\productosregistradosModel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class productosregistradosController extends Controller
{
    public function miInterfaz7(Request $request)
    {
        return $this->consultarListado($request, false);
    }

    public function verdescontinuados(Request $request)
    {
        return $this->consultarListado($request, true);
    }

    public function buscarproducto(Request $request)
    {
        $estado = $request->get('estado');
        $esDescontinuados = $estado === 'descontinuados';

        return $this->consultarListado($request, $esDescontinuados);
    }

    private function consultarListado(Request $request, bool $esDescontinuados)
    {
        $clasificaciones = productosregistradosModel::obtenerClasificacionesActivas();
        $idClasificacion = $request->get('clasificacion');
        $estadoFiltro    = $request->get('estado', $esDescontinuados ? 'descontinuados' : 'activos');
        $buscar          = trim((string) ($request->get('buscar') ?? $request->get('q') ?? ''));
        $descontinuados  = $esDescontinuados;

        $query = productosregistradosModel::conClasificacion();

        if (!empty($idClasificacion)) {
            $query->where('productos.id_clasificacion_fk', $idClasificacion);
        }

        if ($estadoFiltro === 'activos') {
            $query->where('productos.estado_pro', 1);
        } elseif ($estadoFiltro === 'descontinuados') {
            $query->where('productos.estado_pro', 0);
        }

        if ($buscar !== '') {
            $query->where(function ($sub) use ($buscar) {
                $sub->where('productos.nombre_pro', 'like', "%{$buscar}%")
                    ->orWhere('productos.tipo_pro', 'like', "%{$buscar}%")
                    ->orWhere('productos.color_pro', 'like', "%{$buscar}%")
                    ->orWhere('productos.formato_pro', 'like', "%{$buscar}%")
                    ->orWhere('clasificaciones.nombre_clasificacion', 'like', "%{$buscar}%");
            });
        }

        $resProducto = $query->orderByDesc('productos.id_pro_pk')->get();

        $conteosPorClasificacion = productosregistradosModel::select(
            'id_clasificacion_fk',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('id_clasificacion_fk')
            ->pluck('total', 'id_clasificacion_fk');

        return view('productosregistrados', compact(
            'resProducto',
            'clasificaciones',
            'idClasificacion',
            'estadoFiltro',
            'buscar',
            'descontinuados',
            'conteosPorClasificacion'
        ));
    }

    public function guardarproducto(Request $request)
    {
        $data = $this->validarYPrepararDatos($request);

        // Buscar producto existente con mismo nombre, tipo, clasificación y formato
        $existente = productosregistradosModel::where('id_clasificacion_fk', $data['id_clasificacion_fk'])
            ->whereRaw('LOWER(TRIM(nombre_pro)) = ?', [mb_strtolower(trim($data['nombre_pro']))])
            ->whereRaw('LOWER(TRIM(tipo_pro)) = ?', [mb_strtolower(trim($data['tipo_pro']))])
            ->whereRaw('LOWER(TRIM(formato_pro)) = ?', [mb_strtolower(trim($data['formato_pro']))])
            ->first();

        if ($existente) {
            return back()
                ->withInput()
                ->with('producto_duplicado', [
                    'id_pro_pk'   => $existente->id_pro_pk,
                    'nombre_pro'  => $existente->nombre_pro,
                    'stock_sumar' => (int) $data['stock_actual'],
                ]);
        }

        $data['estado_pro'] = 1;
        $data['es_sobre_pedido'] = $request->boolean('es_sobre_pedido');

        productosregistradosModel::create($data);

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Producto registrado correctamente.');
    }

    public function buscarPorNombre(Request $request)
    {
        $nombre = trim((string) $request->query('nombre', ''));

        if ($nombre === '') {
            return response()->json(['existe' => false]);
        }

        $producto = productosregistradosModel::whereRaw('LOWER(TRIM(nombre_pro)) = ?', [mb_strtolower($nombre)])
            ->first();

        if (!$producto) {
            return response()->json(['existe' => false]);
        }

        return response()->json([
            'existe'       => true,
            'id_pro_pk'    => $producto->id_pro_pk,
            'nombre_pro'   => $producto->nombre_pro,
            'stock_actual' => $producto->stock_actual,
        ]);
    }

    public function sumarStockExistente(Request $request, $id)
    {
        $cantidad = (int) $request->input('cantidad', 0);

        $idUsuario = session('usuario_id')
            ?? DB::table('usuarios')->value('id_usu_pk');

        DB::transaction(function () use ($id, $cantidad, $idUsuario) {
            $producto = productosregistradosModel::findOrFail($id);

            $producto->increment('stock_actual', $cantidad);

            DB::table('movimientos_inventario')->insert([
                'id_pro_pk'   => $producto->id_pro_pk,
                'id_usu_pk'        => $idUsuario,
                'tipo_mov'  => 'Entrada',
                'cantidadProductos_mov'         => $cantidad,
                'motivo_mov'           => 'Reposición de stock desde registro de producto',
                'fecha_mov' => now(),
            ]);
        });

        return redirect()
            ->route('productos.index')
            ->with('ok', "Se sumaron {$cantidad} unidades al stock y se registró la entrada en inventario.");
    }


    public function vistaeditarproducto($id)
    {
        $producto = productosregistradosModel::findOrFail($id);
        $clasificaciones = productosregistradosModel::obtenerClasificacionesFormulario();
        $tipos = $this->obtenerTiposDisponibles();

        return view('registro_productos', compact('producto', 'clasificaciones', 'tipos'));
    }

    public function actualizarproducto(Request $request, $id)
    {
        $producto = productosregistradosModel::findOrFail($id);
        $data = $this->validarYPrepararDatos($request);

        if ($request->has('es_sobre_pedido')) {
            $data['es_sobre_pedido'] = $request->boolean('es_sobre_pedido');
        } else {
            unset($data['es_sobre_pedido']);
        }

        $producto->update($data);

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Producto actualizado correctamente.');
    }

    public function eliminarproducto($id)
    {
        $producto = productosregistradosModel::findOrFail($id);
        $producto->update(['estado_pro' => 0]);

        return redirect()
            ->route('productos.index')
            ->with('ok', 'Producto marcado como descontinuado.');
    }

    public function reactivarproducto($id)
    {
        $producto = productosregistradosModel::findOrFail($id);
        $producto->update(['estado_pro' => 1]);

        return redirect()
            ->route('productos.index', $producto->id_pro_pk)
            ->with('ok', 'Producto reactivado correctamente.');
    }
    private function validarYPrepararDatos(Request $request): array
    {
        $input = $request->all();

        $mapeo = [
            'nombre_pro'           => 'nombre',
            'color_pro'            => 'colores',
            'formato_pro'          => 'formato',
            'rendimiento_caja_pro' => 'rendimiento',
            'stock_actual'         => 'cantidad',
            'unidadMedida'         => 'medida',
            'fechaCaducidad'       => 'caducidad',
        ];

        foreach ($mapeo as $destino => $alias) {
            if (!isset($input[$destino]) && isset($input[$alias])) {
                $input[$destino] = $input[$alias];
            }
        }

        if (!empty($input['fechaCaducidad']) && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $input['fechaCaducidad'])) {
            $input['fechaCaducidad'] = Carbon::createFromFormat('d/m/Y', $input['fechaCaducidad'])->format('Y-m-d');
        }

        $request->merge($input);

        $validated = $request->validate([
            'id_clasificacion_fk'   => ['required', 'integer', 'exists:clasificaciones,id_clasificacion_pk'],
            'nombre_pro'           => ['required', 'string', 'max:50'],
            'color_pro'            => ['nullable', 'string', 'max:30'],
            'tipo_pro'             => ['required', 'string', 'max:80'],
            'formato_pro'          => ['required', 'string', 'max:50'],
            'rendimiento_caja_pro' => ['nullable', 'numeric', 'min:0'],
            'stock_actual'         => ['required', 'integer', 'min:0'],
            'stock_minimo'         => ['nullable', 'integer', 'min:0'],
            'stock_maximo'         => ['nullable', 'integer', 'min:0', 'gte:stock_minimo'],
            'unidadMedida'         => ['required', 'string', 'max:15'],
            'fechaCaducidad'       => ['nullable', 'date'],
            'precio_m2_pro'        => ['required', 'numeric', 'min:0'],
            'es_sobre_pedido'      => ['nullable', 'boolean'],
        ]);

        $validated['color_pro'] = $this->normalizarColor($validated['color_pro'] ?? null);

        return $validated;
    }

    private function normalizarColor(?string $color): ?string
    {
        if ($color === null) {
            return null;
        }
        $limpio = trim($color);
        if ($limpio === '' || strcasecmp($limpio, 'No aplica') === 0) {
            return null;
        }
        return $limpio;
    }

    private function obtenerTiposDisponibles()
    {
        $existentes = productosregistradosModel::whereNotNull('tipo_pro')
            ->distinct()
            ->pluck('tipo_pro')
            ->toArray();

        $base = [
            'Porcelanato',
            'Cerámica',
            'Duela',
            'Loseta',
            'Fachaleta',
            'Piedrin',
            'Mosaico',
            'Cenefa',
            'Decorado',
            'Escalón',
            'Boquilla',
            'Pegazulejo',
        ];

        return collect(array_merge($base, $existentes))
            ->filter()
            ->map(fn($t) => trim($t))
            ->unique()
            ->sort()
            ->values();
    }
}
