<!DOCTYPE html>
<html lang='es'>

<head>
  <meta charset='utf-8'>
  <meta name='viewport' content='width=device-width, initial-scale=1'>
  <title>Grupo Morami | {{ !empty($descontinuados) ? 'Productos descontinuados' : 'Productos registrados' }}</title>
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
  <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
  <style>
    /* ===== Diseño Grupo Morami ===== */
    :root {
      --gm-blue: #0636a7;
      --gm-blue-dark: #052b86;
      --gm-blue-soft: #e8eefc;
      --gm-ink: #1e293b;
      --gm-muted: #64748b;
      --gm-line: #e2e8f0;
      --gm-teal: #0f766e;
      --gm-teal-soft: #e0f3f0;
    }

    .content-wrapper {
      background: #f4f6fb;
    }

    /* Tarjeta */
    .gm-card {
      border: 1px solid var(--gm-line);
      border-radius: 10px;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
      overflow: hidden;
    }

    /* Encabezado de la tarjeta*/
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
      font-size: 1.25rem;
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

    /* Buscador acotado */
    .gm-search {
      width: 100%;
      max-width: 320px;
    }

    .gm-search .form-control {
      height: 38px;
      border: 1px solid var(--gm-line);
      border-radius: 8px 0 0 8px;
      color: var(--gm-ink);
    }

    .gm-search .form-control:focus {
      border-color: var(--gm-blue);
      box-shadow: 0 0 0 3px rgba(6, 54, 167, 0.15);
    }

    .gm-search .btn {
      height: 38px;
      border: 1px solid var(--gm-line);
      border-left: 0;
      border-radius: 0 8px 8px 0;
      background: #fff;
      color: var(--gm-blue);
    }

    .gm-search .btn:hover {
      background: var(--gm-blue);
      color: #fff;
    }

    /* Tabla */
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

    /* Clasificación como etiqueta */
    .gm-badge {
      display: inline-block;
      padding: 3px 12px;
      border-radius: 999px;
      font-size: .82rem;
      font-weight: 600;
      background: var(--gm-blue-soft);
      color: var(--gm-blue);
    }

    /* Botones de acción de cada fila */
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

    .btn-outline-danger.gm-btn {
      color: #b42318;
      border-color: #f1c7c3;
    }

    .btn-outline-danger.gm-btn:hover {
      background: #b42318;
      border-color: #b42318;
      color: #fff;
    }

    .btn-outline-success.gm-btn {
      color: #15803d;
      border-color: #bfe3cb;
    }

    .btn-outline-success.gm-btn:hover {
      background: #15803d;
      border-color: #15803d;
      color: #fff;
    }

    /* Lista vacía */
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

    /* Pie de la tarjeta */
    .gm-card-footer {
      padding: 12px 20px;
      background: #f8fafc;
      border-top: 1px solid var(--gm-line);
      color: var(--gm-muted);
      font-size: .88rem;
    }

    /* Pestañas por clasificación */
    .gm-tabs {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      padding: 10px 20px;
      background: #fff;
      border-bottom: 1px solid var(--gm-line);
    }

    .gm-tab {
      border: 0;
      background: transparent;
      padding: 6px 14px;
      border-radius: 999px;
      color: var(--gm-muted);
      font-size: .88rem;
      font-weight: 600;
      cursor: pointer;
    }

    .gm-tab span {
      margin-left: 6px;
      padding: 1px 8px;
      border-radius: 999px;
      background: #eef1f5;
      font-size: .78rem;
    }

    .gm-tab:hover {
      background: #f1f5f9;
      color: var(--gm-ink);
      text-decoration: none;
    }

    .gm-tab:focus {
      outline: none;
    }

    .gm-tab.active {
      background: var(--gm-blue-soft);
      color: var(--gm-blue);
    }

    .gm-tab.active span {
      background: #fff;
    }

    /* Título de la página (arriba de la tarjeta) */
    .gm-topbar {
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

    /* Botones dentro de la tarjeta */
    .gm-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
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

    /* ===== Mensaje de confirmación (SweetAlert2) ===== */
    .swal2-popup.gm-swal-popup {
      width: 27em;
      padding: 30px 28px 26px;
      border-radius: 14px;
      box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
      font-family: 'Source Sans Pro', sans-serif;
    }

    .swal2-popup .swal2-icon.gm-swal-icon {
      width: 68px;
      height: 68px;
      margin: 0 auto 10px;
      border: 0;
      border-radius: 50%;
      background: #fdecea;
      color: #b42318;
    }

    .swal2-popup .swal2-icon.gm-swal-icon-ok {
      background: #e6f4ea;
      color: #15803d;
    }

    .swal2-popup .swal2-icon.gm-swal-icon .swal2-icon-content {
      font-size: 1.7rem;
    }

    .gm-swal-title {
      padding: 0;
      font-size: 1.4rem;
      font-weight: 700;
      color: #1e293b;
    }

    .gm-swal-text {
      margin: 10px 0 0;
      font-size: 1rem;
      line-height: 1.55;
      color: #64748b;
    }

    .gm-swal-text strong {
      color: #1e293b;
    }

    .gm-swal-actions {
      margin-top: 24px;
      gap: 10px;
    }

    .gm-swal-btn {
      padding: 10px 24px;
      border: 1px solid transparent;
      border-radius: 8px;
      font-size: .95rem;
      font-weight: 600;
      cursor: pointer;
    }

    .gm-swal-btn:focus-visible {
      outline: 3px solid rgba(6, 54, 167, 0.35);
      outline-offset: 2px;
    }

    .gm-swal-btn-danger {
      background: #b42318;
      color: #fff;
    }

    .gm-swal-btn-danger:hover {
      background: #912018;
    }

    .gm-swal-btn-ok {
      background: #15803d;
      color: #fff;
    }

    .gm-swal-btn-ok:hover {
      background: #116a32;
    }

    .gm-swal-btn-cancel {
      background: #fff;
      color: #475569;
      border-color: #cbd5e1;
    }

    .gm-swal-btn-cancel:hover {
      background: #f1f5f9;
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

<body class='hold-transition sidebar-mini'>
  <div class='wrapper'>

    <nav class='main-header navbar navbar-expand navbar-white navbar-light'>
      <ul class='navbar-nav'>
        <li class='nav-item'>
          <a class='nav-link' data-widget='pushmenu' href='#' role='button'><i class='fas fa-bars'></i></a>
        </li>
        <li class='nav-item d-none d-sm-inline-block'>
          <a href="{{ url('/panel') }}" class='nav-link'>Inicio</a>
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

          {{-- Mensajes que manda el controlador --}}
          @if(session('ok'))
          <div class="alert alert-success">{{ session('ok') }}</div>
          @endif
          @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
          @endif

          {{-- Título de la página --}}
          <div class="gm-topbar">
            <h1 class="gm-page-title">
              <i class="fas {{ !empty($descontinuados) ? 'fa-archive' : 'fa-boxes' }}"></i>{{ !empty($descontinuados) ? 'Productos descontinuados' : 'Productos registrados' }}
            </h1>
          </div>

          @php
          $listaClasificaciones = isset($clasificaciones) ? collect($clasificaciones) : collect();
          $totalGeneral = method_exists($resProducto, 'total') ? $resProducto->total() : $resProducto->count();
          $conteosClasif = [];
          foreach ($listaClasificaciones as $clasif) {
          $idClas = (string) $clasif->id_clasificacion_pk;
          $conteosClasif[$idClas] = $resProducto->filter(function ($item) use ($idClas) {
          return (string) ($item->id_clasificacion_fk ?? '') === $idClas;
          })->count();
          }
          @endphp

          <div class="card gm-card">
            <div class="card-header gm-card-header">
              <div class="gm-actions">
                @if(!empty($descontinuados))
                <a href="{{ route('productos.index') }}" class="btn btn-success">
                  <i class="fas fa-arrow-left"></i> Ver productos activos
                </a>
                @else
                <a href="{{ route('productos.vista') }}" class="btn gm-btn-primary">
                  <i class="fas fa-plus"></i> Registrar nuevo producto
                </a>
                <a href="{{ route('productos.descontinuados') }}" class="btn btn-secondary">
                  <i class="fas fa-archive"></i> Ver productos descontinuados
                </a>
                @endif
              </div>

              <div class="input-group gm-search">
                <input type="text" id="filtroBusqueda" class="form-control" placeholder="Buscar por nombre, tipo o formato...">
                <div class="input-group-append">
                  <button type="button" id="btnBuscar" class="btn" aria-label="Buscar">
                    <i class="fas fa-search"></i>
                  </button>
                </div>
              </div>
            </div>

            <div class="gm-tabs">
              <button type="button" class="gm-tab active" data-clasificacion="">
                Todos <span>{{ $totalGeneral }}</span>
              </button>
              @foreach($listaClasificaciones as $clasif)
              @php $idClas = (string) $clasif->id_clasificacion_pk; @endphp
              <button type="button" class="gm-tab" data-clasificacion="{{ $idClas }}">
                {{ $clasif->nombre_clasificacion }} <span>{{ $conteosClasif[$idClas] ?? 0 }}</span>
              </button>
              @endforeach
            </div>

            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap gm-table" id="tablaProductos">
                <thead>
                  <tr>
                    <th>Nombre</th>
                    <th>Clasificación</th>
                    <th>Tipo producto</th>
                    <th>Color</th>
                    <th>Formato</th>
                    <th>Stock actual</th>
                    <th>Rendimiento</th>
                    <th>Unidad</th>
                    <th>Caducidad</th>
                    <th>Precio / m²</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($resProducto as $dato)
                  @php
                  $clasifIdFila = (string) ($dato->id_clasificacion_fk ?? '');
                  $nombreClasifFila = $dato->nombre_clasificacion ?? '—';
                  $tipoFila = $dato->tipo_pro ?? '—';
                  $precioM2 = $dato->precio_m2_pro ?? ($dato->precioUnitario_pro ?? 0);
                  $detalleAlerta = trim($tipoFila . ($dato->formato_pro ? ' • ' . $dato->formato_pro : ''));
                  $textoBuscar = mb_strtolower(trim(
                  ($dato->nombre_pro ?? '') . ' ' .
                  $nombreClasifFila . ' ' .
                  ($dato->tipo_pro ?? '') . ' ' .
                  ($dato->formato_pro ?? '') . ' ' .
                  ($dato->color_pro ?? '')
                  ));
                  @endphp
                  <tr data-buscar="{{ $textoBuscar }}" data-clasificacion="{{ $clasifIdFila }}">
                    <td>{{ $dato->nombre_pro }}</td>
                    <td>
                      <span class="gm-badge">{{ $nombreClasifFila }}</span>
                    </td>
                    <td>{{ $tipoFila }}</td>
                    <td class="gm-muted">{{ $dato->color_pro ?: '—' }}</td>
                    <td>{{ $dato->formato_pro }}</td>
                    <td class="text-right font-weight-bold">{{ number_format((int) ($dato->stock_actual ?? 0)) }}</td>
                    <td class="text-right gm-muted">
                      {{ !is_null($dato->rendimiento_caja_pro) ? number_format((float) $dato->rendimiento_caja_pro, 2) . ' m²' : '—' }}
                    </td>
                    <td>{{ $dato->unidadMedida }}</td>
                    <td class="gm-muted">{{ $dato->fechaCaducidad ?: '—' }}</td>
                    <td class="text-right font-weight-bold">${{ number_format((float) $precioM2, 2) }}</td>
                    <td>
                      @unless(!empty($descontinuados) || (isset($dato->estado_pro) && (int) $dato->estado_pro === 0))
                      <a href="{{ route('productos.edit', $dato->id_pro_pk) }}" class="btn btn-sm btn-outline-primary gm-btn mr-1">
                        <i class="fas fa-edit"></i> Editar
                      </a>
                      @endunless
                      
                      @if(!empty($descontinuados))
                      <form action="{{ route('productos.reactivar', $dato->id_pro_pk) }}" method="POST"
                        class="d-inline form-reactivar" data-nombre="{{ $dato->nombre_pro }}"
                        data-detalle="{{ $detalleAlerta }}">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-sm btn-outline-success gm-btn">
                          <i class="fas fa-undo"></i> Reactivar
                        </button>
                      </form>
                      @else
                      <form action="{{ route('productos.destroy', $dato->id_pro_pk) }}" method="POST"
                        class="d-inline form-descontinuar" data-nombre="{{ $dato->nombre_pro }}"
                        data-detalle="{{ $detalleAlerta }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger gm-btn">
                          <i class="fas fa-archive"></i> Descontinuar
                        </button>
                      </form>
                      @endif
                    </td>
                  </tr>
                  @empty
                  <tr id="filaVaciaServidor">
                    <td colspan="11" class="text-center text-muted gm-empty">
                      <i class="fas fa-archive"></i>
                      {{ !empty($descontinuados) ? 'No hay productos descontinuados.' : 'No hay productos registrados.' }}
                    </td>
                  </tr>
                  @endforelse
                  <tr id="filaSinCoincidencias" style="display: none;">
                    <td colspan="11" class="text-center text-muted gm-empty">
                      <i class="fas fa-search"></i>
                      No se encontraron productos con esa clasificación o búsqueda.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="card-footer gm-card-footer">
              <span id="contadorPie">{{ $totalGeneral }}</span> {{ $totalGeneral == 1 ? 'producto' : 'productos' }} en esta lista
            </div>

            @include('partials.paginacion', ['paginador' => $resProducto, 'etiqueta' => 'productos'])
          </div>

        </div>
      </section>
    </div>

    <aside class='control-sidebar control-sidebar-dark'></aside>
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
  <script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
  <script>
    // Escapa texto para mostrarlo dentro del mensaje
    function gmEsc(t) {
      var d = document.createElement('div');
      d.textContent = t;
      return d.innerHTML;
    }

    $(function() {
      var clasificacionActiva = '';

      function aplicarFiltros() {
        var texto = ($('#filtroBusqueda').val() || '').toLowerCase().trim();
        var visibles = 0;

        $('#tablaProductos tbody tr').not('#filaVaciaServidor, #filaSinCoincidencias').each(function() {
          var $fila = $(this);
          var buscarEn = String($fila.data('buscar') || '');
          var clasifFila = String($fila.data('clasificacion') ?? '');

          var coincideTexto = texto === '' || buscarEn.indexOf(texto) > -1;
          var coincideClasif = clasificacionActiva === '' || clasifFila === clasificacionActiva;
          var mostrar = coincideTexto && coincideClasif;

          $fila.toggle(mostrar);
          if (mostrar) visibles++;
        });

        $('#contadorPie').text(visibles);
        $('#filaSinCoincidencias').toggle(visibles === 0 && $('#filaVaciaServidor').length === 0);
      }

      $('#filtroBusqueda').on('keyup input', aplicarFiltros);
      $('#btnBuscar').on('click', aplicarFiltros);

      $('.gm-tabs .gm-tab').on('click', function() {
        $('.gm-tabs .gm-tab').removeClass('active');
        $(this).addClass('active');
        clasificacionActiva = String($(this).data('clasificacion') ?? '');
        aplicarFiltros();
      });

      // Mensaje de confirmación para descontinuar producto
      document.querySelectorAll('.form-descontinuar').forEach(function(form) {
        form.addEventListener('submit', function(e) {
          e.preventDefault();
          var nombre = form.dataset.nombre || '';
          var detalle = form.dataset.detalle || '';

          Swal.fire({
            icon: 'warning',
            iconHtml: '<i class="fas fa-archive"></i>',
            title: 'Descontinuar este producto',
            html: '<strong>' + gmEsc(nombre) + '</strong>' +
              (detalle ? ' (' + gmEsc(detalle) + ')' : '') +
              ' pasará a productos descontinuados y dejará de estar en el catálogo activo.',
            showCancelButton: true,
            confirmButtonText: 'Sí, descontinuar',
            cancelButtonText: 'No',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
              popup: 'gm-swal-popup',
              icon: 'gm-swal-icon',
              title: 'gm-swal-title',
              htmlContainer: 'gm-swal-text',
              actions: 'gm-swal-actions',
              confirmButton: 'gm-swal-btn gm-swal-btn-danger',
              cancelButton: 'gm-swal-btn gm-swal-btn-cancel'
            }
          }).then(function(r) {
            if (r.isConfirmed) form.submit();
          });
        });
      });

      // Mensaje de confirmación para reactivar producto
      document.querySelectorAll('.form-reactivar').forEach(function(form) {
        form.addEventListener('submit', function(e) {
          e.preventDefault();
          var nombre = form.dataset.nombre || '';
          var detalle = form.dataset.detalle || '';

          Swal.fire({
            icon: 'question',
            iconHtml: '<i class="fas fa-undo"></i>',
            title: 'Reactivar este producto',
            html: '<strong>' + gmEsc(nombre) + '</strong>' +
              (detalle ? ' (' + gmEsc(detalle) + ')' : '') +
              ' volverá al catálogo de productos activos.',
            showCancelButton: true,
            confirmButtonText: 'Sí, reactivar',
            cancelButtonText: 'No',
            reverseButtons: true,
            buttonsStyling: false,
            customClass: {
              popup: 'gm-swal-popup',
              icon: 'gm-swal-icon gm-swal-icon-ok',
              title: 'gm-swal-title',
              htmlContainer: 'gm-swal-text',
              actions: 'gm-swal-actions',
              confirmButton: 'gm-swal-btn gm-swal-btn-ok',
              cancelButton: 'gm-swal-btn gm-swal-btn-cancel'
            }
          }).then(function(r) {
            if (r.isConfirmed) form.submit();
          });
        });
      });
    });
  </script>

  @include('partials.scroll_horizontal')
</body>

</html>