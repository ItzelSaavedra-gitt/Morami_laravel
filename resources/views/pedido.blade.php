<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $titulo ?? 'Grupo Morami | Pedidos' }}</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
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

    .gm-card {
      border: 1px solid var(--gm-line);
      border-radius: 10px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
      overflow: hidden;
      background: #fff;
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

    .gm-card-header .card-tools {
      float: none;
      margin: 0;
    }

    .gm-filter-select {
      height: 38px;
      border: 1px solid var(--gm-line);
      border-radius: 8px;
      color: var(--gm-ink);
      min-width: 190px;
    }

    .gm-filter-select:focus {
      border-color: var(--gm-blue);
      box-shadow: 0 0 0 3px rgba(6, 54, 167, 0.15);
    }

    .gm-table {
      margin: 0;
    }

    .gm-table thead th {
      padding: 12px 20px;
      border-top: 0;
      border-bottom: 1px solid var(--gm-line);
      background: #f8fafc;
      color: var(--gm-muted);
      font-size: .85rem;
      font-weight: 600;
    }

    .gm-table tbody td {
      padding: 12px 20px;
      vertical-align: middle;
      border-top: 1px solid #eef2f7;
      color: var(--gm-ink);
    }

    .gm-table tbody tr:first-child td {
      border-top: 0;
    }

    .gm-table.table-hover tbody tr:hover {
      background: #f8faff;
    }

    .gm-muted {
      color: var(--gm-muted);
    }

    .gm-badge {
      display: inline-block;
      padding: 3px 12px;
      border-radius: 999px;
      font-size: .82rem;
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

    .gm-badge-info {
      background: var(--gm-blue-soft);
      color: var(--gm-blue);
    }

    .gm-badge-muted {
      background: #f1f5f9;
      color: #475569;
    }

    .gm-btn {
      border-radius: 8px;
      font-weight: 600;
    }

    .btn-outline-primary.gm-btn {
      color: var(--gm-blue);
      border-color: #c7d4f3;
    }

    .btn-outline-primary.gm-btn:hover {
      background: var(--gm-blue);
      border-color: var(--gm-blue);
      color: #fff;
    }

    .gm-empty {
      padding: 44px 20px !important;
    }

    .gm-empty i {
      display: block;
      margin-bottom: 10px;
      font-size: 1.8rem;
      color: var(--gm-blue);
      opacity: .7;
    }

    .gm-pagination-wrap .pagination {
      margin: 0;
    }

    .gm-pagination-wrap .page-link {
      color: var(--gm-blue);
      border-radius: 6px;
      margin: 0 2px;
    }

    .gm-pagination-wrap .page-item.active .page-link {
      background-color: var(--gm-blue);
      border-color: var(--gm-blue);
      color: #fff;
    }

    .modal-content {
      border: 1px solid var(--gm-line);
      border-radius: 12px;
      overflow: hidden;
    }

    .modal-header {
      background: #f8fafc;
      border-bottom: 1px solid var(--gm-line);
    }

    .modal-footer {
      background: #f8fafc;
      border-top: 1px solid var(--gm-line);
    }
  </style>
</head>

<body class="hold-transition sidebar-mini">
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

          @if(session('ok'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('ok') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          @endif

          @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-1"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          @endif

          <div class="gm-topbar">
            <h1 class="gm-page-title">
              <i class="fas fa-clipboard-list"></i>Pedidos
            </h1>

            <div class="gm-actions">
              <a href="{{ route('pedidos.vista') }}" class="btn gm-btn-primary">
                <i class="fas fa-plus"></i> Registrar nuevo pedido
              </a>
            </div>
          </div>

          <div class="card gm-card">
            <div class="card-header gm-card-header">
              <h3 class="card-title"><i class="fas fa-list"></i>Listado de pedidos</h3>

              <form action="{{ route('pedidos.search') }}" method="GET" id="formFiltros" class="card-tools d-flex align-items-center" style="gap: 8px;">
                <label for="filtroEstatus" class="mb-0 small gm-muted font-weight-bold">Estatus:</label>
                <select id="filtroEstatus" class="form-control custom-select gm-filter-select" name="estatus"
                  onchange="document.getElementById('formFiltros').submit()">
                  <option value="">Todos los estatus</option>
                  @foreach(['Pendiente', 'Proceso', 'Completado'] as $est)
                  <option value="{{ $est }}" {{ ($filtroEstatus ?? '') == $est ? 'selected' : '' }}>{{ $est }}</option>
                  @endforeach
                </select>
              </form>
            </div>

            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap gm-table">
                <thead>
                  <tr>
                    <th>Cliente</th>
                    <th>Fecha de solicitud</th>
                    <th class="text-right">Total</th>
                    <th>Estatus</th>
                    <th class="text-center" style="width: 150px;">Detalle</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($resPedido as $dato)
                  <tr>
                    <td><strong>{{ trim($dato->nombreCliente_ped . ' ' . $dato->apellidoP_ped . ' ' . $dato->apellidoM_ped) }}</strong></td>
                    <td>{{ date('d/m/y', strtotime($dato->fecha_ped)) }}</td>
                    <td class="text-right"><strong>${{ number_format((float) $dato->total_ped, 2) }}</strong></td>
                    <td>
                      @if(in_array($dato->estatus_ped, ['Entregado', 'Completado']))
                      <span class="gm-badge gm-badge-ok">{{ $dato->estatus_ped }}</span>
                      @elseif($dato->estatus_ped == 'Pendiente')
                      <span class="gm-badge gm-badge-warn">Pendiente</span>
                      @elseif($dato->estatus_ped == 'Proceso')
                      <span class="gm-badge gm-badge-info">Proceso</span>
                      @else
                      <span class="gm-badge gm-badge-muted">{{ $dato->estatus_ped }}</span>
                      @endif
                    </td>
                    <td class="text-center">
                      <button type="button" class="btn btn-sm btn-outline-primary gm-btn btn-detalle"
                        data-id="{{ $dato->id_ped_pk }}" data-toggle="modal" data-target="#modalDetalle">
                        <i class="fas fa-eye mr-1"></i> Detalles
                      </button>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="5" class="text-center text-muted gm-empty">
                      <i class="fas fa-clipboard-list"></i>
                      No hay pedidos para mostrar.
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            <div class="gm-pagination-wrap">
              @include('partials.paginacion', ['paginador' => $resPedido, 'etiqueta' => 'pedidos'])
            </div>
          </div>

        </div>
      </section>
    </div>

    <!-- Ventana "Mostrar detalles" -->
    <div class="modal fade" id="modalDetalle" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title font-weight-bold" style="color: var(--gm-ink);">
              <i class="fas fa-receipt mr-2" style="color: var(--gm-blue);"></i>Detalle del pedido
            </h4>
            <button type="button" class="close" data-dismiss="modal"><span>×</span></button>
          </div>
          <div class="modal-body" id="detalleCuerpo">Cargando...</div>
          <div class="modal-footer justify-content-between">
            <form method="POST" id="formEliminar" onsubmit="return confirm('¿Eliminar este pedido y sus productos?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-outline-danger gm-btn">
                <i class="fas fa-trash mr-1"></i> Eliminar
              </button>
            </form>
            <div>
              <a href="#" id="btnEditar" class="btn gm-btn-primary gm-btn">
                <i class="fas fa-edit mr-1"></i> Editar
              </a>
              <button type="button" class="btn btn-outline-secondary gm-btn ml-1" data-dismiss="modal">Cerrar</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <aside class="control-sidebar control-sidebar-dark"></aside>
  </div>

  <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

  <script>
    var urlDetalle = "{{ route('pedidos.edit', '__ID__') }}";
    var urlEditar = "{{ route('pedidos.show', '__ID__') }}";
    var urlEliminar = "{{ route('pedidos.destroy', '__ID__') }}";

    function esc(t) {
      return String(t === null || t === undefined ? '' : t)
        .replace(/&/g, '&').replace(/</g, '<').replace(/>/g, '>').replace(/"/g, '"');
    }

    function dinero(n) {
      return '$' + Number(n || 0).toLocaleString('es-MX', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
    }

    function fecha(f) {
      if (!f) {
        return '-';
      }
      var p = String(f).substring(0, 10).split('-');
      return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : f;
    }

    $(document).on('click', '.btn-detalle', function() {
      var id = $(this).data('id');
      $('#detalleCuerpo').html('<div class="text-center text-muted py-3"><i class="fas fa-spinner fa-spin mr-1"></i> Cargando...</div>');
      $('#btnEditar').attr('href', urlEditar.replace('__ID__', id));
      $('#formEliminar').attr('action', urlEliminar.replace('__ID__', id));

      fetch(urlDetalle.replace('__ID__', id), {
          headers: {
            'Accept': 'application/json'
          }
        })
        .then(function(r) {
          return r.json();
        })
        .then(function(d) {
          var p = d.pedido,
            c = d.cliente || {},
            filas = '',
            subtotal = 0;
          if (!p) {
            $('#detalleCuerpo').text('No se encontró el pedido.');
            return;
          }

          (d.detalles || []).forEach(function(x, i) {
            subtotal += Number(x.subtotal_det || 0);
            filas += '<tr><td>' + (i + 1) + '</td><td><strong>' + esc(x.nombreProducto_det) + '</strong></td><td>' + esc(x.tipo_det) +
              '</td><td>' + esc(x.unidadMedida_det) + '</td><td>' + esc(x.cantidad_det) +
              '</td><td class="text-right">' + dinero(x.precioUnitario_det) + '</td><td class="text-right"><strong>' + dinero(x.subtotal_det) + '</strong></td></tr>';
          });
          if (filas === '') {
            filas = '<tr><td colspan="7" class="text-center text-muted py-3">Sin productos registrados</td></tr>';
          }

          var cliente = p.nombreCliente_ped || '';
          var direccion = [c.direccion, c.municipio].filter(Boolean).join(', ');

          $('#detalleCuerpo').html(
            '<div class="row mb-3 p-3" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">' +
            '<div class="col-md-6"><b>Cliente:</b> ' + esc(cliente) + '<br><b>Teléfono:</b> ' + esc(c.telefono || '-') +
            '<br><b>Dirección:</b> ' + esc(direccion || '-') + '</div>' +
            '<div class="col-md-6"><b>Vendedor:</b> ' + esc(p.vendedor_ped) + '<br><b>Fecha de solicitud:</b> ' + fecha(p.fecha_ped) +
            '<br><b>Fecha de entrega:</b> ' + fecha(p.fechaEntrega_ped) + '<br><b>Estatus:</b> <span class="gm-badge gm-badge-info">' + esc(p.estatus_ped) + '</span></div>' +
            '</div>' +
            '<div class="table-responsive"><table class="table table-hover gm-table"><thead><tr>' +
            '<th>No</th><th>Producto</th><th>Tipo</th><th>Unidad</th><th>Cantidad</th><th class="text-right">Precio</th><th class="text-right">Subtotal</th>' +
            '</tr></thead><tbody>' + filas + '</tbody></table></div>' +
            '<table class="table table-sm w-50 ml-auto mt-2">' +
            '<tr><th>Total:</th><td class="text-right"><b style="color:#0636a7;font-size:1.1rem;">' + dinero(subtotal) + '</b></td></tr>' +
            '</table>'
          );
        })
        .catch(function() {
          $('#detalleCuerpo').text('No se pudo cargar el detalle.');
        });
    });
  </script>
  @include('partials.scroll_horizontal')
</body>

</html>