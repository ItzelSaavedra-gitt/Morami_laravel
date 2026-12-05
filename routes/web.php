<?php

use App\Http\Controllers\cotizacionController;
use App\Http\Controllers\inventarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\loginController;
use App\Http\Controllers\panelController;
use App\Http\Controllers\pantalla_principalController;
use App\Http\Controllers\pedidoController;
use App\Http\Controllers\productosregistradosController;
use App\Http\Controllers\registro_cotizacionesController;
use App\Http\Controllers\registro_pedidosController;
use App\Http\Controllers\registro_productosController;
use App\Http\Controllers\registro_usuController;
use App\Http\Controllers\usuarioController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/usuarios', [usuarioController::class, 'MiInterfaz1'])->name('usuarios.index');  //referencia al metodo ::  

Route::get('/productosre', [productosregistradosController::class, 'MiInterfaz7'])->name('productos.index'); //referencia al metodo ::  

Route::get('/pedido', [pedidoController::class, 'MiInterfaz6'])->name('pedidos.index');

Route::get('/inventario', [inventarioController::class, 'MiInterfaz2']);  //referencia a metodo ::  

Route::get('/login', [loginController::class, 'MiInterfaz3'])->name('login');

Route::post('/login', [loginController::class, 'Validar'])->name('login.validar');

Route::get('/logout', [loginController::class, 'Salir'])->name('login.salir');

Route::get('/panel', [panelController::class, 'MiInterfaz4']);

Route::get('/registro_pedidos', [registro_pedidosController::class, 'MiInterfaz9']);

Route::get('/registro_usu', [registro_usuController::class, 'MiInterfaz11']);

 Route::get('/{id}/pdf', [cotizacionController::class, 'pdf'])->name('cotizaciones.pdf');

//Rutas para la creacion del CRUD usuarios
Route::prefix('usuarios')->group(function () {
    Route::get('/crear', [registro_usuController::class, 'MiInterfaz11'])->name('usuarios.vista');
    Route::post('/guardar', [registro_usuController::class, 'Guardar'])->name('usuarios.store');
    Route::get('/buscar', [usuarioController::class, 'buscarusuario'])->name('usuarios.search');
    Route::get('/descontinuados', [usuarioController::class, 'verdescontinuados'])->name('usuarios.descontinuados');
    Route::put('/{id}/reactivar', [usuarioController::class, 'reactivarusuario'])->name('usuarios.reactivar');
    Route::get('/{id}/editar', [usuarioController::class, 'vistaeditar'])->name('usuarios.show');
    Route::get('/{id}', [usuarioController::class, 'editarusuario'])->name('usuarios.edit');
    Route::put('/{id}', [usuarioController::class, 'actualizarusuario'])->name('usuarios.update');
    Route::delete('/{id}', [usuarioController::class, 'eliminarusuario'])->name('usuarios.destroy');
});

Route::get('/productos/buscar-por-nombre', [productosregistradosController::class, 'buscarPorNombre'])
    ->name('productos.buscarPorNombre');

Route::post('/productos/{id}/sumar-stock', [productosregistradosController::class, 'sumarStockExistente'])
    ->name('productos.sumarStock');

//Rutas para la creacion del CRUD productos
Route::prefix('productos')->group(function () {
    Route::get('/registro_productos', [registro_productosController::class, 'MiInterfaz10'])->name('productos.vista');
    Route::post('/guardar', [productosregistradosController::class, 'guardarproducto'])->name('productos.store');
    Route::get('/buscar', [productosregistradosController::class, 'buscarproducto'])->name('productos.search');
    Route::get('/descontinuados', [productosregistradosController::class, 'verdescontinuados'])->name('productos.descontinuados');
    Route::get('/{id}/editar', [productosregistradosController::class, 'vistaeditarproducto'])->name('productos.edit');
    Route::put('/{id}/reactivar', [productosregistradosController::class, 'reactivarproducto'])->name('productos.reactivar');
    Route::put('/{id}', [productosregistradosController::class, 'actualizarproducto'])->name('productos.update');
    Route::delete('/{id}', [productosregistradosController::class, 'eliminarproducto'])->name('productos.destroy');
});
//Rutas para la creacion del CRUD pedidos
Route::prefix('pedidos')->group(function () {
    Route::get('/buscar', [pedidoController::class, 'buscarpedido'])->name('pedidos.search');
    Route::get('/crear', [pedidoController::class, 'vistacrearpedido'])->name('pedidos.vista');
    Route::post('/guardar', [pedidoController::class, 'guardarpedido'])->name('pedidos.store');
    Route::get('/desde-cotizacion/{id}', [pedidoController::class, 'cotizacionOrigen'])->name('pedidos.desde_cotizacion');
    Route::get('/{id}/detalle', [pedidoController::class, 'editarpedido'])->name('pedidos.edit');
    Route::get('/{id}/editar', [pedidoController::class, 'vistaeditarpedido'])->name('pedidos.show');
    Route::put('/{id}', [pedidoController::class, 'actualizarpedido'])->name('pedidos.update');
    Route::delete('/{id}', [pedidoController::class, 'eliminarpedido'])->name('pedidos.destroy');
});

// Rutas para la creacion del CRUD cotizaciones
Route::prefix('cotizaciones')->group(function () {
    Route::get('/caducadas', [cotizacionController::class, 'caducadas'])->name('cotizaciones.caducadas');
    Route::get('/crear', [registro_cotizacionesController::class, 'vistacrearcotizacion'])->name('cotizaciones.vista');
    Route::post('/guardar', [registro_cotizacionesController::class, 'guardarcotizacion'])->name('cotizaciones.store');
    Route::get('/{id}/editar', [registro_cotizacionesController::class, 'vistaeditarcotizacion'])->name('cotizaciones.show');
    Route::put('/{id}', [registro_cotizacionesController::class, 'actualizarcotizacion'])->name('cotizaciones.update');
    Route::patch('/{id}/desactivar', [registro_cotizacionesController::class, 'desactivarcotizacion'])->name('cotizaciones.desactivar');
    Route::patch('/{id}/reactivar', [registro_cotizacionesController::class, 'reactivarcotizacion'])->name('cotizaciones.reactivar');
    Route::delete('/{id}', [registro_cotizacionesController::class, 'eliminarcotizacion'])->name('cotizaciones.destroy');
});

Route::get('/cotizacion', [cotizacionController::class, 'MiInterfaz']); // referencia a metodo ::
Route::get('/registro_cotizaciones', [registro_cotizacionesController::class, 'MiInterfaz8']);

Route::post('/login', [
    loginController::class,
    'autenticar'
])->name('login.autenticar');

// Cerrar sesión
Route::post('/cerrar-sesion', [
    loginController::class,
    'cerrarSesion'
])->name('logout');
