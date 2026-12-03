<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class productosregistradosModel extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_pro_pk';
    public $timestamps = false;

    protected $fillable = [
        'id_clasificacion_fk',
        'nombre_pro',
        'color_pro',
        'tipo_pro',
        'formato_pro',
        'rendimiento_caja_pro',
        'stock_actual',
        'stock_minimo',
        'stock_maximo',
        'unidadMedida',
        'fechaCaducidad',
        'precio_m2_pro',
        'estado_pro',
        'es_sobre_pedido',
    ];

    protected $casts = [
        'rendimiento_caja_pro' => 'decimal:4',
        'precio_m2_pro'        => 'decimal:2',
        'estado_pro'           => 'integer',
        'es_sobre_pedido'      => 'boolean',
        'fechaCaducidad'       => 'date',
    ];

    /**
     * Consulta directa a la tabla clasificaciones sin requerir un modelo extra.
     */
    public static function obtenerClasificacionesActivas()
    {
        return static::obtenerClasificacionesFormulario();
    }

    public static function obtenerClasificacionesFormulario()
    {
        $nombresPermitidos = [
            'Pisos y recubrimientos',
            'Fachadas',
            'Piezas decorativas',
            'Piezas especiales',
            'Muebles y accesorios para baño',
            'Materiales de instalación',
        ];

        return DB::table('clasificaciones')
            ->whereIn('nombre_clasificacion', $nombresPermitidos)
            ->where('estado_clas', 1)
            ->get()
            ->sortBy(fn($item) => array_search($item->nombre_clasificacion, $nombresPermitidos))
            ->values();
    }
    /**
     * Scope que une productos con clasificaciones para mostrar su nombre.
     */
    public function scopeConClasificacion($query)
    {
        return $query
            ->leftJoin(
                'clasificaciones',
                'productos.id_clasificacion_fk',
                '=',
                'clasificaciones.id_clasificacion_pk'
            )
            ->select(
                'productos.*',
                'clasificaciones.nombre_clasificacion',
                'clasificaciones.estado_clas'
            );
    }
}
