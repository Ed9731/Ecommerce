(() => {
  const modalEl = document.getElementById('categoryModal');
  const modal = new bootstrap.Modal(modalEl);
  const body = modalEl.querySelector('.modal-body');
  const tbody = document.getElementById('tbody-categories');
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  const fetchHtml = async (url) => {
    const r = await fetch(url, { headers: {'X-Requested-With': 'XMLHttpRequest'} });
    const j = await r.json();
    return j.html;
  };

  // Abrir crear
  document.getElementById('btnNew')?.addEventListener('click', async () => {
    body.innerHTML = await fetchHtml(route('categories.modal.create'));
    modal.show();
    hookSubmit();
  });

  // Editar
  tbody.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-edit');
    if (!btn) return;
    const id = btn.dataset.id;
    body.innerHTML = await fetchHtml(route('categories.modal.edit', id));
    modal.show();
    hookSubmit();
  });

  // Eliminar
  tbody.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-delete');
    if (!btn) return;
    const id = btn.dataset.id;
    if (!confirm('¿Eliminar categoría?')) return;

    const r = await fetch(route('categories.destroy', id), {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: new URLSearchParams({'_method':'DELETE'})
    });
    const j = await r.json();
    document.getElementById(`row-${j.id}`)?.remove();
  });

  // Enviar
  function hookSubmit(){
    const form = body.querySelector('#categoryForm');
    if (!form) return;

    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();

      // limpiar errores
      body.querySelectorAll('.is-invalid').forEach(i => i.classList.remove('is-invalid'));
      body.querySelectorAll('[data-error]').forEach(e => e.textContent = '');

      const formData = new FormData(form);
      const r = await fetch(form.action, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
      });

      if (r.status === 422) {
        const {errors} = await r.json();
        for (const [field, msgs] of Object.entries(errors)) {
          const input = form.querySelector(`[name="${field}"]`);
          const box = form.querySelector(`[data-error="${field}"]`);
          if (input) input.classList.add('is-invalid');
          if (box) box.textContent = msgs[0] || '';
        }
        return;
      }

      const j = await r.json();

      // Insertar o reemplazar fila
      const existing = document.getElementById(`row-${j.id}`);
      if (existing) {
        existing.outerHTML = j.row;  // update
      } else {
        tbody.insertAdjacentHTML('afterbegin', j.row); // create
      }

      modal.hide();
    });
  }
  function route(name, param){
    const map = {
      'categories.modal.create': '/categories/modal/create',
      'categories.modal.edit':   (id)=> `/categories/modal/${id}/edit`,
      'categories.store':        '/categories',
      'categories.update':       (id)=> `/categories/${id}`,
      'categories.destroy':      (id)=> `/categories/${id}`,
    };
    const v = map[name];
    return (typeof v === 'function') ? v(param) : v;
  }
})();
