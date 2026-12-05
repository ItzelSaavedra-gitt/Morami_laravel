{{--
  Tablas sin barra de desplazamiento horizontal: se mueven con las flechas ← → del teclado.
  Uso: @include('partials.scroll_horizontal')   (antes de </body>)
--}}
<style>
  .table-responsive {
    scrollbar-width: none;        /* Firefox */
    -ms-overflow-style: none;     /* Edge antiguo */
  }
  .table-responsive::-webkit-scrollbar { display: none; }  /* Chrome, Edge, Safari */
</style>
<script>
  (function () {
    var PASO = 320;

    // Primera tabla visible en pantalla que realmente desborda hacia los lados
    function tablaActiva() {
      var lista = document.querySelectorAll('.table-responsive');
      for (var i = 0; i < lista.length; i++) {
        var el = lista[i];
        if (!el.offsetParent) continue;                         // oculta (otra pestaña, modal cerrado)
        if (el.scrollWidth <= el.clientWidth + 2) continue;     // no desborda
        var r = el.getBoundingClientRect();
        if (r.bottom > 0 && r.top < window.innerHeight) return el;
      }
      return null;
    }

    document.addEventListener('keydown', function (e) {
      if (e.ctrlKey || e.metaKey || e.altKey || e.shiftKey) return;
      if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
      var t = e.target, tag = (t.tagName || '').toLowerCase();
      if (tag === 'input' || tag === 'textarea' || tag === 'select' || t.isContentEditable) return;
      var el = tablaActiva();
      if (!el) return;
      e.preventDefault();
      el.scrollBy({ left: (e.key === 'ArrowLeft' ? -1 : 1) * PASO, behavior: 'smooth' });
    });
  })();
</script>
