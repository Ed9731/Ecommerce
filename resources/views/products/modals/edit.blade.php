<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">✏️ Editar Producto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form id="formEdit" method="POST" novalidate>
        @method('PUT')
        <div class="modal-body">
          @include('products._form', ['product' => null])
        </div>
        <div class="modal-footer">
          <button class="btn btn-warning text-dark">
            <i class="bi bi-save"></i> Actualizar
          </button>
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>
