<tr id="row-brand-{{ $brand->id }}">
  <td>{{ $brand->id }}</td>
  <td>
    @if($brand->image_url)
      <img src="{{ $brand->image_url }}" alt="logo" class="rounded" style="width:48px;height:48px;object-fit:cover;">
    @else
      <span class="badge bg-secondary">—</span>
    @endif
  </td>
  <td class="fw-semibold">{{ $brand->name }}</td>
  <td>
    @if($brand->status === 'Activo')
      <span class="badge bg-primary rounded-pill">Activo</span>
    @else
      <span class="badge bg-secondary rounded-pill">Inactivo</span>
    @endif
  </td>
  <td>
    <button class="btn btn-warning btn-sm btn-edit-brand" data-id="{{ $brand->id }}">
      <i class="bi bi-pencil-square"></i>
    </button>
    <button class="btn btn-danger btn-sm btn-delete-brand" data-id="{{ $brand->id }}">
      <i class="bi bi-trash"></i>
    </button>
  </td>
</tr>
