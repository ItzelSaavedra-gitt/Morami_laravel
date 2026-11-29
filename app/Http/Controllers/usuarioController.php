<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use RecursiveArrayIterator;

class usuarioController extends Controller
{
    private $columnas = ['id_usu_pk', 'nombre', 'apellidoPaterno', 'apellidoMaterno', 'usuario', 'contrasenia', 'id_rol'];

    // Mensajes de validación en español (los máximos coinciden con las columnas de la tabla usuarios)
    private $mensajes = [
        'nombre.required'           => 'El nombre es obligatorio.',
        'nombre.max'                => 'El nombre admite máximo 30 caracteres.',
        'apellido_paterno.required' => 'El apellido paterno es obligatorio.',
        'apellido_paterno.max'      => 'El apellido paterno admite máximo 30 caracteres.',
        'apellido_materno.max'      => 'El apellido materno admite máximo 30 caracteres.',
        'usuario.required'          => 'El nombre de usuario es obligatorio.',
        'usuario.max'               => 'El nombre de usuario admite máximo 20 caracteres.',
        'id_rol.required'           => 'Selecciona un rol.',
        'password.required'         => 'La contraseña es obligatoria.',
        'password.min'              => 'La contraseña debe tener al menos 8 caracteres.',
        'password.regex'            => 'La contraseña debe tener mínimo 8 caracteres, al menos una mayúscula y un carácter especial (por ejemplo # @ ! % &). No puede llevar el símbolo $ ni espacios. Ejemplo: Morami#2026',
    ];

    // Verifica que haya sesión iniciada; si no, manda al login
    private function sinSesion(){
        return !session()->has('usuario_id');
    }

    
    public function MiInterfaz1(){
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        try {
            $res2Usuario = DB::connection('mysql')
            ->table('usuarios')
            ->select($this->columnas)
            ->where('estatus', 'Activo')
            ->get();

            $titulo="Grupo Morami";
            return view("usuario",compact('titulo'),compact('res2Usuario'));
        }
        catch(\Exception $e){
            return response("Error al consultar la base de datos: ".$e->getMessage(), 500);
        }
    }

    
    public function buscarusuario(Request $request){
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        $q = trim((string) $request->input('q'));

        try {
            $consulta = DB::connection('mysql')->table('usuarios')->select($this->columnas)->where('estatus', 'Activo');

            if ($q !== '') {
                $consulta->where(function ($w) use ($q) {
                    $w->where('nombre', 'like', "%{$q}%")
                      ->orWhere('apellidoPaterno', 'like', "%{$q}%")
                      ->orWhere('apellidoMaterno', 'like', "%{$q}%")
                      ->orWhere('usuario', 'like', "%{$q}%");
                });
            }

            $res2Usuario = $consulta->get();
            $titulo="Grupo Morami";
            $busqueda = $q;
            return view("usuario", compact('titulo', 'res2Usuario', 'busqueda'));
        }
        catch(\Exception $e){
            return response("Error al consultar la base de datos: ".$e->getMessage(), 500);
        }
    }

    public function vistacrear(){
        if ($this->sinSesion()) {
            return redirect('/login');
        }
        $usuario = null;
        return view("registro_usu", compact('usuario'));
    }

    
    public function guardarusuario(Request $request){
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        $request->validate([
            'nombre'           => 'required|string|max:30',
            'apellido_paterno' => 'required|string|max:30',
            'apellido_materno' => 'nullable|string|max:30',
            'usuario'          => 'required|string|max:20',
            'id_rol'           => 'required|in:1,2',
            'password'         => ['required', 'string', 'min:8', 'max:100', 'regex:/^(?=.*[A-Z])(?=.*[^A-Za-z0-9])[!-#%-~]{8,}$/'],
        ], $this->mensajes);

        try {
            $existe = DB::connection('mysql')->table('usuarios')
                ->where('usuario', $request->usuario)->exists();

            if ($existe) {
                return back()->withInput()->with('error', 'El nombre de usuario ya existe, elige otro');
            }

            DB::connection('mysql')->table('usuarios')->insert([
                'nombre'          => $request->nombre,
                'apellidoPaterno' => $request->apellido_paterno,
                'apellidoMaterno' => $request->apellido_materno ?? '',
                'usuario'         => $request->usuario,
                'id_rol'          => 2, // Los usuarios nuevos siempre son Asesor de ventas
                'contrasenia'     => $request->password, // se guarda tal como se escribe (sin cifrar)
                'estatus'         => 'Activo', // Los usuarios nuevos entran como activos
            ]);
        }
        catch (\Exception $e) {
            return back()->withInput()->with('error', 'No se pudo guardar: ' . $e->getMessage());
        }

        return redirect()->route('usuarios.index')->with('ok', 'El usuario se registró con éxito');
    }

    
    public function vistaeditar($id){
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        try {
            $usuario = DB::connection('mysql')->table('usuarios')
                ->select($this->columnas)->where('id_usu_pk', $id)->first();
        }
        catch (\Exception $e) {
            return response("Error al consultar la base de datos: ".$e->getMessage(), 500);
        }

        if (!$usuario) {
            return redirect()->route('usuarios.index')->with('error', 'El usuario no existe');
        }

        return view("registro_usu", compact('usuario'));
    }

    
    public function editarusuario($id){
        if ($this->sinSesion()) {
            return response()->json(['error' => 'No autorizado'], 401);
        }

        $usuario = DB::connection('mysql')->table('usuarios')
            ->select('id_usu_pk', 'nombre', 'apellidoPaterno', 'apellidoMaterno', 'usuario')
            ->where('id_usu_pk', $id)->first();

        if (!$usuario) {
            return response()->json(['error' => 'El usuario no existe'], 404);
        }
        return response()->json($usuario);
    }

   
    public function actualizarusuario(Request $request, $id){
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        $request->validate([
            'nombre'           => 'required|string|max:30',
            'apellido_paterno' => 'required|string|max:30',
            'apellido_materno' => 'nullable|string|max:30',
            'usuario'          => 'required|string|max:20',
            'id_rol'           => 'required|in:1,2',
            'password'         => ['nullable', 'string', 'min:8', 'max:100', 'regex:/^(?=.*[A-Z])(?=.*[^A-Za-z0-9])[!-#%-~]{8,}$/'],
        ], $this->mensajes);

        try {
            $repetido = DB::connection('mysql')->table('usuarios')
                ->where('usuario', $request->usuario)
                ->where('id_usu_pk', '<>', $id)->exists();

            if ($repetido) {
                return back()->withInput()->with('error', 'El nombre de usuario ya existe, elige otro');
            }

            $datos = [
                'nombre'          => $request->nombre,
                'apellidoPaterno' => $request->apellido_paterno,
                'apellidoMaterno' => $request->apellido_materno ?? '',
                'usuario'         => $request->usuario,
                'id_rol'          => $request->id_rol,
            ];

            // Si el campo contraseña se deja vacío, se conserva la actual
            if ($request->filled('password')) {
                $datos['contrasenia'] = $request->password; // se guarda tal como se escribe (sin cifrar)
            }

            DB::connection('mysql')->table('usuarios')->where('id_usu_pk', $id)->update($datos);
        }
        catch (\Exception $e) {
            return back()->withInput()->with('error', 'No se pudo actualizar: ' . $e->getMessage());
        }

        return redirect()->route('usuarios.index')->with('ok', 'El usuario se actualizó con éxito');
    }

    
    public function eliminarusuario($id){
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        if ((string) $id === (string) session('usuario_id')) {
            return redirect()->route('usuarios.index')->with('error', 'No puedes dar de baja al usuario con el que iniciaste sesión');
        }

        try {
            DB::connection('mysql')->table('usuarios')->where('id_usu_pk', $id)->update(['estatus' => 'Inactivo']);
        }
        catch (\Exception $e) {
            return redirect()->route('usuarios.index')->with('error', 'No se pudo dar de baja: ' . $e->getMessage());
        }

        return redirect()->route('usuarios.index')->with('ok', 'El usuario se dio de baja con éxito');
    }

    public function verdescontinuados(){
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        try {
            $res2Usuario = DB::connection('mysql')
                ->table('usuarios')
                ->select($this->columnas)
                ->where('estatus', 'Inactivo')
                ->get();

            $titulo = "Grupo Morami";
            return view("usuarios_inactivos", compact('titulo', 'res2Usuario'));
        }
        catch (\Exception $e) {
            return response("Error al consultar la base de datos: " . $e->getMessage(), 500);
        }
    }

    public function reactivarusuario($id){
        if ($this->sinSesion()) {
            return redirect('/login');
        }

        try {
            DB::connection('mysql')->table('usuarios')->where('id_usu_pk', $id)->update(['estatus' => 'Activo']);
        }
        catch (\Exception $e) {
            return redirect()->route('usuarios.descontinuados')->with('error', 'No se pudo reactivar: ' . $e->getMessage());
        }

        return redirect()->route('usuarios.descontinuados')->with('ok', 'El usuario se reactivó con éxito');
    }
}