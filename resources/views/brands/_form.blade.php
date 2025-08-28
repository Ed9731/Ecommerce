<form id="brandForm" action="{{ $brand->exists ? route('brands.update',$brand) : route('brands.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  @if($brand->exists) @method('PUT') @endif

  <div class="p-3">
    <div class="mb-3">
      <label class="form-label">Nombre *</label>
      <input type="text" name="name" class="form-control" required
             value="{{ old('name', $brand->name) }}">
      <div class="invalid-feedback" data-error="name"></div>
    </div>

    <div class="mb-3">
      <label class="form-label">Estado *</label>
      @php $status = old('status', $brand->status ?? 'Activo'); @endphp
      <select name="status" class="form-select" required>
        <option value="Activo"   {{ $status=='Activo' ? 'selected':'' }}>Activo</option>
        <option value="Inactivo" {{ $status=='Inactivo' ? 'selected':'' }}>Inactivo</option>
      </select>
      <div class="invalid-feedback" data-error="status"></div>
    </div>

    <div class="mb-3">
      <label class="form-label">Logo (opcional)</label>
      <input type="file" name="image" accept="image/*" class="form-control" id="brandImageInput">
      <div class="form-text">PNG/JPG, máx. 1 MB.</div>
      <div class="mt-2">
        <img id="brandPreview" src="{{ $brand->image_url ?? '' }}" 
             style="max-width:140px;max-height:140px;object-fit:cover; {{ $brand->image_url? '' : 'display:none' }}"
             class="rounded border">
      </div>
      <div class="invalid-feedback" data-error="image"></div>
    </div>
  </div>

  <div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
    <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
  </div>
</form>

<script>
document.getElementById('brandImageInput')?.addEventListener('change', (e)=>{
  const file = e.target.files?.[0];
  const img = document.getElementById('brandPreview');
  if (!file) { img.style.display='none'; img.src=''; return; }
  const reader = new FileReader();
  reader.onload = ev => { img.src = ev.target.result; img.style.display='block'; };
  reader.readAsDataURL(file);
});
</script>
