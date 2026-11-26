function pokazBlad(pole, tekst) {
  pole.classList.add('is-invalid');
  let msg = pole.parentNode.querySelector('.blad-js');
  if (!msg) {
    msg = document.createElement('div');
    msg.className = 'blad-js';
    pole.insertAdjacentElement('afterend', msg);
  }
  msg.textContent = tekst;
}
function czysc(form) {
  form.querySelectorAll('.is-invalid').forEach(function (p) { p.classList.remove('is-invalid'); });
  form.querySelectorAll('.blad-js').forEach(function (m) { m.remove(); });
}
function podepnij(id, reguly) {
  const form = document.getElementById(id);
  if (!form) return;
  form.addEventListener('submit', function (e) {
    czysc(form);
    let ok = true;
    reguly(form).forEach(function (r) {
      if (!r.warunek) { pokazBlad(r.pole, r.tekst); ok = false; }
    });
    if (!ok) {
      e.preventDefault();
      const pierwszy = form.querySelector('.is-invalid');
      if (pierwszy) pierwszy.focus();
    }
  });
}
const f = function (form, nazwa) { return form.elements[nazwa]; };

podepnij('form-rejestracja', function (form) {
  return [
    { pole: f(form, 'imie'), warunek: f(form, 'imie').value.trim().length >= 2, tekst: 'Imię musi mieć min. 2 znaki.' },
    { pole: f(form, 'email'), warunek: /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f(form, 'email').value), tekst: 'Podaj poprawny e-mail.' },
    { pole: f(form, 'telefon'), warunek: /^[0-9 +]{9,15}$/.test(f(form, 'telefon').value), tekst: 'Podaj poprawny numer telefonu (9-15 cyfr).' },
    { pole: f(form, 'haslo'), warunek: f(form, 'haslo').value.length >= 6, tekst: 'Hasło min. 6 znaków.' },
    { pole: f(form, 'haslo2'), warunek: f(form, 'haslo2').value === f(form, 'haslo').value, tekst: 'Hasła nie są takie same.' }
  ];
});

podepnij('form-logowanie', function (form) {
  return [
    { pole: f(form, 'email'), warunek: f(form, 'email').value.trim() !== '', tekst: 'Podaj e-mail.' },
    { pole: f(form, 'haslo'), warunek: f(form, 'haslo').value !== '', tekst: 'Podaj hasło.' }
  ];
});

podepnij('form-auto', function (form) {
  const rok = parseInt(f(form, 'rok').value, 10);
  const plik = f(form, 'zdjecie').files[0];
  return [
    { pole: f(form, 'marka_id'), warunek: f(form, 'marka_id').value !== '', tekst: 'Wybierz markę.' },
    { pole: f(form, 'model'), warunek: f(form, 'model').value.trim() !== '', tekst: 'Podaj model.' },
    { pole: f(form, 'rok'), warunek: rok >= 1980 && rok <= new Date().getFullYear() + 1, tekst: 'Podaj rok od 1980.' },
    { pole: f(form, 'przebieg'), warunek: f(form, 'przebieg').value !== '' && +f(form, 'przebieg').value >= 0, tekst: 'Podaj przebieg.' },
    { pole: f(form, 'cena'), warunek: +f(form, 'cena').value > 0, tekst: 'Cena musi być większa od zera.' },
    { pole: f(form, 'zdjecie'), warunek: !plik || plik.size <= 3 * 1024 * 1024, tekst: 'Zdjęcie max 3 MB.' }
  ];
});

const numer = document.getElementById('numer');
if (numer) numer.addEventListener('input', function () {
  this.value = this.value.replace(/\D/g, '').slice(0, 16).replace(/(.{4})/g, '$1 ').trim();
});
const waznosc = document.getElementById('waznosc');
if (waznosc) waznosc.addEventListener('input', function () {
  let v = this.value.replace(/\D/g, '').slice(0, 4);
  if (v.length > 2) v = v.slice(0, 2) + '/' + v.slice(2);
  this.value = v;
});
podepnij('form-platnosc', function (form) {
  return [
    { pole: f(form, 'wlasciciel'), warunek: f(form, 'wlasciciel').value.trim().length >= 3, tekst: 'Podaj właściciela karty.' },
    { pole: f(form, 'numer'), warunek: f(form, 'numer').value.replace(/\s/g, '').length === 16, tekst: 'Numer karty ma 16 cyfr.' },
    { pole: f(form, 'waznosc'), warunek: /^(0[1-9]|1[0-2])\/\d{2}$/.test(f(form, 'waznosc').value), tekst: 'Format MM/RR.' },
    { pole: f(form, 'cvv'), warunek: /^\d{3}$/.test(f(form, 'cvv').value), tekst: 'CVV: 3 cyfry.' }
  ];
});

const inputZdj = document.getElementById('zdjecie');
if (inputZdj) inputZdj.addEventListener('change', function () {
  const img = document.getElementById('podglad');
  if (this.files[0]) { img.src = URL.createObjectURL(this.files[0]); img.classList.remove('d-none'); }
});
