const modal = document.getElementById('modalUsun');
document.querySelectorAll('.btn-usun').forEach(function (b) {
  b.addEventListener('click', function () {
    document.getElementById('usun-id').value = b.dataset.id;
    document.getElementById('usun-nazwa').textContent = b.dataset.nazwa;
    new bootstrap.Modal(modal).show();
  });
});
if (location.hash === '#zakupy') {
  bootstrap.Tab.getOrCreateInstance(document.getElementById('zakupy-tab')).show();
}
