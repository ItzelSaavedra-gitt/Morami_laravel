<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Grupo Morami | {{ !empty($pedido) ? 'Editar pedido' : 'Registro de nuevos pedidos' }}</title>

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

  <style>
    :root {
      --gm-blue: #0636a7;
      --gm-blue-dark: #052b86;
      --gm-blue-soft: #e8eefc;
      --gm-ink: #1e293b;
      --gm-muted: #64748b;
      --gm-line: #e2e8f0;
      --gm-teal: #0f766e;
      --gm-teal-soft: #e0f3f0;
      --gm-amber: #b45309;
      --gm-amber-soft: #fef3c7;
      --gm-red: #b42318;
      --gm-red-soft: #fdecea;
    }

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
      border-right: 1px solid var(--gm-line);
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
    }

    .gm-brand-title {
      font-size: 1rem;
      font-weight: 700;
      color: var(--gm-blue);
      letter-spacing: -0.01em;
    }

    .content-wrapper {
      background: #f4f6fb;
    }

    .gm-topbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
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
      background: #fff;
    }

    .gm-card .card-header {
      background: #fff;
      border-bottom: 1px solid var(--gm-line);
      padding: 14px 20px;
    }

    .gm-card .card-title {
      font-weight: 700;
      color: var(--gm-ink);
      font-size: 1.05rem;
      margin: 0;
    }

    .gm-card .card-title i {
      color: var(--gm-blue);
      margin-right: 8px;
    }

    .gm-card .card-body {
      padding: 20px;
    }

    .form-control:focus {
      border-color: var(--gm-blue);
      box-shadow: 0 0 0 3px rgba(6, 54, 167, 0.15);
    }

    .gm-btn {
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

    .gm-btn-save {
      background: #0636a7;
      border-color: #0636a7;
      color: #fff;
    }

    .gm-btn-save:hover {
      background: #0636a7;
      border-color: #0636a7;
      color: #fff;
    }

    .gm-badge {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: .78rem;
      font-weight: 600;
    }

    .gm-badge-ok {
      background: var(--gm-teal-soft);
      color: var(--gm-teal);
    }

    .gm-badge-warn {
      background: var(--gm-amber-soft);
      color: var(--gm-amber);
    }

    .gm-badge-danger {
      background: var(--gm-red-soft);
      color: var(--gm-red);
    }

    .gm-total-box {
      background: #f8fafc;
      border: 1px solid var(--gm-line);
      border-radius: 8px;
      padding: 12px 18px;
    }

    .gm-table {
      margin: 0;
    }

    .gm-table thead th {
      padding: 12px 16px;
      border-top: 0;
      border-bottom: 1px solid var(--gm-line);
      background: #f8fafc;
      color: var(--gm-muted);
      font-size: .85rem;
      font-weight: 600;
    }

    .gm-table tbody td {
      padding: 12px 16px;
      vertical-align: middle;
      border-top: 1px solid #eef2f7;
      color: var(--gm-ink);
    }

    .gm-table.table-hover tbody tr:hover {
      background: #f8faff;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini">

  @php
  $inicial = [];
  if (is_array(old('productos'))) {
      foreach (old('productos') as $p) {
          $inicial[] = [
              'id_pro'       => $p['id_pro'] ?? null,
              'nombre'       => $p['nombre'] ?? '',
              'material'     => $p['material'] ?? '',
              'medida'       => $p['medida'] ?? '',
              'color'        => $p['color'] ?? '',
              'cantidad'     => (int) ($p['cantidad'] ?? 1),
              'precio'       => (float) ($p['precio'] ?? 0),
              'stock_actual' => (int) ($p['stock_actual'] ?? 0),
              'stock_minimo' => (int) ($p['stock_minimo'] ?? 0),
              'sobre_pedido' => (int) ($p['sobre_pedido'] ?? 0),
          ];
      }
  } else {
      foreach (($detalles ?? []) as $d) {
          $inicial[] = [
              'id_pro'       => $d->id_pro,
              'nombre'       => $d->nombreProducto_det,
              'material'     => $d->tipo_det,
              'medida'       => $d->unidadMedida_det,
              'color'        => $d->color_det,
              'cantidad'     => (int) $d->cantidad_det,
              'precio'       => (float) $d->precioUnitario_det,
              'stock_actual' => (int) ($d->stock_actual ?? 0),
              'stock_minimo' => (int) ($d->stock_minimo ?? 0),
              'sobre_pedido' => (int) ($d->sobre_pedido ?? 0),
          ];
      }
  }

  $catalogoJs = collect($catalogo ?? [])->map(function ($p) {
      return [
          'id'           => $p->id_pro_pk,
          'nombre'       => $p->nombre_pro,
          'color'        => $p->color_pro ?? '',
          'tipo'         => $p->tipo_pro ?? '',
          'unidad'       => $p->unidadMedida ?? '',
          'precio'       => (float) ($p->precio_m2_pro ?? 0),
          'stock_actual' => (int) ($p->stock_actual ?? 0),
          'stock_minimo' => (int) ($p->stock_minimo ?? 0),
          'sobre_pedido' => (int) ($p->es_sobre_pedido ?? 0),
      ];
  })->values()->all();

  $listaCotizaciones = collect($cotizaciones ?? []);
  $estatusActual = old('estatus', $pedido->estatus_ped ?? 'Pendiente');
  $estatusLista  = array_values(array_unique(array_merge(['Pendiente', 'Proceso', 'Completado'], [$estatusActual])));
  @endphp

  <div class="wrapper">

    <!-- Navbar -->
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
      <section class="content">
        <div class="container-fluid pt-3 pb-4">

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

          <div class="gm-topbar">
            <h1 class="gm-page-title">
              <i class="fas fa-clipboard-list"></i>
              {{ !empty($pedido) ? 'Editar pedido #' . $pedido->id_ped_pk : 'Registro de nuevos pedidos' }}
            </h1>

            <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary gm-btn">
              <i class="fas fa-arrow-left mr-1"></i> Volver al listado
            </a>
          </div>

          {{-- Alerta dinámica de stock insuficiente / sobre pedido --}}
          <div class="alert alert-warning d-none" id="alertaStockBox" role="alert">
            <h5 class="alert-heading mb-1"><i class="fas fa-exclamation-triangle mr-1"></i> Atención: Stock insuficiente o sobre pedido</h5>
            <p class="mb-1" id="alertaStockDetalle"></p>
            <hr class="my-2">
            <p class="mb-0 font-weight-bold">
              Comenta a tu cliente que su pedido se manejará sobre pedido y asigna una fecha de entrega. Puedes guardar el pedido sin problema.
            </p>
          </div>

          <div class="alert alert-info d-none" id="alertaStockBajoBox" role="alert">
            <i class="fas fa-info-circle mr-1"></i> <span id="alertaStockBajoDetalle"></span>
          </div>

          <form id="formPedido" method="post"
            action="{{ !empty($pedido) ? route('pedidos.update', $pedido->id_ped_pk) : route('pedidos.store') }}">
            @csrf
            @if(!empty($pedido))
            @method('PUT')
            @endif

            <input type="hidden" id="catalogo_json" value="{{ json_encode($catalogoJs) }}">
            <input type="hidden" id="productos_inicial" value="{{ json_encode($inicial) }}">
            <div id="camposProductos"></div>

            {{-- Jalar información desde una cotización --}}
            <div class="card gm-card mb-4" id="cardJalarCotizacion">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-file-invoice-dollar"></i>Levantar pedido desde una cotización</h3>
              </div>
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-md-6">
                    <label class="mb-1">Selecciona una cotización vigente</label>
                    <select class="form-control" id="selectorCotizacion">
                      <option value="">-- Elegir cotización para cargar datos --</option>
                      @foreach($listaCotizaciones as $cot)
                      <option value="{{ $cot->id_cot_pk }}" {{ $cot->es_vigente ? '' : 'disabled' }}>
                        Cotización #{{ $cot->id_cot_pk }} — {{ $cot->nombre_cliente_cot ?? ('Cliente #' . $cot->id_cli_pk) }} (${{ number_format((float)$cot->total_cot, 2) }})
                        @unless($cot->es_vigente)
                          — CADUCADA / NO DISPONIBLE
                        @endunless
                      </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6 mt-2 mt-md-0">
                    <span class="text-muted small" id="estadoCotizacion">
                      @if($listaCotizaciones->where('es_vigente', true)->count() > 0)
                        Completa teléfono, dirección y municipio antes de guardar.
                      @else
                        No hay cotizaciones vigentes disponibles (las caducadas están deshabilitadas). Puedes capturar el pedido manualmente.
                      @endif
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <!-- ===== Datos del cliente ===== -->
            <div class="card gm-card mb-4">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user"></i>Datos del cliente</h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Nombre del cliente <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="nombre_cliente" maxlength="100" required
                        value="{{ old('nombre_cliente', $cliente['nombre'] ?? '') }}"
                        placeholder="Ingresa el nombre">
                    </div>
                    <div class="form-group">
                      <label>Apellido paterno <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="apellidoP" maxlength="100" required
                        value="{{ old('apellidoP', $cliente['paterno'] ?? '') }}"
                        placeholder="Ingresa apellido paterno">
                    </div>
                    <div class="form-group">
                      <label>Apellido materno</label>
                      <input type="text" class="form-control" name="apellidoM" maxlength="100"
                        value="{{ old('apellidoM', $cliente['materno'] ?? '') }}"
                        placeholder="Ingresa apellido materno">
                    </div>
                    <div class="form-group mb-md-0">
                      <label>Teléfono <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="tel" maxlength="10" required
                        value="{{ old('tel', $cliente['telefono'] ?? '') }}"
                        placeholder="Ingresa el teléfono (10 dígitos)">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Fecha de solicitud <span class="text-danger">*</span></label>
                      <div class="input-group date" id="fechaSolicitudPicker" data-target-input="nearest">
                        <input type="text" class="form-control datetimepicker-input"
                          data-target="#fechaSolicitudPicker" name="fecha" autocomplete="off" required
                          value="{{ old('fecha', !empty($pedido->fecha_ped) ? date('d/m/Y', strtotime($pedido->fecha_ped)) : date('d/m/Y')) }}">
                        <div class="input-group-append" data-target="#fechaSolicitudPicker" data-toggle="datetimepicker">
                          <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <label>Fecha de entrega <small class="text-muted">(asígnala si es sobre pedido)</small></label>
                      <div class="input-group date" id="fechaEntregaPicker" data-target-input="nearest">
                        <input type="text" class="form-control datetimepicker-input"
                          data-target="#fechaEntregaPicker" name="fecha_entrega" id="fecha_entrega" autocomplete="off"
                          value="{{ old('fecha_entrega', !empty($pedido->fechaEntrega_ped) ? date('d/m/Y', strtotime($pedido->fechaEntrega_ped)) : '') }}">
                        <div class="input-group-append" data-target="#fechaEntregaPicker" data-toggle="datetimepicker">
                          <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                        </div>
                      </div>
                    </div>

                    @if(!empty($pedido))
                    <div class="form-group">
                      <label>Estatus</label>
                      <select class="form-control" name="estatus">
                        @foreach($estatusLista as $est)
                        <option value="{{ $est }}" {{ $estatusActual == $est ? 'selected' : '' }}>{{ $est }}</option>
                        @endforeach
                      </select>
                    </div>
                    @endif

                    <div class="form-group">
                      <label>Dirección <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="direccion" maxlength="50" required
                        value="{{ old('direccion', $cliente['direccion'] ?? '') }}"
                        placeholder="Ingresa la dirección">
                    </div>
                    <div class="form-group mb-0">
                      <label>Municipio <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="municipio" maxlength="50" required
                        value="{{ old('municipio', $cliente['municipio'] ?? '') }}"
                        placeholder="Ingresa el municipio">
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- ===== Productos ===== -->
            <div class="card gm-card mb-4" id="seccionProductos">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-boxes"></i>Agregar productos al pedido (cajas o piezas directas)</h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Nombre del producto</label>
                      <input type="text" class="form-control" id="p_nombre" maxlength="100"
                        list="listaProductos" autocomplete="off"
                        placeholder="Escribe o selecciona un producto">
                      <datalist id="listaProductos">
                        @foreach($catalogoJs as $pc)
                        <option value="{{ $pc['nombre'] }}">Stock: {{ $pc['stock_actual'] }} | {{ $pc['color'] }}</option>
                        @endforeach
                      </datalist>
                      <small class="form-text text-muted" id="infoStockActual"></small>
                    </div>
                    <div class="form-group">
                      <label>Tipo de producto</label>
                      <input type="text" class="form-control" id="p_tipo" placeholder="Ej. Porcelanato brillo o mate, fachaleta o piedrin">
                    </div>
                    <div class="form-group mb-md-0">
                      <label>Unidad de medida</label>
                      <input type="text" class="form-control" id="p_unidad" placeholder="Ej. Caja, Pieza, Saco">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Color</label>
                      <input type="text" class="form-control" id="p_color" placeholder="Color del producto">
                    </div>
                    <div class="form-group">
                      <label>Cantidad (cajas o unidades directas)</label>
                      <input type="number" class="form-control" id="p_cantidad" min="1" max="10000" step="1" value="1">
                    </div>
                    <div class="form-group mb-0">
                      <label>Precio unitario</label>
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">$</span>
                        </div>
                        <input type="text" class="form-control" id="p_precio" placeholder="0.00">
                      </div>
                    </div>
                  </div>
                </div>

                <div class="d-flex align-items-center flex-wrap mt-3">
                  <button type="button" class="btn gm-btn-primary gm-btn" id="btnAgregar">
                    <i class="fas fa-plus mr-1"></i> Agregar producto
                  </button>
                  <span class="text-danger font-weight-bold ml-3" id="errorProducto"></span>
                </div>

                <div class="table-responsive mt-4">
                  <table class="table table-hover gm-table">
                    <thead>
                      <tr>
                        <th style="width: 55px;">No</th>
                        <th>Producto</th>
                        <th>Tipo</th>
                        <th>Unidad</th>
                        <th>Cantidad</th>
                        <th>Stock / Estado</th>
                        <th class="text-right">Precio</th>
                        <th class="text-right">Subtotal</th>
                        <th class="text-center" style="width: 75px;">Quitar</th>
                      </tr>
                    </thead>
                    <tbody id="tablaProductos"></tbody>
                  </table>
                </div>

                <div class="gm-total-box d-flex justify-content-end align-items-center mt-3">
                  <h4 class="mb-0 font-weight-bold" style="color: var(--gm-blue);">
                    Total Pedido: <span id="totalPedido">$0.00</span>
                  </h4>
                </div>
              </div>
            </div>

            <div class="mb-4">
              <button type="submit" class="btn gm-btn-save gm-btn btn-lg px-4">
                <i class="fas fa-save mr-1"></i> {{ !empty($pedido) ? 'Actualizar pedido' : 'Registrar pedido' }}
              </button>
              <a href="{{ route('pedidos.index') }}" class="btn btn-danger gm-btn btn-lg ml-2">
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
  <script src="{{ asset('plugins/moment/moment.min.js') }}"></script>
  <script src="{{ asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
  <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

  <script>
    $(function() {
      $('#fechaSolicitudPicker').datetimepicker({ format: 'DD/MM/YYYY' });
      $('#fechaEntregaPicker').datetimepicker({ format: 'DD/MM/YYYY' });

      var productos = [];
      try { productos = JSON.parse($('#productos_inicial').val() || '[]'); } catch (e) { productos = []; }
      if (!Array.isArray(productos)) productos = [];

      var catalogo = [];
      try { catalogo = JSON.parse($('#catalogo_json').val() || '[]'); } catch (e) { catalogo = []; }
      if (!Array.isArray(catalogo)) catalogo = [];

      var productoActivo = null;

      function dinero(n) {
        return '$' + Number(n || 0).toLocaleString('en-US', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        });
      }

      function celda(texto, clase) {
        var td = document.createElement('td');
        td.textContent = texto;
        if (clase) td.className = clase;
        return td;
      }

      function campo(nombre, valor) {
        var i = document.createElement('input');
        i.type = 'hidden';
        i.name = nombre;
        i.value = (valor === null || valor === undefined) ? '' : valor;
        return i;
      }

      function actualizarAlertasGenerales() {
        var insuf = [];
        var bajos = [];

        productos.forEach(function(p) {
          var cant = parseInt(p.cantidad, 10) || 0;
          var stock = parseInt(p.stock_actual, 10) || 0;
          var minStock = parseInt(p.stock_minimo, 10) || 0;
          var sobrePed = parseInt(p.sobre_pedido, 10) === 1;

          if (stock < cant || sobrePed) {
            var faltante = Math.max(0, cant - stock);
            insuf.push(p.nombre + ' (pedido: ' + cant + ', stock: ' + stock + (faltante > 0 ? ', faltan: ' + faltante : ', sobre pedido') + ')');
          } else if (stock <= minStock || (stock - cant) <= minStock) {
            bajos.push(p.nombre + ' (stock: ' + stock + ', mínimo: ' + minStock + ')');
          }
        });

        if (insuf.length > 0) {
          $('#alertaStockDetalle').text('No hay stock o el stock es insuficiente en: ' + insuf.join('; ') + '.');
          $('#alertaStockBox').removeClass('d-none');
        } else {
          $('#alertaStockBox').addClass('d-none');
        }

        if (bajos.length > 0) {
          $('#alertaStockBajoDetalle').text('Stock bajo o cerca del mínimo en: ' + bajos.join('; ') + '.');
          $('#alertaStockBajoBox').removeClass('d-none');
        } else {
          $('#alertaStockBajoBox').addClass('d-none');
        }
      }

      function render() {
        var tbody = document.getElementById('tablaProductos');
        var campos = document.getElementById('camposProductos');
        tbody.innerHTML = '';
        campos.innerHTML = '';
        var total = 0;

        if (productos.length === 0) {
          var vacio = document.createElement('tr');
          var td = celda('Aún no has agregado productos.', 'text-center text-muted py-4');
          td.colSpan = 9;
          vacio.appendChild(td);
          tbody.appendChild(vacio);
        }

        productos.forEach(function(p, i) {
          var cant = parseInt(p.cantidad, 10) || 0;
          var precio = parseFloat(p.precio) || 0;
          var stock = parseInt(p.stock_actual, 10) || 0;
          var minStock = parseInt(p.stock_minimo, 10) || 0;
          var sobrePed = parseInt(p.sobre_pedido, 10) === 1;

          var subtotal = Math.round(cant * precio * 100) / 100;
          total += subtotal;

          var tr = document.createElement('tr');
          tr.appendChild(celda(i + 1, 'gm-muted'));

          var tdProd = celda(p.nombre);
          tdProd.className = 'font-weight-bold';
          if (p.color) {
            var small = document.createElement('small');
            small.className = 'gm-muted font-weight-normal';
            small.textContent = ' (' + p.color + ')';
            tdProd.appendChild(small);
          }
          tr.appendChild(tdProd);

          tr.appendChild(celda(p.material));
          tr.appendChild(celda(p.medida));
          tr.appendChild(celda(cant));

          var tdStock = document.createElement('td');
          if (stock < cant || sobrePed) {
            tdStock.innerHTML = '<span class="gm-badge gm-badge-danger">Sin stock / Sobre pedido</span><br><small class="text-danger">Stock: ' + stock + '</small>';
          } else if (stock <= minStock || (stock - cant) <= minStock) {
            tdStock.innerHTML = '<span class="gm-badge gm-badge-warn">Stock bajo</span><br><small class="gm-muted">Stock: ' + stock + '</small>';
          } else {
            tdStock.innerHTML = '<span class="gm-badge gm-badge-ok">Disponible</span><br><small class="gm-muted">Stock: ' + stock + '</small>';
          }
          tr.appendChild(tdStock);

          tr.appendChild(celda(dinero(precio), 'text-right'));
          tr.appendChild(celda(dinero(subtotal), 'text-right font-weight-bold'));

          var tdQuitar = document.createElement('td');
          tdQuitar.className = 'text-center';
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'btn btn-sm btn-outline-danger gm-btn';
          btn.title = 'Quitar';
          btn.innerHTML = '<i class="fas fa-trash"></i>';
          btn.addEventListener('click', function() {
            productos.splice(i, 1);
            render();
          });
          tdQuitar.appendChild(btn);
          tr.appendChild(tdQuitar);

          tbody.appendChild(tr);

          campos.appendChild(campo('productos[' + i + '][id_pro]', p.id_pro));
          campos.appendChild(campo('productos[' + i + '][nombre]', p.nombre));
          campos.appendChild(campo('productos[' + i + '][material]', p.material));
          campos.appendChild(campo('productos[' + i + '][medida]', p.medida));
          campos.appendChild(campo('productos[' + i + '][color]', p.color));
          campos.appendChild(campo('productos[' + i + '][cantidad]', cant));
          campos.appendChild(campo('productos[' + i + '][precio]', precio));
          campos.appendChild(campo('productos[' + i + '][stock_actual]', stock));
          campos.appendChild(campo('productos[' + i + '][stock_minimo]', minStock));
          campos.appendChild(campo('productos[' + i + '][sobre_pedido]', sobrePed ? 1 : 0));
        });

        document.getElementById('totalPedido').textContent = dinero(total);
        actualizarAlertasGenerales();
      }

      function refrescarInfoStockInput() {
        var cant = parseInt($('#p_cantidad').val(), 10) || 0;
        if (!productoActivo) {
          $('#infoStockActual').text('');
          return;
        }
        var stock = parseInt(productoActivo.stock_actual, 10) || 0;
        var msg = 'Stock disponible: ' + stock + ' | Mínimo: ' + (productoActivo.stock_minimo || 0);
        if (stock < cant || parseInt(productoActivo.sobre_pedido, 10) === 1) {
          msg += ' — ¡Stock insuficiente! Se manejará sobre pedido (asigna fecha de entrega).';
          $('#infoStockActual').removeClass('text-muted').addClass('text-danger font-weight-bold');
        } else {
          $('#infoStockActual').removeClass('text-danger font-weight-bold').addClass('text-muted');
        }
        $('#infoStockActual').text(msg);
      }

      $('#p_nombre').on('input', function() {
        var n = $(this).val().trim().toLowerCase();
        var match = catalogo.find(function(c) { return String(c.nombre).toLowerCase() === n; });
        productoActivo = match || null;
        refrescarInfoStockInput();
      });

      $('#p_nombre').on('change', function() {
        var n = $(this).val().trim().toLowerCase();
        var coincide = catalogo.filter(function(c) { return String(c.nombre).toLowerCase() === n; });
        if (coincide.length === 1) {
          var c = coincide[0];
          productoActivo = c;
          $('#p_tipo').val(c.tipo || '');
          $('#p_unidad').val(c.unidad || '');
          $('#p_color').val(c.color || '');
          $('#p_precio').val(Number(c.precio || 0).toFixed(2));
          refrescarInfoStockInput();
        }
      });

      $('#p_cantidad').on('input change', refrescarInfoStockInput);

      $('#selectorCotizacion').on('change', function() {
        var idCot = $(this).val();
        if (!idCot) return;

        var opcion = $(this).find('option:selected');
        if (opcion.prop('disabled')) {
          $(this).val('');
          $('#estadoCotizacion').removeClass('text-muted').addClass('text-danger').text(
            'Esa cotización está caducada o inactiva y no se puede jalar.'
          );
          return;
        }

        var urlOrigen = "{{ route('pedidos.desde_cotizacion', '__ID__') }}".replace('__ID__', idCot);
        $('#estadoCotizacion').removeClass('text-danger').addClass('text-muted').text('Cargando cotización #' + idCot + '...');

        fetch(urlOrigen, {
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(function(r) {
          return r.text().then(function(texto) {
            try {
              return { ok: r.ok, status: r.status, json: JSON.parse(texto) };
            } catch (e) {
              return { ok: r.ok, status: r.status, json: null };
            }
          });
        })
        .then(function(res) {
          if (!res.ok || !res.json || res.json.error) {
            $('#selectorCotizacion').val('');
            $('#estadoCotizacion').removeClass('text-muted').addClass('text-danger').text(
              (res.json && res.json.error) ? res.json.error : 'No se pudo obtener la cotización.'
            );
            return;
          }

          var data = res.json;
          if (data.cliente) {
            $('input[name="nombre_cliente"]').val(data.cliente.nombre || '');
            $('input[name="apellidoP"]').val(data.cliente.paterno || '');
            $('input[name="apellidoM"]').val(data.cliente.materno || '');
          }

          if (Array.isArray(data.partidas) && data.partidas.length > 0) {
            productos = data.partidas;
            render();
            $('#estadoCotizacion').removeClass('text-danger').addClass('text-success').text(
              'Se cargaron nombre, apellidos y ' + data.partidas.length + ' producto(s) de la cotización #' + idCot +
              '. Completa teléfono, dirección y municipio antes de guardar.'
            );
          } else {
            $('#estadoCotizacion').removeClass('text-danger').addClass('text-muted').text(
              'Se cargaron nombre y apellidos, pero la cotización #' + idCot + ' no tiene partidas.'
            );
          }
        })
        .catch(function() {
          $('#estadoCotizacion').removeClass('text-muted').addClass('text-danger').text('No se pudo cargar la cotización.');
        });
      });

      function agregarProducto() {
        var nombre = $('#p_nombre').val().trim();
        var tipo = $('#p_tipo').val().trim();
        var unidad = $('#p_unidad').val().trim();
        var color = $('#p_color').val().trim();
        var cantidad = parseInt($('#p_cantidad').val(), 10);
        var precio = parseFloat(String($('#p_precio').val()).replace(',', '.'));
        var error = '';

        if (nombre === '') error = 'Escribe el nombre del producto.';
        else if (!tipo) error = 'Escribe o selecciona el tipo de producto.';
        else if (!unidad) error = 'Escribe o selecciona la unidad de medida.';
        else if (isNaN(cantidad) || cantidad < 1) error = 'La cantidad debe ser al menos 1.';
        else if (isNaN(precio) || precio < 0) error = 'Ingresa un precio válido (0.00).';

        $('#errorProducto').text(error);
        if (error) return;

        productos.push({
          id_pro: productoActivo ? productoActivo.id : null,
          nombre: nombre,
          material: tipo,
          medida: unidad,
          color: color,
          cantidad: cantidad,
          precio: Math.round(precio * 100) / 100,
          stock_actual: productoActivo ? (productoActivo.stock_actual || 0) : 0,
          stock_minimo: productoActivo ? (productoActivo.stock_minimo || 0) : 0,
          sobre_pedido: productoActivo ? (productoActivo.sobre_pedido || 0) : 0
        });

        $('#p_nombre, #p_tipo, #p_unidad, #p_color, #p_precio').val('');
        $('#p_cantidad').val(1);
        $('#infoStockActual').text('');
        productoActivo = null;
        $('#p_nombre').focus();

        render();
      }

      $('#btnAgregar').on('click', agregarProducto);

      $('#seccionProductos input').on('keydown', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          agregarProducto();
        }
      });

      $('#formPedido').on('submit', function(e) {
        if (productos.length === 0) {
          e.preventDefault();
          $('#errorProducto').text('Agrega al menos un producto al pedido.');
          document.getElementById('seccionProductos').scrollIntoView({ behavior: 'smooth' });
        }
      });

      render();
    });
  </script>
</body>

</html>