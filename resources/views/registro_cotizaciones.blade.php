<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grupo Morami | {{ !empty($cotizacion) ? 'Editar cotización' : 'Registro de nuevas cotizaciones' }}</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/daterangepicker/daterangepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/bs-stepper/css/bs-stepper.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/dropzone/min/dropzone.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ url('/panel') }}" class="nav-link">Inicio</a>
                </li>
            </ul>
        </nav>

        <style>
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
                opacity: 2;
            }

            .gm-brand-title {
                font-size: 1rem;
                font-weight: 700;
                color: #0636a7;
                letter-spacing: -0.01em;
            }

            .gm-page-title {
                font-weight: 700;
                color: #0f172a;
                letter-spacing: -0.015em;
            }

            .gm-card {
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
                overflow: hidden;
            }

            .gm-card .card-header {
                background: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
                padding: 0.9rem 1.25rem;
            }

            .gm-card .card-title {
                font-weight: 700;
                color: #1e293b;
                font-size: 1rem;
            }

            .gm-card .card-body {
                padding: 1.35rem;
            }

            .gm-step-badge {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 20px;
                height: 20px;
                border-radius: 50%;
                background: #0636a7;
                color: #fff;
                font-size: 0.72rem;
                font-weight: 700;
                margin-right: 6px;
            }

            .gm-readonly-field {
                background-color: #f8fafc !important;
                color: #334155;
                font-weight: 600;
            }

            .gm-preview-box {
                background: #f0f7ff;
                border: 1px solid #bfdbfe;
                border-radius: 10px;
                color: #1e3a8a;
            }

            .gm-total-box {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                padding: 0.85rem 1.25rem;
            }

            .table thead th {
                background-color: #f1f5f9;
                color: #334155;
                font-weight: 700;
                border-bottom-width: 1px;
            }
        </style>

        <!-- Menú lateral -->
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

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-8">
                            <h1 class="gm-page-title">
                                <i class="fas fa-file-invoice-dollar text-primary mr-2"></i>
                                {{ !empty($cotizacion) ? 'Editar cotización #' . $cotizacion->id_cot_pk : 'Registro de nuevas cotizaciones' }}
                            </h1>
                        </div>
                        <div class="col-sm-4 text-sm-right mt-2 mt-sm-0">
                            <a href="{{ url('/cotizacion') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i> Volver al listado
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form id="formCotizacion" method="post"
                        action="{{ !empty($cotizacion) ? route('cotizaciones.update', $cotizacion->id_cot_pk) : route('cotizaciones.store') }}">
                        @csrf
                        @if(!empty($cotizacion))
                        @method('PUT')
                        @endif

                        <input type="hidden" name="productos_json" id="productos_json"
                            value="{{ old('productos_json', json_encode($productos ?? [])) }}">

                        <input type="hidden" id="clasificaciones_json" value="{{ json_encode($clasificaciones ?? []) }}">
                        <input type="hidden" id="catalogo_json" value="{{ json_encode($catalogo ?? []) }}">

                        <!-- ===== Datos del cliente ===== -->
                        <div class="card gm-card mb-4">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-user mr-2 text-primary"></i>Datos del Cliente</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Nombre del cliente</label>
                                            <input type="text" class="form-control" name="nombre" maxlength="100"
                                                value="{{ old('nombre', $cliente['nombre'] ?? '') }}"
                                                placeholder="Ingresa el nombre">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Apellido paterno</label>
                                            <input type="text" class="form-control" name="apellido_paterno" maxlength="100"
                                                value="{{ old('apellido_paterno', $cliente['paterno'] ?? '') }}"
                                                placeholder="Ingresa apellido paterno">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Apellido materno</label>
                                            <input type="text" class="form-control" name="apellido_materno" maxlength="100"
                                                value="{{ old('apellido_materno', $cliente['materno'] ?? '') }}"
                                                placeholder="Ingresa apellido materno">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group mb-md-0">
                                            <label>Fecha de solicitud</label>
                                            <div class="input-group date" id="fechaSolicitudPicker" data-target-input="nearest">
                                                <input type="text" class="form-control datetimepicker-input"
                                                    data-target="#fechaSolicitudPicker" name="fecha" autocomplete="off"
                                                    placeholder="dd/mm/aaaa"
                                                    value="{{ old('fecha', !empty($cotizacion->fecha_cot) ? date('d/m/Y', strtotime($cotizacion->fecha_cot)) : '') }}">
                                                <div class="input-group-append" data-target="#fechaSolicitudPicker" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== Productos en cascada ===== -->
                        <div class="card gm-card mb-4" id="seccionProductos">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-boxes mr-2 text-warning"></i>Agregar Productos a Cotización</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><span class="gm-step-badge">1</span>Clasificación</label>
                                            <select class="form-control" id="p_clasificacion">
                                                <option value="">Seleccione una clasificación</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><span class="gm-step-badge">2</span>Tipo de producto</label>
                                            <select class="form-control" id="p_tipo" disabled>
                                                <option value="">Seleccione un tipo</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><span class="gm-step-badge">3</span>Producto</label>
                                            <select class="form-control" id="p_producto" disabled>
                                                <option value="">Seleccione un producto</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Color</label>
                                            <input type="text" class="form-control gm-readonly-field" id="p_color" readonly placeholder="Automático">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Unidad de medida</label>
                                            <input type="text" class="form-control gm-readonly-field" id="p_unidad" readonly placeholder="Automático">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label id="lblPrecio">Precio (m² / unidad)</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">$</span>
                                                </div>
                                                <input type="text" class="form-control gm-readonly-field" id="p_precio" readonly placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label id="lblCantidadOMetros"><span class="gm-step-badge">4</span>Metros / Cantidad</label>
                                            <input type="number" class="form-control" id="p_cantidad" min="0.01" step="any" value="1">
                                        </div>
                                    </div>
                                </div>

                                <small class="form-text text-muted mb-3" id="ayudaRendimiento">
                                    Elige clasificación, tipo y producto para calcular automáticamente cajas, metros reales y subtotal.
                                </small>

                                <div class="alert gm-preview-box py-2 px-3 mb-3 d-none" id="previewCalculo"></div>

                                <div class="d-flex align-items-center flex-wrap">
                                    <button type="button" class="btn btn-primary" id="btnAgregar">
                                        <i class="fas fa-plus mr-1"></i> Agregar producto
                                    </button>
                                    <span class="text-danger font-weight-bold ml-3" id="errorProducto"></span>
                                </div>

                                <div class="table-responsive mt-4">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">No.</th>
                                                <th>Producto</th>
                                                <th>Tipo</th>
                                                <th>Unidad</th>
                                                <th>Cajas / Cant.</th>
                                                <th>Metros reales</th>
                                                <th class="text-right">Precio</th>
                                                <th class="text-right">Subtotal</th>
                                                <th class="text-center" style="width: 70px;">Quitar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tablaProductos"></tbody>
                                    </table>
                                </div>

                                <div class="gm-total-box d-flex justify-content-between align-items-center mt-3">
                                    <span class="text-muted">
                                        <i class="fas fa-calculator mr-1"></i>
                                        Redondeo aplicado si los centavos superan .50; entre .47 y .50 se conserva .50.
                                    </span>
                                    <h4 class="mb-0 font-weight-bold text-primary">
                                        Total Cotización: <span id="totalCotizacion">$0.00</span>
                                    </h4>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <button type="submit" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-save mr-1"></i> {{ !empty($cotizacion) ? 'Actualizar cotización' : 'Registrar cotización' }}
                            </button>
                            <a href="{{ url('/cotizacion') }}" class="btn btn-outline-danger btn-lg ml-2">
                                Cancelar
                            </a>
                        </div>

                    </form>
                </div>
            </section>
        </div>

        <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js') }}"></script>
    <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
    <script src="{{ asset('plugins/inputmask/jquery.inputmask.min.js') }}"></script>
    <script src="{{ asset('plugins/daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}"></script>
    <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>
    <script src="{{ asset('plugins/bs-stepper/js/bs-stepper.min.js') }}"></script>
    <script src="{{ asset('plugins/dropzone/min/dropzone.min.js') }}"></script>
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('dist/js/demo.js') }}"></script>

    <script>
        $(function() {
            $('#fechaSolicitudPicker').datetimepicker({
                format: 'DD/MM/YYYY'
            });

            var productos = [];
            try {
                productos = JSON.parse($('#productos_json').val() || '[]');
            } catch (e) {
                productos = [];
            }
            if (!Array.isArray(productos)) productos = [];

            var clasificaciones = [];
            try {
                clasificaciones = JSON.parse($('#clasificaciones_json').val() || '[]');
            } catch (e) {
                clasificaciones = [];
            }
            if (!Array.isArray(clasificaciones)) clasificaciones = [];

            var catalogo = [];
            try {
                catalogo = JSON.parse($('#catalogo_json').val() || '[]');
            } catch (e) {
                catalogo = [];
            }
            if (!Array.isArray(catalogo)) catalogo = [];

            // Respaldo de tipos por nombre de clasificación en caso de que aún no haya productos de ese tipo
            var tiposRespaldoPorNombre = {
                'pisos y recubrimientos': ['Duela', 'Cerámica', 'Porcelanato brillo', 'Porcelanato mate'],
                'fachadas': ['Fachaleta', 'Piedrín'],
                'piezas decorativas': ['Cenefas', 'Decorados', 'Placas PVC', 'Listelos'],
                'piezas especiales': ['Uniperfiles', 'Peldaños', 'Zoclos'],
                'muebles y accesorios para baño': ['Muebles de mármol', 'Espejos', 'Tazas one piece', 'Ovalines', 'Juego taza y lavabo', 'Juegos de baño', 'Monomandos', 'Mezcladoras'],
                'materiales de instalación': ['Boquillas', 'Juntas', 'Adhesivos']
            };

            var productoSeleccionado = null;

            function dinero(n) {
                return '$' + Number(n).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            // < 0.47 baja al entero; >= 0.47 y <= 0.50 cobra .50; > 0.50 sube al siguiente entero
            function aplicarReglaCentavos(monto) {
                var redondeado = Math.round(Number(monto) * 100) / 100;
                var entero = Math.floor(redondeado);
                var centavos = Math.round((redondeado - entero) * 100) / 100;

                if (centavos > 0.50) {
                    return entero + 1;
                }
                if (centavos >= 0.47) {
                    return entero + 0.50;
                }
                return entero;
            }

            function celda(texto, clase) {
                var td = document.createElement('td');
                td.textContent = texto;
                if (clase) td.className = clase;
                return td;
            }

            function poblarClasificaciones() {
                var $sel = $('#p_clasificacion');
                $sel.empty().append('<option value="">Seleccione una clasificación</option>');

                clasificaciones.forEach(function(cl) {
                    $sel.append($('<option>', {
                        value: cl.id,
                        text: cl.nombre,
                        'data-nombre': String(cl.nombre || '').toLowerCase()
                    }));
                });
            }

            function limpiarDatosProducto() {
                productoSeleccionado = null;
                $('#p_color').val('');
                $('#p_unidad').val('');
                $('#p_precio').val('');
                $('#lblCantidadOMetros').html('<span class="gm-step-badge">4</span>Metros / Cantidad');
                $('#lblPrecio').text('Precio (m² / unidad)');
                $('#ayudaRendimiento').text('Elige clasificación, tipo y producto para calcular automáticamente cajas, metros reales y subtotal.');
                $('#previewCalculo').addClass('d-none').empty();
            }

            $(document).on('change', '#p_clasificacion', function() {
                var valCla = $(this).val();
                var idCla = Number(valCla);
                var nombreCla = String($(this).find('option:selected').data('nombre') || '').toLowerCase();
                var $tipo = $('#p_tipo');
                var $prod = $('#p_producto');

                $tipo.empty().append('<option value="">Seleccione un tipo</option>').prop('disabled', true);
                $prod.empty().append('<option value="">Seleccione un producto</option>').prop('disabled', true);
                limpiarDatosProducto();

                if (!valCla) return;

                var tiposSet = [];
                catalogo.forEach(function(p) {
                    if (Number(p.id_clasificacion) === idCla && p.tipo && tiposSet.indexOf(p.tipo) === -1) {
                        tiposSet.push(p.tipo);
                    }
                });

                if (tiposSet.length === 0 && tiposRespaldoPorNombre[nombreCla]) {
                    tiposSet = tiposRespaldoPorNombre[nombreCla].slice();
                }

                tiposSet.forEach(function(t) {
                    $tipo.append($('<option>', {
                        value: t,
                        text: t
                    }));
                });

                $tipo.prop('disabled', false);
            });

            $(document).on('change', '#p_tipo', function() {
                var idCla = Number($('#p_clasificacion').val());
                var tipoElegido = String($(this).val() || '').trim().toLowerCase();
                var $prod = $('#p_producto');

                $prod.empty().append('<option value="">Seleccione un producto</option>').prop('disabled', true);
                limpiarDatosProducto();

                if (!idCla || !tipoElegido) return;

                var filtrados = catalogo.filter(function(p) {
                    return Number(p.id_clasificacion) === idCla &&
                        String(p.tipo || '').trim().toLowerCase() === tipoElegido;
                });

                filtrados.forEach(function(p) {
                    var extra = [];
                    if (p.color) extra.push(p.color);
                    if (p.formato) extra.push(p.formato);
                    var etiqueta = p.nombre + (extra.length ? ' (' + extra.join(' - ') + ')' : '');

                    $prod.append($('<option>', {
                        value: p.id,
                        text: etiqueta
                    }));
                });

                if (filtrados.length === 0) {
                    $prod.append($('<option>', {
                        value: '',
                        text: 'Sin productos activos de este tipo'
                    }));
                }

                $prod.prop('disabled', filtrados.length === 0);
            });

            $(document).on('change', '#p_producto', function() {
                var idPro = Number($(this).val());
                if (!idPro) {
                    limpiarDatosProducto();
                    return;
                }

                var found = catalogo.find(function(p) {
                    return Number(p.id) === idPro;
                });

                if (!found) {
                    limpiarDatosProducto();
                    return;
                }

                productoSeleccionado = found;
                $('#p_color').val(found.color || '—');
                $('#p_unidad').val(found.unidad || '—');
                $('#p_precio').val(Number(found.precio || 0).toFixed(2));

                if (Number(found.rendimiento) > 0) {
                    $('#lblCantidadOMetros').html('<span class="gm-step-badge">4</span>Metros cuadrados (m²)');
                    $('#lblPrecio').text('Precio por m²');
                    $('#p_cantidad').attr('min', '0.01').attr('step', 'any');
                    $('#ayudaRendimiento').html(
                        '<i class="fas fa-cube text-primary mr-1"></i> Rendimiento por caja: <b>' + found.rendimiento + ' m²</b> · ' +
                        'Existencia: <b>' + found.stock + ' cajas</b>'
                    );
                } else {
                    $('#lblCantidadOMetros').html('<span class="gm-step-badge">4</span>Cantidad (piezas / bultos)');
                    $('#lblPrecio').text('Precio unitario');
                    $('#p_cantidad').attr('min', '1').attr('step', '1');
                    $('#ayudaRendimiento').html(
                        '<i class="fas fa-tag text-primary mr-1"></i> Venta directa por unidad · ' +
                        'Existencia: <b>' + found.stock + '</b>'
                    );
                }

                actualizarVistaPrevia();
            });

            function actualizarVistaPrevia() {
                var box = $('#previewCalculo');
                var valorIngresado = parseFloat($('#p_cantidad').val());

                if (!productoSeleccionado || isNaN(valorIngresado) || valorIngresado <= 0) {
                    box.addClass('d-none').empty();
                    return;
                }

                var rendimiento = Number(productoSeleccionado.rendimiento || 0);
                var precio = Number(productoSeleccionado.precio || 0);

                if (rendimiento > 0) {
                    var cajas = Math.ceil(valorIngresado / rendimiento);
                    var metrosReales = Math.round(cajas * rendimiento * 10000) / 10000;
                    var subtotal = aplicarReglaCentavos(metrosReales * precio);

                    box.removeClass('d-none').html(
                        '<i class="fas fa-calculator mr-1"></i> <strong>Cálculo:</strong> ' +
                        valorIngresado + ' m² ÷ ' + rendimiento +
                        ' m²/caja = <b>' + cajas + ' caja(s)</b> → <b>' + metrosReales + ' m² reales</b> ' +
                        '× ' + dinero(precio) + ' = <b>' + dinero(subtotal) + '</b>'
                    );
                } else {
                    var cant = Math.floor(valorIngresado);
                    var subtotalPza = aplicarReglaCentavos(cant * precio);

                    box.removeClass('d-none').html(
                        '<i class="fas fa-calculator mr-1"></i> <strong>Cálculo:</strong> ' +
                        cant + ' × ' + dinero(precio) +
                        ' = <b>' + dinero(subtotalPza) + '</b>'
                    );
                }
            }

            $(document).on('input', '#p_cantidad', actualizarVistaPrevia);

            function render() {
                var tbody = document.getElementById('tablaProductos');
                tbody.innerHTML = '';
                var total = 0;

                if (productos.length === 0) {
                    var vacio = document.createElement('tr');
                    var td = celda('Aún no has agregado productos a esta cotización.', 'text-center text-muted py-4');
                    td.colSpan = 9;
                    vacio.appendChild(td);
                    tbody.appendChild(vacio);
                }

                productos.forEach(function(p, i) {
                    var rendimiento = Number(p.rendimiento || 0);
                    var cajasOCant = Number(p.cantidad || 1);
                    var metrosReales = rendimiento > 0 ? Math.round(cajasOCant * rendimiento * 10000) / 10000 : null;
                    var subtotal = rendimiento > 0
                        ? aplicarReglaCentavos(metrosReales * Number(p.precio || 0))
                        : aplicarReglaCentavos(cajasOCant * Number(p.precio || 0));

                    p.subtotal = subtotal;
                    total += subtotal;

                    var tr = document.createElement('tr');
                    tr.appendChild(celda(i + 1));

                    var tdProd = celda(p.nombre);
                    tdProd.className = 'font-weight-bold';
                    if (p.color) {
                        var small = document.createElement('small');
                        small.className = 'text-muted font-weight-normal';
                        small.textContent = ' (' + p.color + ')';
                        tdProd.appendChild(small);
                    }
                    tr.appendChild(tdProd);

                    tr.appendChild(celda(p.tipo));
                    tr.appendChild(celda(p.unidad));
                    tr.appendChild(celda(rendimiento > 0 ? cajasOCant + ' caja(s)' : String(cajasOCant)));
                    tr.appendChild(celda(rendimiento > 0 ? metrosReales + ' m²' : '—'));
                    tr.appendChild(celda(dinero(p.precio), 'text-right'));
                    tr.appendChild(celda(dinero(subtotal), 'text-right font-weight-bold'));

                    var tdQuitar = document.createElement('td');
                    tdQuitar.className = 'text-center';
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-sm btn-outline-danger';
                    btn.title = 'Quitar';
                    btn.innerHTML = '<i class="fas fa-trash"></i>';
                    btn.addEventListener('click', function() {
                        productos.splice(i, 1);
                        render();
                    });
                    tdQuitar.appendChild(btn);
                    tr.appendChild(tdQuitar);

                    tbody.appendChild(tr);
                });

                document.getElementById('totalCotizacion').textContent = dinero(total);
                document.getElementById('productos_json').value = JSON.stringify(productos);
            }

            function agregarProducto() {
                var valorIngresado = parseFloat($('#p_cantidad').val());
                var error = '';

                if (!productoSeleccionado) {
                    error = 'Selecciona clasificación, tipo y producto.';
                } else if (isNaN(valorIngresado) || valorIngresado <= 0) {
                    error = 'Ingresa una cantidad o metros cuadrados válidos.';
                }

                $('#errorProducto').text(error);
                if (error) return;

                var rendimiento = Number(productoSeleccionado.rendimiento || 0);
                var precio = Number(productoSeleccionado.precio || 0);

                if (rendimiento > 0) {
                    var cajas = Math.ceil(valorIngresado / rendimiento);
                    var metrosReales = Math.round(cajas * rendimiento * 10000) / 10000;
                    var subtotal = aplicarReglaCentavos(metrosReales * precio);

                    productos.push({
                        id_pro: productoSeleccionado.id,
                        id_clasificacion: productoSeleccionado.id_clasificacion,
                        nombre: productoSeleccionado.nombre,
                        color: productoSeleccionado.color,
                        tipo: productoSeleccionado.tipo,
                        unidad: productoSeleccionado.unidad,
                        rendimiento: rendimiento,
                        m2_solicitados: valorIngresado,
                        metros_reales: metrosReales,
                        cantidad: cajas,
                        precio: precio,
                        subtotal: subtotal
                    });
                } else {
                    var cantPiezas = Math.floor(valorIngresado);
                    var subtotalPiezas = aplicarReglaCentavos(cantPiezas * precio);

                    productos.push({
                        id_pro: productoSeleccionado.id,
                        id_clasificacion: productoSeleccionado.id_clasificacion,
                        nombre: productoSeleccionado.nombre,
                        color: productoSeleccionado.color,
                        tipo: productoSeleccionado.tipo,
                        unidad: productoSeleccionado.unidad,
                        rendimiento: 0,
                        m2_solicitados: null,
                        metros_reales: null,
                        cantidad: cantPiezas,
                        precio: precio,
                        subtotal: subtotalPiezas
                    });
                }

                $('#p_clasificacion').val('').trigger('change');
                $('#p_cantidad').val(1);
                $('#p_clasificacion').focus();

                render();
            }

            $('#btnAgregar').on('click', agregarProducto);

            $('#seccionProductos input').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    agregarProducto();
                }
            });

            poblarClasificaciones();
            render();
        });
    </script>
</body>

</html>