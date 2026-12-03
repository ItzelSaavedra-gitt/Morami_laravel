<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grupo Morami | {{ !empty($producto) ? 'Editar producto' : 'Registro de nuevos productos' }}</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <style>
        /* ===== Diseño Grupo Morami ===== */
        :root {
            --gm-blue: #0636a7;
            --gm-blue-dark: #052b86;
            --gm-blue-soft: #e8eefc;
            --gm-ink: #1e293b;
            --gm-muted: #64748b;
            --gm-line: #e2e8f0;
        }

        .content-wrapper {
            background: #f4f6fb;
        }

        .gm-topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 16px;
            margin-bottom: 14px;
        }

        .gm-page-title {
            margin: 0;
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: var(--gm-ink);
        }

        .gm-page-title i {
            margin-right: 10px;
            color: var(--gm-blue);
        }

        .gm-card {
            border: 1px solid var(--gm-line);
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .gm-card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 16px;
            padding: 16px 20px;
            background: #fff;
            border-bottom: 1px solid var(--gm-line);
        }

        .gm-card-header .card-title {
            float: none;
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--gm-ink);
        }

        .gm-card-header .card-title i {
            color: var(--gm-blue);
            margin-right: 8px;
        }

        .gm-seccion-titulo {
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--gm-muted);
            border-bottom: 1px solid var(--gm-line);
            padding-bottom: 8px;
            margin-bottom: 16px;
        }

        .gm-card .form-group label {
            font-weight: 600;
            color: var(--gm-ink);
        }

        .gm-card .form-control {
            border: 1px solid var(--gm-line);
            border-radius: 8px;
            color: var(--gm-ink);
        }

        .gm-card .form-control:focus {
            border-color: var(--gm-blue);
            box-shadow: 0 0 0 3px rgba(6, 54, 167, 0.15);
        }

        .gm-card .input-group-text {
            border: 1px solid var(--gm-line);
            border-radius: 8px;
            background: #f8fafc;
            color: var(--gm-ink);
        }

        .gm-btn {
            border-radius: 8px;
            font-weight: 600;
        }

        .gm-actions .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 16px;
            border-radius: 8px;
            font-weight: 600;
        }

        .gm-btn-primary {
            background: var(--gm-blue);
            border-color: var(--gm-blue);
            color: #fff;
        }

        .gm-btn-primary:hover {
            background: var(--gm-blue-dark);
            border-color: var(--gm-blue-dark);
            color: #fff;
        }

        .gm-card-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 16px;
            padding: 14px 20px;
            background: #f8fafc;
            border-top: 1px solid var(--gm-line);
        }

        .alerta-duplicado {
            border-left: 5px solid #e0a800;
            border-radius: 10px;
        }

        /* ===== Barra y menú lateral ===== */
        .main-header.navbar {
            min-height: 56px;
            height: 56px;
            box-sizing: border-box;
        }

        .main-sidebar .brand-link {
            min-height: 56px;
            height: 56px;
            box-sizing: border-box;
        }

        .gm-aside-shell {
            border-right: 1px solid #e2e8f0;
            box-shadow: 4px 0 20px rgba(15, 23, 42, 0.04);
        }

        .gm-brand-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .gm-brand-logo {
            width: 36px;
            height: 36px;
            margin-top: 0;
            margin-right: 0;
            border-radius: 50%;
            box-shadow: 0 2px 6px rgba(18, 24, 143, 0.15);
            opacity: 1;
        }

        .gm-brand-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0636a7;
            letter-spacing: -0.01em;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ url('/panel') }}" class="nav-link">Inicio</a>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-light-primary gm-aside-shell">
            <a class="brand-link gm-brand-header">
                <img src="{{ asset('dist/img/iconoMorami.png') }}" alt="GM Logo"
                    class="brand-image gm-brand-logo" />
                <span class="brand-text gm-brand-title">Grupo Morami</span>
            </a>

            <div class="sidebar gm-aside-body">
                @include('MenuLateralView')
            </div>
        </aside>

        <div class="content-wrapper">
            <section class="content">
                <div class="container-fluid pt-3 pb-4">

                    @if(session('producto_duplicado'))
                    @php $dup = session('producto_duplicado'); @endphp
                    <div class="alert alert-warning alerta-duplicado shadow-sm" id="alertaDuplicado">
                        <h5 class="font-weight-bold mb-2">
                            <i class="icon fas fa-exclamation-triangle mr-1"></i> Producto ya registrado
                        </h5>
                        <p class="mb-2">
                            Ya existe <strong>{{ $dup['nombre_pro'] }}</strong>
                            ({{ $dup['tipo_pro'] }}{{ !empty($dup['color_pro']) ? ' - ' . $dup['color_pro'] : '' }}, formato {{ $dup['formato_pro'] }})
                            con stock actual de <strong>{{ $dup['stock_actual'] }}</strong>.
                        </p>
                        <p class="mb-3">
                            ¿Quieres agregar <strong>{{ $dup['cantidad_nueva'] }}</strong> unidades más al stock de este producto?
                        </p>
                        <button type="button" class="btn btn-sm gm-btn-primary gm-btn mr-2" id="btnAceptarStock">
                            <i class="fas fa-check mr-1"></i> Aceptar
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary gm-btn" id="btnCancelarStock">
                            <i class="fas fa-times mr-1"></i> Cancelar
                        </button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger">
                        <div class="font-weight-bold mb-1"><i class="fas fa-exclamation-triangle mr-1"></i> Revisa los siguientes campos:</div>
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="gm-topbar">
                        <h1 class="gm-page-title">
                            <i class="fas {{ !empty($producto) ? 'fa-edit' : 'fa-plus-circle' }}"></i>{{ !empty($producto) ? 'Editar producto' : 'Registro de nuevos productos' }}
                        </h1>
                        <div class="gm-actions">
                            <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Volver al listado
                            </a>
                        </div>
                    </div>

                    @php
                    $listaClasificaciones = isset($clasificaciones) ? collect($clasificaciones) : collect();

                    $actualClasificacionId = old('id_clasificacion_fk', $producto->id_clasificacion_fk ?? '');
                    $actualTipo = old('tipo_pro', $producto->tipo_pro ?? '');

                    $actualMedida = old('medida', $producto->unidadMedida ?? '');
                    $opcionesMedida = array_values(array_unique(array_filter(array_merge(['Caja', 'Bulto', 'Pieza'], [$actualMedida]))));

                    $actualColor = old('colores', $producto->color_pro ?? '');
                    $precioActual = old('precio_m2_pro', $producto->precio_m2_pro ?? ($producto->precioUnitario_pro ?? ''));
                    @endphp

                    <div class="card gm-card">

                        <form id="formProducto" method="post" action="{{ !empty($producto) ? route('productos.update', $producto->id_pro_pk) : route('productos.store') }}">
                            @csrf
                            @if(!empty($producto))
                            @method('PUT')
                            @else
                            <input type="hidden" name="confirmar_agregar_stock" id="confirmarAgregarStock" value="0">
                            <input type="hidden" name="id_producto_existente" id="idProductoExistente" value="{{ session('producto_duplicado.id_pro_pk', '') }}">
                            @endif

                            <div class="card-body bg-white p-4">
                                <div class="row">

                                    <div class="col-md-6 pr-md-4">

                                        <div class="form-group">
                                            <label for="nombre_pro">Nombre del producto <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="nombre_pro" name="nombre" maxlength="50"
                                                value="{{ old('nombre', $producto->nombre_pro ?? '') }}"
                                                placeholder="Ej. Piso Cerámico Monterrey">
                                        </div>

                                        @php
                                        $actualClasificacionId = old('id_clasificacion_fk', $producto->id_clasificacion_fk ?? '');
                                        @endphp

                                        <select class="form-control" name="id_clasificacion_fk" id="id_clasificacion_fk" required>
                                            <option value="">Seleccione una clasificación</option>
                                            @foreach($clasificaciones as $clas)
                                            <option value="{{ $clas->id_clasificacion_pk }}"
                                                {{ (string) $actualClasificacionId === (string) $clas->id_clasificacion_pk ? 'selected' : '' }}>
                                                {{ $clas->nombre_clasificacion }}
                                            </option>
                                            @endforeach
                                        </select>

                                        <div class="form-group">
                                            <label for="tipo_pro">Tipo de producto <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="tipo_pro" id="tipo_pro"
                                                list="listaTiposProducto" maxlength="80"
                                                value="{{ $actualTipo }}"
                                                placeholder="Ej. Porcelanato, Cerámica, Fachaleta, Adhesivo">
                                            <datalist id="listaTiposProducto"></datalist>
                                            <small class="form-text text-muted">Se sugiere según la clasificación elegida; puedes seleccionar o escribir uno nuevo.</small>
                                        </div>

                                        <div class="form-group">
                                            <label for="unidadMedida">Unidad de medida <span class="text-danger">*</span></label>
                                            <select class="form-control" name="medida" id="unidadMedida">
                                                <option value="">Seleccione una opción</option>
                                                @foreach($opcionesMedida as $op)
                                                <option value="{{ $op }}" {{ $actualMedida == $op ? 'selected' : '' }}>{{ $op }}</option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Al elegir <strong>Bulto</strong> se habilita la fecha de caducidad.</small>
                                        </div>

                                        <div class="form-group" id="fechaCaducidad" style="display: none;">
                                            <label>Fecha de caducidad</label>
                                            <div class="input-group date" id="fechaCaducidadPicker" data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input" data-target="#fechaCaducidadPicker" name="caducidad"
                                                    value="{{ old('caducidad', !empty($producto->fechaCaducidad) ? date('d/m/Y', strtotime($producto->fechaCaducidad)) : '') }}"
                                                    placeholder="dd/mm/aaaa" />
                                                <div class="input-group-append" data-target="#fechaCaducidadPicker" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="color_pro">Color del material</label>
                                            <input type="text" class="form-control" name="colores" id="color_pro"
                                                list="listaColoresProducto" maxlength="30"
                                                value="{{ $actualColor }}"
                                                placeholder="Sin color / seleccione o escriba">
                                            <datalist id="listaColoresProducto"></datalist>
                                        </div>
                                    </div>

                                    <div class="col-md-6 pl-md-4 mt-4 mt-md-0">
                                        <div class="form-group">
                                            <label for="cantidad_pro">Cantidad (stock actual) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="cantidad_pro" name="cantidad" min="0" max="10000" step="1"
                                                value="{{ old('cantidad', $producto->stock_actual ?? 1) }}">
                                        </div>

                                        <div class="form-group" id="formatoMedida">
                                            <label for="formato_pro">Formato <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="formato_pro" name="formato" list="formatos" maxlength="50"
                                                value="{{ old('formato', $producto->formato_pro ?? '') }}"
                                                placeholder="Ej. 60x60, 33x33, 20kg">
                                            <datalist id="formatos">
                                                <option value="20x20">
                                                <option value="20x60">
                                                <option value="25x40">
                                                <option value="33x33">
                                                <option value="45x45">
                                                <option value="60x60">
                                                <option value="60x120">
                                                <option value="20kg">
                                            </datalist>
                                        </div>

                                        <div class="form-group">
                                            <label for="rendimiento_pro">Rendimiento por caja (m²)</label>
                                            <input type="number" class="form-control" id="rendimiento_pro" name="rendimiento" min="0.01" step="0.01"
                                                value="{{ old('rendimiento', !is_null($producto->rendimiento_caja_pro ?? null) ? number_format((float) $producto->rendimiento_caja_pro, 2, '.', '') : '') }}"
                                                placeholder="Ej. 1.44">
                                            <small class="form-text text-muted">Metros cuadrados que cubre una caja (ej. <code>1.44</code> m²).</small>
                                        </div>

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="stock_minimo">Stock mínimo</label>
                                                    <input type="number" class="form-control" id="stock_minimo" name="stock_minimo" min="0" step="1"
                                                        value="{{ old('stock_minimo', $producto->stock_minimo ?? '') }}"
                                                        placeholder="Ej. 10">
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label for="stock_maximo">Stock máximo</label>
                                                    <input type="number" class="form-control" id="stock_maximo" name="stock_maximo" min="0" step="1"
                                                        value="{{ old('stock_maximo', $producto->stock_maximo ?? '') }}"
                                                        placeholder="Ej. 200">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="precio_m2_pro">Precio por m² <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text font-weight-bold">$</span>
                                                </div>
                                                <input type="text" class="form-control" name="precio_m2_pro" id="precio_m2_pro"
                                                    value="{{ $precioActual }}"
                                                    placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card-footer gm-card-footer">
                                <div class="gm-actions">
                                    <button type="submit" class="btn gm-btn-primary">
                                        <i class="fas {{ !empty($producto) ? 'fa-sync-alt' : 'fa-save' }}"></i>{{ !empty($producto) ? 'Actualizar producto' : 'Registrar producto' }}
                                    </button>
                                    <a href="{{ route('productos.index') }}" class="btn btn-danger">
                                        <i class="fas fa-times"></i> Cancelar
                                    </a>

                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </section>
        </div>

        <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(function() {
            $('#fechaCaducidadPicker').datetimepicker({
                format: 'DD/MM/YYYY'
            });

            const clasSelect = document.getElementById('id_clasificacion_fk');
            const tipoInput = document.getElementById('tipo_pro');
            const tipoDatalist = document.getElementById('listaTiposProducto');
            const colorInput = document.getElementById('color_pro');
            const colorDatalist = document.getElementById('listaColoresProducto');
            const unidadSelect = document.getElementById('unidadMedida');

            const tiposPorClasificacion = {
                'Pisos y recubrimientos': ['Porcelanato', 'Cerámica', 'Duela', 'Loseta'],
                'Fachadas': ['Fachaleta', 'Piedrin', 'Recubrimiento exterior'],
                'Piezas decorativas': ['Mosaico', 'Cenefa', 'Decorado'],
                'Piezas especiales': ['Escalón', 'Moldura', 'Remate'],
                'Muebles y accesorios para baño': ['Lavabo', 'WC', 'Grifería', 'Accesorio de baño'],
                'Materiales de instalación': ['Adhesivo', 'Boquilla', 'Pegazulejo', 'Impermeabilizante']
            };

            const unidadPorTipo = {
                'Porcelanato': 'Caja',
                'Cerámica': 'Caja',
                'Duela': 'Caja',
                'Loseta': 'Caja',
                'Fachaleta': 'Caja',
                'Piedrin': 'Caja',
                'Recubrimiento exterior': 'Caja',
                'Mosaico': 'Pieza',
                'Cenefa': 'Pieza',
                'Decorado': 'Pieza',
                'Escalón': 'Pieza',
                'Moldura': 'Pieza',
                'Remate': 'Pieza',
                'Lavabo': 'Pieza',
                'WC': 'Pieza',
                'Grifería': 'Pieza',
                'Accesorio de baño': 'Pieza',
                'Adhesivo': 'Bulto',
                'Boquilla': 'Bulto',
                'Pegazulejo': 'Bulto',
                'Impermeabilizante': 'Bulto'
            };

            const coloresPorTipo = {
                'Porcelanato': ['Negro', 'Blanco', 'Beige', 'Gris', 'Arena'],
                'Cerámica': ['Blanco', 'Beige', 'Gris', 'Terracota', 'Café'],
                'Duela': ['Café', 'Roble', 'Nogal', 'Gris'],
                'Loseta': ['Blanco', 'Beige', 'Gris', 'Azul', 'Terracota'],
                'Fachaleta': ['Terracota', 'Gris', 'Café', 'Blanco'],
                'Piedrin': ['Negro', 'Gris', 'Blanco', 'Terracota'],
                'Mosaico': ['Azul', 'Blanco', 'Gris', 'Verde', 'Dorado'],
                'Cenefa': ['Blanco', 'Beige', 'Gris', 'Negro'],
                'Decorado': ['Blanco', 'Beige', 'Azul', 'Gris'],
                'Escalón': ['Gris', 'Beige', 'Negro', 'Blanco'],
                'Moldura': ['Blanco', 'Gris', 'Beige'],
                'Remate': ['Blanco', 'Gris', 'Negro'],
                'Lavabo': ['Blanco', 'Negro'],
                'WC': ['Blanco'],
                'Grifería': ['Negro', 'Blanco', 'Gris'],
                'Accesorio de baño': ['Negro', 'Blanco', 'Gris'],
                'Adhesivo': ['Gris', 'Blanco'],
                'Boquilla': ['Blanco', 'Gris', 'Beige', 'Negro'],
                'Pegazulejo': ['Gris', 'Blanco'],
                'Impermeabilizante': ['Blanco', 'Terracota']
            };

            function obtenerNombreClasificacion() {
                const opt = clasSelect.options[clasSelect.selectedIndex];
                return opt ? (opt.getAttribute('data-nombre') || '') : '';
            }

            function poblarTipos(nombreClas, limpiarValor) {
                const tipos = tiposPorClasificacion[nombreClas] || Object.keys(unidadPorTipo);
                tipoDatalist.innerHTML = '';

                tipos.forEach(function(t) {
                    const op = document.createElement('option');
                    op.value = t;
                    tipoDatalist.appendChild(op);
                });

                if (limpiarValor) {
                    tipoInput.value = '';
                }
                poblarColores(tipoInput.value, limpiarValor);
            }

            function poblarColores(tipoActual, aplicarUnidad) {
                const colores = coloresPorTipo[tipoActual] || ['Negro', 'Blanco', 'Beige', 'Café', 'Gris', 'Azul', 'Verde', 'Terracota', 'Dorado'];
                colorDatalist.innerHTML = '';

                colores.forEach(function(c) {
                    const op = document.createElement('option');
                    op.value = c;
                    colorDatalist.appendChild(op);
                });

                if (aplicarUnidad && tipoActual && unidadPorTipo[tipoActual]) {
                    unidadSelect.value = unidadPorTipo[tipoActual];
                    mostrarCampos();
                }
            }

            function mostrarCampos() {
                var valor = unidadSelect.value;
                document.getElementById("fechaCaducidad").style.display = (valor === "Bulto") ? "block" : "none";
            }

            clasSelect.addEventListener('change', function() {
                poblarTipos(obtenerNombreClasificacion(), true);
            });

            tipoInput.addEventListener('change', function() {
                poblarColores(this.value.trim(), true);
            });

            unidadSelect.addEventListener("change", mostrarCampos);

            // Inicialización
            poblarTipos(obtenerNombreClasificacion(), false);
            mostrarCampos();

            $('#btnAceptarStock').on('click', function() {
                $('#confirmarAgregarStock').val('1');
                $('#formProducto').submit();
            });

            $('#btnCancelarStock').on('click', function() {
                $('#confirmarAgregarStock').val('0');
                $('#alertaDuplicado').fadeOut(200);
            });
        });
    </script>

    <form id="form-sumar-stock-rapido" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="cantidad" id="cantidad-sumar-rapido" value="1">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputNombre = document.getElementById('nombre_pro');
            const formSumar = document.getElementById('form-sumar-stock-rapido');
            const inputCantidad = document.getElementById('cantidad-sumar-rapido');

            if (!inputNombre || !formSumar) return;

            let ultimoConsultado = '';

            inputNombre.addEventListener('blur', function() {
                const nombre = inputNombre.value.trim();
                if (!nombre || nombre.toLowerCase() === ultimoConsultado.toLowerCase()) return;

                ultimoConsultado = nombre;

                fetch(`{{ route('productos.buscarPorNombre') }}?nombre=${encodeURIComponent(nombre)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (!data.existe) return;

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'El producto ya existe',
                                text: `"${data.nombre_pro}" ya está registrado (stock actual: ${data.stock_actual}). ¿Quieres sumar más stock?`,
                                icon: 'question',
                                input: 'number',
                                inputLabel: 'Cantidad a sumar como entrada',
                                inputValue: 1,
                                inputAttributes: {
                                    min: 1,
                                    step: 1
                                },
                                showCancelButton: true,
                                confirmButtonText: 'Sí, sumar stock',
                                cancelButtonText: 'Cancelar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    const cant = parseInt(result.value, 10) || 1;
                                    inputCantidad.value = cant;
                                    formSumar.action = `{{ url('/productos') }}/${data.id_pro_pk}/sumar-stock`;
                                    formSumar.submit();
                                }
                            });
                        } else {
                            if (confirm(`"${data.nombre_pro}" ya está registrado. ¿Quieres sumar stock?`)) {
                                const cant = parseInt(prompt('Cantidad a sumar:', '1'), 10) || 1;
                                inputCantidad.value = cant;
                                formSumar.action = `{{ url('/productos') }}/${data.id_pro_pk}/sumar-stock`;
                                formSumar.submit();
                            }
                        }
                    })
                    .catch(err => console.error('Error al buscar producto:', err));
            });
        });
    </script>
</body>

</html>
</body>

</html>