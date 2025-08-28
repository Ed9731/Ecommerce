(() => {
  const root = document.getElementById('productsPage');
  if (!root) return;

  const BASE = root.dataset.productsBase;
  const csrf = root.dataset.csrf;
  const money = n => `S/ ${Number(n).toFixed(2)}`;

  const clearErrors = (form) => {
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback').forEach(el => { el.textContent = ''; });
  };

  const applyErrors = (form, errors) => {
    Object.entries(errors).forEach(([name, msgs]) => {
      const field = form.querySelector(`[name="${name}"]`);
      if (!field) return;
      field.classList.add('is-invalid');
      const fb = field.closest('.mb-3, .mb-4')?.querySelector('.invalid-feedback');
      if (fb) fb.textContent = Array.isArray(msgs) ? msgs[0] : msgs;
    });
  };

  const closeModal = (id) => {
    const el = document.getElementById(id);
    const modal = bootstrap.Modal.getOrCreateInstance(el);
    modal.hide();
  };

  const alertBox = (msg, type = 'success') => {
    const box = document.createElement('div');
    box.className = `alert alert-${type} alert-dismissible fade show shadow-sm position-fixed top-0 start-50 translate-middle-x mt-3`;
    box.style.zIndex = 2000;
    box.innerHTML = `${msg}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    document.body.appendChild(box);
    setTimeout(() => {
      const alert = bootstrap.Alert.getOrCreateInstance(box);
      alert.close();
    }, 2500);
  };

  const renderRowHTML = (p) => {
    return `
      <tr id="row-${p.id}">
        <td>${p.id}</td>
        <td class="fw-semibold">${p.name}</td>
        <td>${(p.description ?? '').length > 40 ? p.description.slice(0, 40) + '...' : (p.description ?? '')}</td>
        <td><span class="badge bg-info text-dark">${money(p.price)}</span></td>
        <td><span class="badge rounded-pill bg-primary px-3 py-2">${p.category.name}</span></td>
        <td><span class="badge rounded-pill bg-dark px-3 py-2">${p.brand.name}</span></td>
        <td class="text-center">
          <a href="#" class="btn btn-sm btn-warning me-1 shadow-sm btn-edit"
             data-bs-toggle="modal" data-bs-target="#modalEdit"
             data-id="${p.id}"
             data-name="${p.name ?? ''}"
             data-description="${p.description ?? ''}"
             data-price="${p.price ?? ''}"
             data-category="${p.category.id}"
             data-brand="${p.brand.id}">
            <i class="bi bi-pencil-square"></i>
          </a>
          <button class="btn btn-sm btn-danger shadow-sm btn-delete" data-id="${p.id}">
            <i class="bi bi-trash"></i>
          </button>
        </td>
      </tr>
    `;
  };

  const rebindRowButtons = () => {
    document.querySelectorAll('.btn-edit').forEach(btn => {
      btn.onclick = () => {
        const form = document.getElementById('formEdit');
        form.action = `${BASE}/${btn.dataset.id}`;
        form.querySelector('[name="name"]').value = btn.dataset.name ?? '';
        form.querySelector('[name="description"]').value = btn.dataset.description ?? '';
        form.querySelector('[name="price"]').value = btn.dataset.price ?? '';
        form.querySelector('[name="category_id"]').value = btn.dataset.category ?? '';
        form.querySelector('[name="brand_id"]').value = btn.dataset.brand ?? '';
        clearErrors(form);
      };
    });

    document.querySelectorAll('.btn-delete').forEach(btn => {
      btn.onclick = async () => {
        if (!confirm('¿Seguro de eliminar este producto?')) return;
        const id = btn.dataset.id;
        const url = `${BASE}/${id}`;

        const fd = new FormData();
        fd.append('_method', 'DELETE');
        fd.append('_token', csrf);

        const res = await fetch(url, {
          method: 'POST',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
          body: fd
        });

        if (res.ok) {
          document.getElementById(`row-${id}`)?.remove();
          alertBox('Producto eliminado.');
        } else {
          alertBox('No se pudo eliminar.', 'danger');
        }
      };
    });
  };

  rebindRowButtons();

  // Crear
  const formCreate = document.getElementById('formCreate');
  if (formCreate) {
    formCreate.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearErrors(formCreate);

      const url = formCreate.action;
      const fd = new FormData(formCreate);

      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: fd
      });

      if (res.status === 201) {
        const data = await res.json();
        const tbody = document.getElementById('productsTbody');
        tbody.insertAdjacentHTML('afterbegin', renderRowHTML(data.product));
        closeModal('modalCreate');
        formCreate.reset();
        alertBox(data.message || 'Creado correctamente.');
        rebindRowButtons();
      } else if (res.status === 422) {
        const { errors } = await res.json();
        applyErrors(formCreate, errors);
      } else {
        alertBox('Error al crear.', 'danger');
      }
    });
  }

  // Editar
  const formEdit = document.getElementById('formEdit');
  if (formEdit) {
    formEdit.addEventListener('submit', async (e) => {
      e.preventDefault();
      clearErrors(formEdit);

      const url = formEdit.action;
      const fd = new FormData(formEdit);

      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: fd
      });

      if (res.ok) {
        const data = await res.json();
        const row = document.getElementById(`row-${data.product.id}`);
        if (row) {
          row.outerHTML = renderRowHTML(data.product);
          rebindRowButtons();
        }
        closeModal('modalEdit');
        alertBox(data.message || 'Actualizado correctamente.');
      } else if (res.status === 422) {
        const { errors } = await res.json();
        applyErrors(formEdit, errors);
      } else {
        alertBox('Error al actualizar.', 'danger');
      }
    });
  }
})();
