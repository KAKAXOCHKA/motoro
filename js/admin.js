const modalAkcja = document.getElementById('modalAkcja');
document.querySelectorAll('.btn-akcja').forEach(function (b) {
  b.addEventListener('click', function () {
    document.getElementById('akcja-nazwa').value = b.dataset.akcja;
    document.getElementById('akcja-id').value = b.dataset.id;
    document.getElementById('akcja-tekst').textContent = b.dataset.tekst;
    new bootstrap.Modal(modalAkcja).show();
  });
});
