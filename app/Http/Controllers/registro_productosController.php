<?php

namespace App\Http\Controllers;

use App\Models\productosregistradosModel;
use Illuminate\Http\Request;

class registro_productosController
{
    public function MiInterfaz10(Request $request)
    {
        $clasificaciones = productosregistradosModel::obtenerClasificacionesFormulario();
        $tipos = $this->obtenerTiposDisponibles();
        $producto = null;

        return view('registro_productos', compact('clasificaciones', 'tipos', 'producto'));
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
            ->map(fn ($t) => trim($t))
            ->unique()
            ->sort()
            ->values();
    }
}