@extends('layouts.app')

@section('content')
<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0"><i class="bi bi-tags px-1"></i> Marcas</h2>
    <button id="btnNewBrand" class="btn btn-success">
      <i class="bi bi-plus-circle"></i> Nuevo
    </button>
  </div>

  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

  <div class="card shadow-sm rounded-4">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-primary">
          <tr>
            <th>ID</th>
            <th style="width:70px">Logo</th>
            <th>Nombre</th>
            <th>Estado</th>
            <th style="width:140px">Acciones</th>
          </tr>
        </thead>
        <tbody id="tbody-brands">
          @foreach($brands as $brand)
            @include('brands._row', ['brand'=>$brand])
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-center mt-3">
  {{ $brands->onEachSide(1)->links('pagination::bootstrap-5') }}
</div>

  </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="brandModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 shadow">
      <div class="modal-header">
        <h5 class="modal-title">Marca</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0"></div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ asset('js/brands.js') }}"></script>
@endpush
