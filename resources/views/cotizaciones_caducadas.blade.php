<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $titulo ?? 'Grupo Morami | Cotizaciones caducadas' }}</title>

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
      color: var(--gm-amber);
    }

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

    .gm-alert-caducada {
      background: var(--gm-amber-soft);
      border: 1px solid #fde68a;
      border-left: 4px solid var(--gm-amber);
      border-radius: 10px;
      color: #78350f;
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
      background: #fff;
      color: var(--gm-blue);
    }

    .gm-search .btn:hover {
      background: var(--gm-blue);
      color: #fff;
    }

    .gm-search .btn:last-child {
      border-radius: 0 8px 8px 0;
    }

    .gm-table {
      margin: 0;
    }

    .gm-table thead th {
      padding: 12px 18px;
      border-top: 0;
      border-bottom: 1px solid var(--gm-line);
      background: #f8fafc;
      color: var(--gm-muted);
      font-size: .85rem;
      font-weight: 600;
    }

    .gm-table tbody td {
      padding: 12px 18px;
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

    .gm-badge-muted {
      background: #f1f5f9;
      color: #475569;
    }

    .gm-badge-warn {
      background: var(--gm-amber-soft);
      color: var(--gm-amber);
    }

    .gm-badge-danger {
      background: var(--gm-red-soft);
      color: var(--gm-red);
    }

    .gm-badge-ready {
      background: var(--gm-blue-soft);
      color: var(--gm-blue);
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

    .btn-outline-danger.gm-btn {
      color: var(--gm-red);
      border-color: #f1c7c3;
    }

    .btn-outline-danger.gm-btn:hover:not(:disabled) {
      background: var(--gm-red);
      border-color: var(--gm-red);
      color: #fff;
    }

    .gm-empty {
      padding: 44px 20px !important;
    }

    .gm-empty i {
      display: block;
      margin-bottom: 10px;
      font-size: 1.8rem;
      color: var(--gm-amber);
      opacity: .8;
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
              <i class="fas fa-clock"></i>Cotizaciones caducadas
            </h1>

            <div class="gm-actions">
              <a href="{{ url('/cotizacion') }}" class="btn btn-success">
                <i class="fas fa-check-circle"></i> Ver cotizaciones vigentes
              </a>
            </div>
          </div>

          <div class="alert gm-alert-caducada py-2 px-3 mb-3">
            <i class="fas fa-info-circle mr-1"></i>
            Las cotizaciones vencidas o desactivadas permanecen aquí hasta por <b>{{ $diasRetencion ?? 90 }} días</b>.
            Puedes <b>reactivarlas</b>, <b>editarlas</b> para actualizar precios o <b>eliminarlas</b> una vez cumplido el plazo.
          </div>

          <div class="card gm-card">
            <div class="card-header gm-card-header">

              <form method="GET" action="{{ route('cotizaciones.caducadas') }}" class="card-tools gm-search">
                <div class="input-group" style="width: 310px; max-width: 100%;">
                  <input type="text" name="q" class="form-control"
                    placeholder="Buscar por nombre de cliente o asesor..."
                    value="{{ $busqueda ?? '' }}" autocomplete="off">
                  <div class="input-group-append">
                    <button type="submit" class="btn btn-default" title="Buscar">
                      <i class="fas fa-search"></i>
                    </button>
                    @if(!empty($busqueda))
                    <a href="{{ route('cotizaciones.caducadas') }}" class="btn btn-default" title="Limpiar">
                      <i class="fas fa-times"></i>
                    </a>
                    @endif
                  </div>
                </div>
              </form>
            </div>

            <div class="card-body table-responsive p-0">
              <table class="table table-hover text-nowrap gm-table">
                <thead>
                  <tr>
                    <th style="width: 85px;">Folio</th>
                    <th>Cliente</th>
                    <th>Asesor</th>
                    <th>Solicitud</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                    <th>Plazo ({{ $diasRetencion ?? 90 }} días)</th>
                    <th class="text-right">Total</th>
                    <th class="text-center" style="width: 245px;">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($resCaducadas as $fila)
                  <tr>
                    <td><strong>#{{ $fila->id_cot_pk }}</strong></td>
                    <td><strong>{{ $fila->cliente_cot }}</strong></td>
                    <td class="gm-muted">{{ $fila->vendedor_cot ?: '—' }}</td>
                    <td>{{ !empty($fila->fecha_cot) ? date('d/m/Y', strtotime($fila->fecha_cot)) : '—' }}</td>
                    <td>{{ !empty($fila->fechaVencimiento_cot) ? date('d/m/Y', strtotime($fila->fechaVencimiento_cot)) : '—' }}</td>
                    <td>
                      @if(($fila->estado_normalizado ?? 1) === 0)
                      <span class="gm-badge gm-badge-muted">Desactivada</span>
                      @else
                      <span class="gm-badge gm-badge-danger">Caducada / Vencida</span>
                      @endif
                    </td>
                    <td>
                      @if($fila->puede_eliminar_90)
                      <span class="gm-badge gm-badge-ready">
                        <i class="fas fa-trash-alt mr-1"></i> Lista para eliminar ({{ $fila->dias_transcurridos }} días)
                      </span>
                      @else
                      <span class="gm-badge gm-badge-warn">
                        {{ $fila->dias_transcurridos }}d · {{ $fila->dias_restantes_90 }} restantes
                      </span>
                      @endif
                    </td>
                    <td class="text-right">
                      <strong>${{ number_format((float) $fila->total_cot, 2) }}</strong>
                    </td>
                    <td class="text-center">
                      <form action="{{ route('cotizaciones.reactivar', $fila->id_cot_pk) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-primary gm-btn" title="Reactivar cotización">
                          <i class="fas fa-redo"></i> Reactivar
                        </button>
                      </form>

                      <a href="{{ route('cotizaciones.show', $fila->id_cot_pk) }}"
                        class="btn btn-sm btn-outline-secondary gm-btn" title="Editar y actualizar precios">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form action="{{ route('cotizaciones.destroy', $fila->id_cot_pk) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('¿Deseas eliminar definitivamente la cotización #{{ $fila->id_cot_pk }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                          class="btn btn-sm {{ $fila->puede_eliminar_90 ? 'btn-danger gm-btn' : 'btn-outline-danger gm-btn' }}"
                          {{ $fila->puede_eliminar_90 ? '' : 'disabled' }}
                          title="{{ $fila->puede_eliminar_90 ? 'Eliminar cotización' : 'Disponible tras ' . ($diasRetencion ?? 90) . ' días' }}">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="9" class="text-center text-muted gm-empty">
                      <i class="fas fa-clock"></i>
                      No hay cotizaciones caducadas en este momento.
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            <div class="gm-pagination-wrap">
              @include('partials.paginacion', ['paginador' => $resCaducadas, 'etiqueta' => 'cotizaciones'])
            </div>
          </div>

        </div>
      </section>
    </div>

    <aside class="control-sidebar control-sidebar-dark"></aside>
  </div>

  <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>
  @include('partials.scroll_horizontal')
</body>

</html>