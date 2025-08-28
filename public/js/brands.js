(() => {
  const modalEl = document.getElementById('brandModal');
  const modal = new bootstrap.Modal(modalEl);
  const body = modalEl.querySelector('.modal-body');
  const tbody = document.getElementById('tbody-brands');
  const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  const fetchHtml = async (url) => {
    const r = await fetch(url, { headers: {'X-Requested-With': 'XMLHttpRequest'} });
    const j = await r.json();
    return j.html;
  };

  // Abrir crear
  document.getElementById('btnNewBrand')?.addEventListener('click', async () => {
    body.innerHTML = await fetchHtml(route('brands.modal.create'));
    modal.show();
    hookSubmit();
  });

  // Editar
  tbody.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-edit-brand');
    if (!btn) return;
    const id = btn.dataset.id;
    body.innerHTML = await fetchHtml(route('brands.modal.edit', id));
    modal.show();
    hookSubmit();
  });

  // Eliminar
  tbody.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-delete-brand');
    if (!btn) return;
    const id = btn.dataset.id;
    if (!confirm('¿Eliminar marca?')) return;

    const r = await fetch(route('brands.destroy', id), {
      method: 'POST',
      headers: {'X-CSRF-TOKEN': csrf, 'X-Requested-With':'XMLHttpRequest'},
      body: new URLSearchParams({'_method':'DELETE'})
    });
    const j = await r.json();
    document.getElementById(`row-brand-${j.id}`)?.remove();
  });

  // Enviar
  function hookSubmit(){
    const form = body.querySelector('#brandForm');
    if (!form) return;

    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();

      body.querySelectorAll('.is-invalid').forEach(i => i.classList.remove('is-invalid'));
      body.querySelectorAll('[data-error]').forEach(e => e.textContent = '');

      const formData = new FormData(form);
      const r = await fetch(form.action, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest'},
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
      const existing = document.getElementById(`row-brand-${j.id}`);
      if (existing) {
        existing.outerHTML = j.row;
      } else {
        tbody.insertAdjacentHTML('afterbegin', j.row);
      }
      modal.hide();
    });
  }
  function route(name, param){
    const map = {
      'brands.modal.create': '/brands/modal/create',
      'brands.modal.edit':   (id)=> `/brands/modal/${id}/edit`,
      'brands.store':        '/brands',
      'brands.update':       (id)=> `/brands/${id}`,
      'brands.destroy':      (id)=> `/brands/${id}`,
    };
    const v = map[name];
    return (typeof v === 'function') ? v(param) : v;
  }
})();
