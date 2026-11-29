<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class registro_usuController extends Controller
{
    // Verifica que haya sesión iniciada; si no, manda al login
    private function sinSesion()
    {
        return !session()->has('usuario_id');
    }

    // Muestra el formulario para registrar un usuario nuevo
    public function MiInterfaz11()
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        $usuario = null; // null = el formulario está en modo "registrar"
        $titulo  = "Grupo Morami";

        return view("registro_usu", compact('usuario', 'titulo'));
    }

    // Guarda el usuario nuevo en la tabla usuarios
    public function Guardar(Request $request)
    {
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        // Los máximos coinciden con el tamaño de las columnas de la tabla usuarios:
        // nombre y apellidos varchar(30), usuario varchar(20)
        $request->validate([
            'nombre'           => 'required|string|max:30',
            'apellido_paterno' => 'required|string|max:30',
            'apellido_materno' => 'nullable|string|max:30',
            'usuario'          => 'required|string|max:20',
            // Exactamente 6 caracteres, una sola mayúscula, al menos un símbolo (# @ ! % &) y sin el símbolo $
            'password'         => ['required', 'string', 'size:6', 'regex:/^(?=[^A-Z]*[A-Z][^A-Z]*$)(?=.*[#@!%&])[A-Za-z0-9#@!%&]{6}$/'],
        ], [
            'nombre.required'           => 'El nombre es obligatorio.',
            'nombre.max'                => 'El nombre admite máximo 30 caracteres.',
            'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
            'apellido_paterno.max'      => 'El apellido paterno admite máximo 30 caracteres.',
            'apellido_materno.max'      => 'El apellido materno admite máximo 30 caracteres.',
            'usuario.required'          => 'El nombre de usuario es obligatorio.',
            'usuario.max'               => 'El nombre de usuario admite máximo 20 caracteres.',
            'password.required'         => 'La contraseña es obligatoria.',
            'password.size'             => 'La contraseña debe tener exactamente 6 caracteres.',
            'password.regex'            => 'La contraseña debe tener exactamente 6 caracteres, una sola mayúscula y al menos un símbolo (# @ ! % &). Solo letras, números y esos símbolos: sin $ ni espacios. Ejemplo: Mora#1',
        ]);

        try {
            // El nombre de usuario no se puede repetir
            $existe = DB::connection('mysql')->table('usuarios')
                ->where('usuario', $request->usuario)->exists();

            if ($existe) {
                return back()->withInput()->with('error', 'El nombre de usuario ya existe, elige otro');
            }

            DB::connection('mysql')->table('usuarios')->insert([
                'nombre'          => $request->nombre,
                'apellidoPaterno' => $request->apellido_paterno,
                // apellidoMaterno no acepta NULL en la base, por eso va vacío ('') si no se escribe
                'apellidoMaterno' => $request->apellido_materno ?? '',
                'usuario'         => $request->usuario,
                'contrasenia'     => $request->password, // se guarda tal como se escribe (sin cifrar)
                'id_rol'          => 2,        // Los usuarios nuevos siempre son Asesor de ventas
                'estatus'         => 'Activo', // Los usuarios nuevos entran como activos
            ]);
        }
        catch (\Exception $e) {
            return back()->withInput()->with('error', 'No se pudo guardar: ' . $e->getMessage());
        }

        return redirect()->route('usuarios.index')->with('ok', 'El usuario se registró con éxito');
    }
}