<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo ?? 'Grupo Morami | Cotizaciones caducadas' }}</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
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
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{ url('/cotizacion') }}" class="nav-link">Cotizaciones vigentes</a>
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

            .gm-alert-caducada {
                background: #fffbeb;
                border: 1px solid #fde68a;
                border-left: 4px solid #d97706;
                border-radius: 10px;
                color: #78350f;
            }

            .table thead th {
                background-color: #f1f5f9;
                color: #334155;
                font-weight: 700;
                border-bottom-width: 1px;
            }
        </style>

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
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-7">
                            <h1 class="gm-page-title">
                                <i class="fas fa-clock text-warning mr-2"></i>Cotizaciones caducadas
                            </h1>
                        </div>
                        <div class="col-sm-5 text-sm-right mt-2 mt-sm-0">
                            <a href="{{ url('/cotizacion') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-check-circle mr-1"></i> Ver cotizaciones vigentes
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    @if(session('ok'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check mr-1"></i> {{ session('ok') }}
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

                    <div class="alert gm-alert-caducada py-2 px-3 mb-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Las cotizaciones vencidas o desactivadas permanecen aquí hasta por <b>{{ $diasRetencion ?? 90 }} días</b>.
                        Puedes <b>reactivarlas</b>, <b>editarlas</b> para actualizar precios o <b>eliminarlas</b> una vez cumplido el plazo.
                    </div>

                    <div class="card gm-card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                            <h3 class="card-title mb-2 mb-md-0">Historial de cotizaciones caducadas</h3>

                            <form method="GET" action="{{ route('cotizaciones.caducadas') }}" class="form-inline">
                                <div class="input-group input-group-sm">
                                    <input type="text" name="q" class="form-control"
                                        placeholder="Buscar folio, cliente, asesor..."
                                        value="{{ $busqueda ?? '' }}">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if(!empty($busqueda))
                                        <a href="{{ route('cotizaciones.caducadas') }}" class="btn btn-outline-secondary" title="Limpiar">
                                            <i class="fas fa-times"></i>
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 75px;">Folio</th>
                                            <th>Cliente</th>
                                            <th>Asesor</th>
                                            <th>Solicitud</th>
                                            <th>Vencimiento</th>
                                            <th>Estado</th>
                                            <th>Plazo ({{ $diasRetencion ?? 90 }} días)</th>
                                            <th class="text-right">Total</th>
                                            <th class="text-center" style="width: 240px;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($resCaducadas as $fila)
                                        <tr>
                                            <td><b>#{{ $fila->id_cot_pk }}</b></td>
                                            <td>{{ $fila->cliente_cot }}</td>
                                            <td>{{ $fila->vendedor_cot ?: '—' }}</td>
                                            <td>{{ !empty($fila->fecha_cot) ? date('d/m/Y', strtotime($fila->fecha_cot)) : '—' }}</td>
                                            <td>{{ !empty($fila->fechaVencimiento_cot) ? date('d/m/Y', strtotime($fila->fechaVencimiento_cot)) : '—' }}</td>
                                            <td>
                                                @if(($fila->estado_normalizado ?? 1) === 0)
                                                <span class="badge badge-secondary">Desactivada</span>
                                                @else
                                                <span class="badge badge-danger">Caducada / Vencida</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($fila->puede_eliminar_90)
                                                <span class="badge badge-dark">
                                                    <i class="fas fa-trash-alt mr-1"></i> Lista para eliminar ({{ $fila->dias_transcurridos }} días)
                                                </span>
                                                @else
                                                <small class="text-muted">
                                                    {{ $fila->dias_transcurridos }} días transcurridos ·
                                                    <b>{{ $fila->dias_restantes_90 }}</b> restantes
                                                </small>
                                                @endif
                                            </td>
                                            <td class="text-right font-weight-bold">
                                                ${{ number_format((float) $fila->total_cot, 2) }}
                                            </td>
                                            <td class="text-center">
                                                <form action="{{ route('cotizaciones.reactivar', $fila->id_cot_pk) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-xs btn-info" title="Reactivar cotización">
                                                        <i class="fas fa-redo"></i> Reactivar
                                                    </button>
                                                </form>

                                                <a href="{{ route('cotizaciones.show', $fila->id_cot_pk) }}" class="btn btn-xs btn-warning" title="Editar y actualizar precios">
                                                    <i class="fas fa-edit"></i> Editar
                                                </a>

                                                <form action="{{ route('cotizaciones.destroy', $fila->id_cot_pk) }}" method="POST" class="d-inline"
                                                    onsubmit="return confirm('¿Deseas eliminar definitivamente la cotización #{{ $fila->id_cot_pk }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="btn btn-xs {{ $fila->puede_eliminar_90 ? 'btn-danger' : 'btn-outline-danger' }}"
                                                        {{ $fila->puede_eliminar_90 ? '' : 'disabled' }}
                                                        title="{{ $fila->puede_eliminar_90 ? 'Eliminar cotización' : 'Disponible tras ' . ($diasRetencion ?? 90) . ' días' }}">
                                                        <i class="fas fa-trash"></i> Eliminar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                No hay cotizaciones caducadas en este momento.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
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
</body>

</html>