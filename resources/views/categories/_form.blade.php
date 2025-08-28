<form id="categoryForm" action="{{ $category->exists ? route('categories.update',$category) : route('categories.store') }}" method="POST">
  @csrf
  @if($category->exists) @method('PUT') @endif

  <div class="p-3">
    <div class="mb-3">
      <label class="form-label">Nombre *</label>
      <input type="text" name="name" required
             class="form-control"
             value="{{ old('name', $category->name) }}">
      <div class="invalid-feedback" data-error="name"></div>
    </div>

    <div class="form-check form-switch mb-3">
      <input class="form-check-input" type="checkbox" id="status" name="status" value="1"
             {{ old('status', $category->status ?? true) ? 'checked' : '' }}>
      <label class="form-check-label" for="status">Activo</label>
    </div>
  </div>

  <div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
    <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
  </div>
</form>
