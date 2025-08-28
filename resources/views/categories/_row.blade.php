<tr id="row-{{ $category->id }}">
  <td>{{ $category->id }}</td>
  <td class="fw-semibold">{{ $category->name }}</td>
  <td>
    @if($category->status)
      <span class="badge bg-primary rounded-pill">activo</span>
    @else
      <span class="badge bg-secondary rounded-pill">inactivo</span>
    @endif
  </td>
  <td>
    <button class="btn btn-warning btn-sm btn-edit" data-id="{{ $category->id }}">
      <i class="bi bi-pencil-square"></i>
    </button>
    <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $category->id }}">
      <i class="bi bi-trash"></i>
    </button>
  </td>
</tr>
