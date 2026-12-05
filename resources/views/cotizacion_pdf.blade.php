<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cotización #{{ $cotizacion->id_cot_pk }} | Grupo Morami</title>
  <style>
    @page { size: letter portrait; margin: 14mm; }
    * { box-sizing: border-box; }
    body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #1e293b; margin: 0; background: #f1f5f9; }
    .hoja { max-width: 860px; margin: 20px auto; background: #fff; padding: 28px 32px; box-shadow: 0 2px 12px rgba(0,0,0,.1); }
    .acciones { max-width: 860px; margin: 16px auto 0; text-align: right; }
    .acciones button { background: #052b86; color: #fff; border: 0; padding: 9px 18px; border-radius: 6px; font-size: 13px; cursor: pointer; }
    .acciones a { margin-left: 10px; color: #475569; font-size: 13px; }
    h1 { font-size: 20px; color: #052b86; margin: 0; }
    .header { border-bottom: 2px solid #052b86; padding-bottom: 8px; margin-bottom: 14px; }
    table { width: 100%; border-collapse: collapse; }
    .datos td { padding: 3px 6px; vertical-align: top; width: 50%; }
    table.detalle { margin-top: 14px; }
    table.detalle th { background: #052b86; color: #fff; padding: 7px; text-align: left; font-size: 11px; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    table.detalle td { border-bottom: 1px solid #e2e8f0; padding: 7px; font-size: 11px; }
    .r { text-align: right !important; }
    .color { color: #64748b; font-size: 10px; }
    .total { margin-top: 14px; text-align: right; font-size: 15px; font-weight: bold; }
    .pie { margin-top: 30px; font-size: 10px; color: #64748b; text-align: center; }
    .diag { max-width: 860px; margin: 16px auto; background: #fff7ed; border: 1px solid #fdba74; border-radius: 6px; padding: 12px 16px; font-size: 12px; }
    .diag code { display: block; margin: 2px 0 8px; color: #7c2d12; word-break: break-word; }
    @media print {
      body { background: #fff; }
      .hoja { box-shadow: none; margin: 0; padding: 0; max-width: none; }
      .acciones, .diag { display: none; }
    }
  </style>
</head>
<body>

  <div class="acciones">
    <button type="button" onclick="window.print()">Imprimir / Guardar como PDF</button>
    <a href="{{ url('/cotizacion') }}">Volver</a>
  </div>

  @if($detalle->isEmpty() && !empty($diagnostico))
  <div class="diag">
    <b>No se encontraron productos para esta cotización.</b> Estas son las tablas candidatas de tu base de datos.
    Copia este recuadro y envíalo para ajustar el modelo:
    @foreach($diagnostico as $tabla => $columnas)
      <div><b>{{ $tabla }}</b></div>
      <code>{{ implode(', ', $columnas) }}</code>
    @endforeach
  </div>
  @endif

  <div class="hoja">
    <div class="header">
      <h1>Grupo Morami</h1>
      <div>Cotización #{{ $cotizacion->id_cot_pk }}</div>
    </div>

    <table class="datos">
      <tr>
        <td><b>Cliente:</b> {{ $cotizacion->cliente_cot }}</td>
        <td><b>Asesor:</b> {{ $cotizacion->vendedor_cot ?: '—' }}</td>
      </tr>
      <tr>
        <td><b>Solicitud:</b> {{ !empty($cotizacion->fecha_cot) ? date('d/m/Y', strtotime($cotizacion->fecha_cot)) : '—' }}</td>
        <td><b>Vencimiento:</b> {{ !empty($cotizacion->fechaVencimiento_cot) ? date('d/m/Y', strtotime($cotizacion->fechaVencimiento_cot)) : '—' }}</td>
      </tr>
    </table>

    <table class="detalle">
      <thead>
        <tr>
          <th style="width:5%">No.</th>
          <th>Producto</th>
          <th style="width:11%">Tipo</th>
          <th style="width:9%">Unidad</th>
          <th class="r" style="width:11%">Cajas / Cant.</th>
          <th class="r" style="width:11%">Metros reales</th>
          <th class="r" style="width:11%">Precio</th>
          <th class="r" style="width:12%">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        @forelse($detalle as $i => $d)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>
              <b>{{ $d->producto }}</b>
              @if(!empty($d->color)) <span class="color">({{ $d->color }})</span> @endif
            </td>
            <td>{{ $d->tipo ?: '—' }}</td>
            <td>{{ $d->unidad ?: '—' }}</td>
            <td class="r">{{ $d->cantidad !== null ? rtrim(rtrim(number_format($d->cantidad, 2), '0'), '.') : '—' }}</td>
            <td class="r">{{ $d->metros !== null ? rtrim(rtrim(number_format($d->metros, 2), '0'), '.') . ' m²' : '—' }}</td>
            <td class="r">${{ number_format($d->precio, 2) }}</td>
            <td class="r"><b>${{ number_format($d->subtotal, 2) }}</b></td>
          </tr>
        @empty
          <tr><td colspan="8" style="text-align:center; color:#64748b;">Sin partidas registradas.</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="total">Total: ${{ number_format((float) $cotizacion->total_cot, 2) }}</div>

    <div class="pie">Documento generado el {{ date('d/m/Y H:i') }}</div>
  </div>

  {{-- Abre el cuadro de impresión automáticamente solo si hay productos; elige "Guardar como PDF" --}}
  @if(!$detalle->isEmpty())
  <script>
    window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });
  </script>
  @endif
</body>
</html>