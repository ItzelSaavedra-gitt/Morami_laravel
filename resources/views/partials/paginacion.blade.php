@if($paginador instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $paginador->hasPages())
<div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
  <small class="text-muted mb-2 mb-sm-0">
    Mostrando {{ $paginador->firstItem() }}–{{ $paginador->lastItem() }}
    de {{ $paginador->total() }} {{ $etiqueta ?? 'registros' }}
  </small>
  {{ $paginador->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>
@endif