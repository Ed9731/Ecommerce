<div class="offcanvas offcanvas-start app-offcanvas" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarLabel">
  <div class="offcanvas-header border-0 pb-0">
    <div class="d-flex align-items-center gap-2">
      <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis d-inline-flex align-items-center p-2">
        <i class="bi bi-layout-sidebar-inset"></i>
      </span>
      <h5 class="offcanvas-title fw-semibold m-0" id="sidebarLabel">Menú</h5>
    </div>
    <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>

  <div class="offcanvas-body pt-2">
    <nav class="list-group list-group-flush app-menu">
      <a href="{{ route('products.index') }}"
         class="list-group-item list-group-item-action app-item @if(Route::is('products.*')) active @endif">
        <i class="bi bi-basket2"></i>
        <span>Productos</span>
      </a>

      <a href="{{ route('brands.index') }}"
         class="list-group-item list-group-item-action app-item @if(Route::is('brands.*')) active @endif">
        <i class="bi bi-tags"></i>
        <span>Marcas</span>
      </a>

      <a href="{{ route('categories.index') }}"
         class="list-group-item list-group-item-action app-item @if(Route::is('categories.*')) active @endif">
        <i class="bi bi-collection"></i>
        <span>Categorías</span>
      </a>
    </nav>
  </div>
</div>

<style>
  :root{
  --app-primary: #1e66ff;        
  --app-surface: #ffffff;
  --app-hover:   #f3f6ff;        
  --app-border:  #e9eef7;
  --app-shadow:  0 10px 30px rgba(0,0,0,.10);
}

.app-offcanvas{
  width: 320px;
  background: var(--app-surface);
  border-right: 1px solid var(--app-border);
  box-shadow: var(--app-shadow);
  border-top-right-radius: 18px;
  border-bottom-right-radius: 18px;
  overflow: hidden;
}

.app-offcanvas .offcanvas-header{
  background: linear-gradient(180deg, #f7f9ff 0%, #fff 100%);
  padding: 1.25rem 1.25rem .75rem;
  border-bottom: 1px solid var(--app-border);
}

.app-menu .app-item{
  display: flex; align-items: center; gap: .75rem;
  padding: .85rem 1rem;
  border: 0; border-bottom: 1px dashed var(--app-border);
  color: #2d3853;
  background: transparent;
  position: relative;
  transition: background-color .2s ease, color .2s ease, transform .08s ease;
}

.app-menu .app-item i{
  font-size: 1.05rem;
  width: 1.4rem; text-align: center;
  opacity: .85;
}

.app-menu .app-item:hover{
  background: var(--app-hover);
  color: #1b2559;
}

.app-menu .app-item.active{
  background: #f0f5ff;
  color: #0b3bff;
  font-weight: 600;
}

.app-menu .app-item.active::before{
  content: "";
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 4px;
  background: var(--app-primary);
  border-top-right-radius: 6px;
  border-bottom-right-radius: 6px;
}

.app-menu .app-item span{
  flex: 1 1 auto;
}

@media (hover:none){
  .app-menu .app-item:active{ transform: scale(.99); }
}

[data-bs-theme="dark"] .app-offcanvas{
  --app-surface:#121418;
  --app-hover:#151a22;
  --app-border:#222832;
  color: #e7eaf0;
  box-shadow: 0 10px 30px rgba(0,0,0,.35);
}
[data-bs-theme="dark"] .app-offcanvas .offcanvas-header{
  background: linear-gradient(180deg, #141924 0%, #121418 100%);
  border-bottom-color: var(--app-border);
}
[data-bs-theme="dark"] .app-menu .app-item{ border-bottom-color: var(--app-border); color:#cfd6e6; }
[data-bs-theme="dark"] .app-menu .app-item:hover{ background: #171e29; color:#fff; }
[data-bs-theme="dark"] .app-menu .app-item.active{ background:#0f1a33; color:#cfe0ff; }
</style>