(function () {
  var form = document.getElementById('orderForm');
  var qty = document.getElementById('qty');
  var total = document.getElementById('total');
  var msg = document.getElementById('msg');
  var price = Number(total.dataset.price);

  function clamp() {
    var n = parseInt(qty.value, 10);
    if (isNaN(n) || n < 1) n = 1;
    if (n > 50) n = 50;
    return n;
  }
  function update() {
    total.textContent = '₱' + (clamp() * price).toLocaleString('en-PH');
  }

  document.getElementById('minus').addEventListener('click', function () {
    qty.value = Math.max(1, clamp() - 1); update();
  });
  document.getElementById('plus').addEventListener('click', function () {
    qty.value = Math.min(50, clamp() + 1); update();
  });
  qty.addEventListener('input', update);
  qty.addEventListener('blur', function () { qty.value = clamp(); update(); });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    msg.className = '';
    var bad = false;
    ['name', 'contact'].forEach(function (n) {
      var f = form.elements[n];
      var empty = f.value.trim() === '';
      f.setAttribute('aria-invalid', empty ? 'true' : 'false');
      if (empty) bad = true;
    });
    if (bad) {
      msg.className = 'err';
      msg.textContent = 'Please fill in your name and a phone number or email.';
      return;
    }
    qty.value = clamp();
    var btn = form.querySelector('button[type="submit"]');
    btn.disabled = true;
    msg.textContent = 'Sending…';

    fetch('index.php', { method: 'POST', body: new FormData(form) })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        msg.className = data.ok ? 'ok' : 'err';
        msg.textContent = data.message;
        if (data.ok) { form.reset(); qty.value = 1; update(); }
      })
      .catch(function () {
        msg.className = 'err';
        msg.textContent = 'Could not reach the server. Make sure the site is running on a PHP server.';
      })
      .finally(function () { btn.disabled = false; });
  });
})();
