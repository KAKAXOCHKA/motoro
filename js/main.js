document.querySelectorAll('.fav-btn').forEach(function (btn) {
  btn.addEventListener('click', function () {
    const token = document.querySelector('meta[name="csrf"]').content;
    const dane = new URLSearchParams({ id: btn.dataset.id, csrf: token });

    fetch('ulubione_toggle.php', { method: 'POST', body: dane })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.ok) return;
        btn.classList.toggle('active', res.ulubione);
        btn.querySelector('i').className = 'bi ' + (res.ulubione ? 'bi-heart-fill' : 'bi-heart');
        if (!res.ulubione && location.pathname.endsWith('ulubione.php')) {
          btn.closest('.col-sm-6').remove();
        }
      })
      .catch(function () { alert('Coś poszło nie tak, spróbuj ponownie.'); });
  });
});

document.querySelectorAll('.pokaz-numer').forEach(function (btn) {
  btn.addEventListener('click', function () {
    const el = document.querySelector('.numer-tel');
    el.textContent = el.dataset.numer;
    btn.outerHTML = '<a class="btn btn-sm btn-accent" href="tel:' + el.dataset.numer.replace(/[^0-9+]/g, '') + '"><i class="bi bi-telephone"></i> Zadzwoń</a>';
  });
});
