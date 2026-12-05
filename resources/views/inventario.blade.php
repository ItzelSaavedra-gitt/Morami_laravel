<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $titulo ?? 'Grupo Morami | Inventario' }}</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

  <style>
    /* ===== Diseño alineado con la pantalla de usuarios ===== */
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

    .content-wrapper {
      background: #f4f6fb;
    }

    /* Título superior de la página */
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

    /* Tarjeta principal */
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

    /* Buscador */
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

    /* Pestañas tipo píldora */
    .gm-tabs {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      padding: 10px 20px;
      background: #fff;
      border-bottom: 1px solid var(--gm-line);
    }

    .gm-tab {
      display: inline-flex;
      align-items: center;
      padding: 6px 14px;
      border-radius: 999px;
      color: var(--gm-muted);
      font-size: .88rem;
      font-weight: 600;
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .gm-tab i {
      margin-right: 6px;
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

    .gm-tab.active {
      background: var(--gm-blue-soft);
      color: var(--gm-blue);
    }

    .gm-tab.active span {
      background: #fff;
      color: var(--gm-blue);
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

    /* Etiquetas de estado */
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

    .gm-badge-danger {
      background: var(--gm-red-soft);
      color: var(--gm-red);
    }

    .gm-badge-info {
      background: var(--gm-blue-soft);
      color: var(--gm-blue);
    }

    /* Estado vacío */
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

    /* Pie de tarjeta */
    .gm-card-footer {
      padding: 12px 20px;
      background: #f8fafc;
      border-top: 1px solid var(--gm-line);
      color: var(--gm-muted);
      font-size: .88rem;
    }

    /* Navbar y barra lateral */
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
    }

    .gm-brand-title {
      font-size: 1rem;
      font-weight: 700;
      color: #0636a7;
      letter-spacing: -0.01em;
    }

    /* Navegación horizontal de la tabla: sin barra gris, con flechas */
    .tab-pane .table-responsive {
      scrollbar-width: none;
      /* Firefox */
      -ms-overflow-style: none;
      /* Edge antiguo */
      outline: none;
    }

    .tab-pane .table-responsive::-webkit-scrollbar {
      display: none;
    }

    /* Chrome, Edge, Safari */
  </style>
</head>

<body class="hold-transition sidebar-mini">
  @php
  // Paginación (10 por página) hecha en la vista si el controlador no manda un paginador
  $fuenteInv = $productos ?? ($resInventario ?? []);
  if (!($fuenteInv instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)) {
  $todoInv = collect($fuenteInv)->values();
  $porPagina = 10;
  $paginaActual = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage('page');
  $fuenteInv = (new \Illuminate\Pagination\LengthAwarePaginator(
  $todoInv->forPage($paginaActual, $porPagina)->values(),
  $todoInv->count(),
  $porPagina,
  $paginaActual,
  ['path' => request()->url(), 'pageName' => 'page']
  ))->appends(request()->except('page'));
  }
  $resInventario = $fuenteInv;
  $itemsExistencias = $fuenteInv->getCollection();
  $itemsEntradas = collect($entradas ?? $itemsExistencias);
  $itemsSalidas = collect($salidas ?? []);
  // Numeración continua entre páginas (pág. 1: 1-10, pág. 2: 11-20, ...)
  $inicioExistencias = $resInventario->firstItem() ?? 1;
  $inicioEntradas = isset($entradas) ? 1 : $inicioExistencias;
  @endphp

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
            <i class="fas fa-times-circle mr-1"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          @endif

          <div class="gm-topbar">
            <h1 class="gm-page-title"><i class="fas fa-warehouse"></i>Inventario</h1>
          </div>

          <div class="card gm-card">
            <div class="card-header gm-card-header">
              <div class="card-tools gm-search">
                <div class="input-group" style="width: 280px; max-width: 100%;">
                  <select id="filtroTipoInventario" class="form-control custom-select">
                    <option value="">Todos los tipos</option>
                    @php
                    $tiposExistencias = $itemsExistencias->pluck('tipo_pro');
                    $tiposEntradas = $itemsEntradas->pluck('tipo_pro');
                    $tiposSalidas = $itemsSalidas->pluck('tipo_det')->map(function ($t) {
                    return trim(explode('(', (string) $t)[0]);
                    });
                    $listaTipos = collect($tipos ?? [])
                    ->merge($tiposExistencias)
                    ->merge($tiposEntradas)
                    ->merge($tiposSalidas)
                    ->map(function ($t) { return trim((string) $t); })
                    ->filter(function ($t) { return $t !== '' && $t !== '-'; })
                    ->unique()
                    ->sort()
                    ->values();
                    @endphp
                    @foreach($listaTipos as $tipoOp)
                    <option value="{{ $tipoOp }}">{{ $tipoOp }}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>

            <div class="gm-tabs nav" id="tabsInventario" role="tablist">
              <a class="gm-tab active" id="tab-existencias-link" data-toggle="pill" href="#tab-existencias"
                role="tab" data-count-label="productos en existencia">
                <i class="fas fa-boxes"></i> Existencias <span>{{ $resInventario->total() }}</span>
              </a>
              <a class="gm-tab" id="tab-entradas-link" data-toggle="pill" href="#tab-entradas"
                role="tab" data-count-label="entradas registradas">
                <i class="fas fa-arrow-down"></i> Entradas <span>{{ $itemsEntradas->count() }}</span>
              </a>
              <a class="gm-tab" id="tab-salidas-link" data-toggle="pill" href="#tab-salidas"
                role="tab" data-count-label="salidas completadas">
                <i class="fas fa-arrow-up"></i> Salidas <span>{{ $itemsSalidas->count() }}</span>
              </a>
            </div>

            <div class="tab-content" id="tabsInventarioContent">

              {{-- 1. EXISTENCIAS --}}
              <div class="tab-pane fade show active" id="tab-existencias" role="tabpanel">
                <div class="table-responsive p-0">
                  <table class="table table-hover text-nowrap gm-table tabla-filtrable">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Producto</th>
                        <th>Tipo</th>
                        <th>Color</th>
                        <th>Unidad</th>
                        <th>Stock actual</th>
                        <th>Stock mínimo</th>
                        <th>Stock máximo</th>
                        <th>Rendimiento / caja</th>
                        <th>Estado</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($itemsExistencias as $i => $prod)
                      @php
                      $actual = (int) ($prod->stock_actual ?? 0);
                      $minimo = (int) ($prod->stock_minimo ?? 0);
                      $maximo = (int) ($prod->stock_maximo ?? 0);
                      $sobrePedido = (int) ($prod->es_sobre_pedido ?? 0) === 1;
                      @endphp
                      <tr>
                        <td class="gm-muted">{{ $inicioExistencias + $loop->index }}</td>
                        <td>
                          <strong>{{ $prod->nombre_pro }}</strong>
                          @if(!empty($prod->formato_pro))
                          <br><small class="gm-muted">Formato: {{ $prod->formato_pro }}</small>
                          @endif
                        </td>
                        <td>{{ $prod->tipo_pro ?? '-' }}</td>
                        <td>{{ $prod->color_pro ?? '-' }}</td>
                        <td>{{ $prod->unidadMedida ?? '-' }}</td>
                        <td><strong>{{ $actual }}</strong></td>
                        <td>{{ $minimo }}</td>
                        <td>{{ $maximo > 0 ? $maximo : '-' }}</td>
                        <td>{{ $prod->rendimiento_caja_pro ?? '-' }}</td>
                        <td>
                          @if($actual <= 0 || $sobrePedido)
                            <span class="gm-badge gm-badge-danger">Sin stock</span>
                            @elseif($actual <= $minimo)
                              <span class="gm-badge gm-badge-warn">Stock bajo</span>
                              @else
                              <span class="gm-badge gm-badge-ok">Disponible</span>
                              @endif
                        </td>
                      </tr>
                      @empty
                      <tr class="fila-vacia">
                        <td colspan="10" class="text-center text-muted gm-empty">
                          <i class="fas fa-boxes"></i>
                          No hay productos registrados en el inventario.
                        </td>
                      </tr>
                      @endforelse
                      <tr class="sin-resultados" style="display: none;">
                        <td colspan="10" class="text-center text-muted gm-empty">
                          <i class="fas fa-search"></i>
                          No hay productos que coincidan con tu búsqueda.
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              {{-- 2. ENTRADAS (conectadas a productos) --}}
              <div class="tab-pane fade" id="tab-entradas" role="tabpanel">
                <div class="table-responsive p-0">
                  <table class="table table-hover text-nowrap gm-table tabla-filtrable">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Producto (Entrada)</th>
                        <th>Tipo</th>
                        <th>Color</th>
                        <th>Unidad</th>
                        <th>Stock / Cantidad</th>
                        <th>Rendimiento / caja</th>
                        <th>Caducidad</th>
                        <th>Modalidad</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($itemsEntradas as $i => $ent)
                      @php
                      $cantEntrada = (int) ($ent->stock_actual ?? 0);
                      $sobrePedido = (int) ($ent->es_sobre_pedido ?? 0) === 1;
                      @endphp
                      <tr>
                        <td class="gm-muted">{{ $inicioEntradas + $loop->index }}</td>
                        <td><strong>{{ $ent->nombre_pro }}</strong></td>
                        <td>{{ $ent->tipo_pro ?? '-' }}</td>
                        <td>{{ $ent->color_pro ?? '-' }}</td>
                        <td>{{ $ent->unidadMedida ?? '-' }}</td>
                        <td><strong>{{ $cantEntrada }}</strong></td>
                        <td>{{ $ent->rendimiento_caja_pro ?? '-' }}</td>
                        <td>{{ !empty($ent->fechaCaducidad) ? date('d/m/Y', strtotime($ent->fechaCaducidad)) : '-' }}</td>
                        <td>
                          @if($sobrePedido)
                          <span class="gm-badge gm-badge-warn">Sobre pedido</span>
                          @else
                          <span class="gm-badge gm-badge-info">Almacén</span>
                          @endif
                        </td>
                      </tr>
                      @empty
                      <tr class="fila-vacia">
                        <td colspan="9" class="text-center text-muted gm-empty">
                          <i class="fas fa-arrow-down"></i>
                          No hay registros de entradas desde productos.
                        </td>
                      </tr>
                      @endforelse
                      <tr class="sin-resultados" style="display: none;">
                        <td colspan="9" class="text-center text-muted gm-empty">
                          <i class="fas fa-search"></i>
                          No hay entradas que coincidan con tu búsqueda.
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              {{-- 3. SALIDAS (conectadas a pedidos en estatus Completado) --}}
              <div class="tab-pane fade" id="tab-salidas" role="tabpanel">
                <div class="table-responsive p-0">
                  <table class="table table-hover text-nowrap gm-table tabla-filtrable">
                    <thead>
                      <tr>
                        <th>Pedido #</th>
                        <th>Cliente</th>
                        <th>Producto</th>
                        <th>Tipo / Unidad</th>
                        <th>Cantidad salida</th>
                        <th>Fecha solicitud</th>
                        <th>Fecha entrega</th>
                        <th>Estatus</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($itemsSalidas as $sal)
                      <tr>
                        <td><strong>#{{ $sal->id_ped_pk ?? '-' }}</strong></td>
                        <td>{{ $sal->nombreCliente_ped ?? '-' }}</td>
                        <td><strong>{{ $sal->nombreProducto_det ?? '-' }}</strong></td>
                        <td>
                          {{ $sal->tipo_det ?? '-' }}
                          @if(!empty($sal->unidadMedida_det))
                          <small class="gm-muted">({{ $sal->unidadMedida_det }})</small>
                          @endif
                        </td>
                        <td><strong>{{ (int) ($sal->cantidad_det ?? 0) }}</strong></td>
                        <td>{{ !empty($sal->fecha_ped) ? date('d/m/Y', strtotime($sal->fecha_ped)) : '-' }}</td>
                        <td>{{ !empty($sal->fechaEntrega_ped) ? date('d/m/Y', strtotime($sal->fechaEntrega_ped)) : 'Sin asignar' }}</td>
                        <td>
                          <span class="gm-badge gm-badge-ok">{{ $sal->estatus_ped ?? 'Completado' }}</span>
                        </td>
                      </tr>
                      @empty
                      <tr class="fila-vacia">
                        <td colspan="8" class="text-center text-muted gm-empty">
                          <i class="fas fa-arrow-up"></i>
                          No hay salidas registradas de pedidos completados.
                        </td>
                      </tr>
                      @endforelse
                      <tr class="sin-resultados" style="display: none;">
                        <td colspan="8" class="text-center text-muted gm-empty">
                          <i class="fas fa-search"></i>
                          No hay salidas que coincidan con tu búsqueda.
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

            </div>

            <div class="card-footer gm-card-footer" id="contadorInventario">
              {{ $itemsExistencias->count() }} productos en existencia
            </div>

            @include('partials.paginacion', ['paginador' => $resInventario, 'etiqueta' => 'productos'])
          </div>

        </div>
      </section>
    </div>

    <aside class="control-sidebar control-sidebar-dark"></aside>
  </div>

  <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

  <script>
    $(function() {
      function limpiar(t) {
        return (t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
      }

      function obtenerTipoDeFila($fila, esSalidas) {
        if (esSalidas) {
          var textoCol4 = ($fila.find('td').eq(3).text() || '').split('(')[0];
          return limpiar(textoCol4);
        }
        return limpiar($fila.find('td').eq(2).text());
      }

      function actualizarVistaActiva() {
        var tipoElegido = limpiar($('#filtroTipoInventario').val());
        var $paneActivo = $('.tab-pane.active');
        var esSalidas = $paneActivo.attr('id') === 'tab-salidas';
        var $tabla = $paneActivo.find('.tabla-filtrable');
        var $filas = $tabla.find('tbody tr').not('.fila-vacia, .sin-resultados');
        var $sinRes = $tabla.find('tbody tr.sin-resultados');
        var visibles = 0;

        $filas.each(function() {
          var tipoFila = obtenerTipoDeFila($(this), esSalidas);
          var coincide = tipoElegido === '' || tipoFila === tipoElegido;
          $(this).toggle(coincide);
          if (coincide) visibles++;
        });

        $sinRes.toggle($filas.length > 0 && visibles === 0);

        var $tabActiva = $('#tabsInventario .gm-tab.active');
        var etiqueta = $tabActiva.data('count-label') || 'registros';
        $('#contadorInventario').text(visibles + ' ' + etiqueta);
      }

      $('#filtroTipoInventario').on('change', actualizarVistaActiva);

      $('a[data-toggle="pill"]').on('shown.bs.tab', function() {
        actualizarVistaActiva();
      });

      actualizarVistaActiva();
    });
  </script>
</body>

</html>