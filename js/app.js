const filters = document.getElementById('filters');
if (filters) {
  function filterItems() {
    const query = document.getElementById('search').value.trim().toLowerCase();
    let count = 0;
    for (const card of document.querySelectorAll('[data-title]')) {
      card.hidden = !card.dataset.title.toLowerCase().includes(query) ||
        [...filters.querySelectorAll('select')].some(select =>
          select.value && select.value !== card.dataset[select.id]);
      if (!card.hidden) count++;
    }
    document.getElementById('empty').hidden = count > 0;
  }
  filters.addEventListener('input', filterItems);
  filterItems();
}

const method = document.getElementById('method');
if (method) {
  function updatePhone() {
    document.getElementById('phone').required = method.value === 'Phone';
  }
  method.addEventListener('change', updatePhone);
  updatePhone();
}

const photo = document.getElementById('photo');
if (photo) {
  const preview = document.getElementById('preview');
  const clear = document.getElementById('clear');
  photo.addEventListener('change', () => {
    if (preview.src) URL.revokeObjectURL(preview.src);
    preview.hidden = clear.hidden = !photo.files.length;
    if (photo.files.length) preview.src = URL.createObjectURL(photo.files[0]);
  });
  clear.onclick = () => {
    photo.value = '';
    photo.dispatchEvent(new Event('change'));
  };
}
