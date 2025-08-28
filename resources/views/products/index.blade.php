@extends('layouts.app')

@section('content')
<div class="container id="productsPage"
     data-products-base="{{ url('products') }}"
     data-csrf="{{ csrf_token() }}"
     data-aos="fade-up">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold text-primary" data-aos="zoom-in">📦 Productos</h2>
        <a href="#" class="btn btn-success shadow" data-bs-toggle="modal" data-bs-target="#modalCreate">
            <i class="bi bi-plus-circle"></i> Nuevo Producto
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert" data-aos="fade-down">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-lg border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle shadow-sm rounded-3 overflow-hidden"
                       style="overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Categoría</th>
                            <th>Marca</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="productsTbody">
                        @foreach($products as $p)
                            <tr id="row-{{ $p->id }}">
                                <td>{{ $p->id }}</td>
                                <td class="fw-semibold">{{ $p->name }}</td>
                                <td>{{ Str::limit($p->description, 40, '...') }}</td>
                                <td><span class="badge bg-info text-dark">S/ {{ number_format($p->price,2) }}</span></td>
                                <td><span class="badge rounded-pill bg-primary px-3 py-2">{{ $p->category->name }}</span></td>
                                <td><span class="badge rounded-pill bg-dark px-3 py-2">{{ $p->brand->name }}</span></td>
                                <td class="text-center">
                                    <a href="#" class="btn btn-sm btn-warning me-1 shadow-sm btn-edit"
                                       data-bs-toggle="modal" data-bs-target="#modalEdit"
                                       data-id="{{ $p->id }}"
                                       data-name="{{ $p->name }}"
                                       data-description="{{ $p->description }}"
                                       data-price="{{ $p->price }}"
                                       data-category="{{ $p->category_id }}"
                                       data-brand="{{ $p->brand_id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button class="btn btn-sm btn-danger shadow-sm btn-delete" data-id="{{ $p->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>

@push('modals')
  @include('products.modals.create')
  @include('products.modals.edit')
@endpush
@push('scripts')
  <script src="{{ asset('js/products.js') }}" defer></script>
@endpush
@endsection
