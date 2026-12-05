<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class cotizacionModel extends Model
{
    protected $connection = 'mysql';
    protected $table = 'cotizaciones';
    public $timestamps = false;

    // Lista de todas las tablas de la base de datos
    private static function tablas(): array
    {
        $filas = DB::connection('mysql')->select('SHOW TABLES');
        return array_map(function ($f) {
            return array_values((array) $f)[0];
        }, $filas);
    }

    // Primer valor no vacío de $fila cuya columna coincida con el patrón
    private static function valor(array $fila, string $patron)
    {
        foreach ($fila as $campo => $valor) {
            if ($valor !== null && $valor !== '' && preg_match($patron, (string) $campo)) {
                return $valor;
            }
        }
        return null;
    }

    // Solo texto: si el valor es un ID numérico (llave a otra tabla) se descarta
    private static function texto($valor)
    {
        if ($valor === null || $valor === '' || is_numeric($valor)) {
            return null;
        }
        return $valor;
    }

    // Detecta automáticamente la tabla de partidas de la cotización
    private static function tablaDetalle(): ?array
    {
        $esquema = Schema::connection('mysql');
        $mejor   = null;
        $puntos  = 0;

        foreach (self::tablas() as $t) {
            if (strtolower($t) === 'cotizaciones') {
                continue;
            }
            $cols   = $esquema->getColumnListing($t);
            $colCot = null;
            foreach ($cols as $c) {
                if (preg_match('/^(id_cot(_pk|_fk)?|id_cotizacion|cotizacion_id)$/i', $c)) {
                    $colCot = $c;
                    break;
                }
            }
            if (!$colCot) {
                continue;
            }

            $p = 0;
            if (preg_match('/(detalle|partida|producto|item|renglon|concepto|linea)/i', $t)) {
                $p += 3;
            }
            foreach ($cols as $c) {
                if (preg_match('/cantidad|cajas/i', $c)) { $p += 2; break; }
            }
            foreach ($cols as $c) {
                if (preg_match('/precio|subtotal|importe/i', $c)) { $p += 2; break; }
            }
            foreach ($cols as $c) {
                if (preg_match('/^id_pro/i', $c)) { $p += 1; break; }
            }

            if ($p > $puntos) {
                $puntos = $p;
                $mejor  = ['tabla' => $t, 'colCot' => $colCot, 'cols' => $cols];
            }
        }

        return $puntos >= 3 ? $mejor : null;
    }

    // Detecta la tabla de productos a partir de la columna id_pro_* de la partida
    private static function tablaProducto(string $colProd): ?array
    {
        $esquema   = Schema::connection('mysql');
        $variantes = array_unique([$colProd, preg_replace('/_fk$/i', '_pk', $colProd)]);

        foreach (self::tablas() as $t) {
            if (!preg_match('/producto/i', $t)) {
                continue;
            }
            $cols = $esquema->getColumnListing($t);
            foreach ($variantes as $v) {
                if (in_array($v, $cols)) {
                    return ['tabla' => $t, 'pk' => $v];
                }
            }
        }
        return null;
    }

    // Desglose (partidas) de una cotización, con nombres de columna normalizados
    public static function detalle($idCotizacion)
    {
        try {
            $info = self::tablaDetalle();
            if (!$info) {
                return collect();
            }

            $db    = DB::connection('mysql');
            $filas = $db->table($info['tabla'])->where($info['colCot'], $idCotizacion)->get();
            if ($filas->isEmpty()) {
                return collect();
            }

            // Columna que apunta al producto
            $colProd = null;
            foreach ($info['cols'] as $c) {
                if (preg_match('/^id_pro/i', $c)) {
                    $colProd = $c;
                    break;
                }
            }

            // Trae los productos relacionados
            $productos = collect();
            if ($colProd) {
                $tp = self::tablaProducto($colProd);
                if ($tp) {
                    $ids       = $filas->pluck($colProd)->filter()->unique()->values()->all();
                    $productos = $db->table($tp['tabla'])->whereIn($tp['pk'], $ids)->get()->keyBy($tp['pk']);
                }
            }

            return $filas->map(function ($fila) use ($colProd, $productos) {
                $d = (array) $fila;
                $p = [];
                if ($colProd && isset($d[$colProd]) && $productos->has($d[$colProd])) {
                    $p = (array) $productos->get($d[$colProd]);
                }

                $cantidad = self::valor($d, '/cantidad|cajas|^cant/i');
                $metros   = self::valor($d, '/metros|m2|mts/i');
                $precio   = self::valor($d, '/precio/i') ?? self::valor($p, '/precio/i');
                $subtotal = self::valor($d, '/subtotal|importe|total/i');

                if ($subtotal === null) {
                    $base     = $metros !== null ? (float) $metros : (float) $cantidad;
                    $subtotal = $base * (float) $precio;
                }

                return (object) [
                    'producto' => self::valor($p, '/nombre|descripcion/i')
                                  ?? self::valor($d, '/nombre|descripcion|producto|concepto/i')
                                  ?? '—',
                    'color'    => self::texto(self::valor($p, '/color/i') ?? self::valor($d, '/color/i')),
                    'tipo'     => self::texto(self::valor($p, '/tipo/i') ?? self::valor($d, '/tipo/i')),
                    'unidad'   => self::texto(self::valor($p, '/unidad/i') ?? self::valor($d, '/unidad/i')),
                    'cantidad' => $cantidad !== null ? (float) $cantidad : null,
                    'metros'   => $metros !== null ? (float) $metros : null,
                    'precio'   => (float) $precio,
                    'subtotal' => (float) $subtotal,
                ];
            });
        } catch (\Throwable $e) {
            return collect();
        }
    }

    // Si no se encontraron partidas: lista las tablas candidatas y sus columnas
    public static function diagnostico(): array
    {
        $salida = [];
        try {
            foreach (self::tablas() as $t) {
                if (preg_match('/(cotiz|detalle|partida|producto|item)/i', $t)) {
                    $salida[$t] = Schema::connection('mysql')->getColumnListing($t);
                }
            }
        } catch (\Throwable $e) {
        }
        return $salida;
    }
}