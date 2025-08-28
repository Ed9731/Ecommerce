@csrf

<div class="mb-3">
  <label for="name" class="form-label fw-semibold">Nombre</label>
  <input type="text" id="name" name="name"
         class="form-control"
         value="{{ old('name', $product->name ?? '') }}">
  <div class="invalid-feedback"></div>
</div>

<div class="mb-3">
  <label for="description" class="form-label fw-semibold">Descripción</label>
  <textarea id="description" name="description" rows="3"
            class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
  <div class="invalid-feedback"></div>
</div>

<div class="mb-3">
  <label for="price" class="form-label fw-semibold">Precio (S/)</label>
  <input type="number" step="0.01" id="price" name="price"
         class="form-control"
         value="{{ old('price', $product->price ?? '') }}">
  <div class="invalid-feedback"></div>
</div>

<div class="mb-3">
  <label for="category_id" class="form-label fw-semibold">Categoría</label>
  <select id="category_id" name="category_id" class="form-select">
    <option value="">-- Seleccionar categoría --</option>
    @foreach($categories as $cat)
      <option value="{{ $cat->id }}"
        {{ old('category_id', $product->category_id ?? null) == $cat->id ? 'selected' : '' }}>
        {{ $cat->name }}
      </option>
    @endforeach
  </select>
  <div class="invalid-feedback"></div>
</div>

<div class="mb-4">
  <label for="brand_id" class="form-label fw-semibold">Marca</label>
  <select id="brand_id" name="brand_id" class="form-select">
    <option value="">-- Seleccionar marca --</option>
    @foreach($brands as $brand)
      <option value="{{ $brand->id }}"
        {{ old('brand_id', $product->brand_id ?? null) == $brand->id ? 'selected' : '' }}>
        {{ $brand->name }}
      </option>
    @endforeach
  </select>
  <div class="invalid-feedback"></div>
</div>
