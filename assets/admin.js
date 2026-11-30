// Rasmni yuklashdan oldin brauzerning o'zida kichraytirish (WebP)
(function () {
  function kb(n) { return n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.round(n / 1024) + ' KB'; }
  document.querySelectorAll('input[type=file][data-max]').forEach(function (inp) {
    var info = document.createElement('div');
    info.className = 'hint';
    inp.parentNode.insertBefore(info, inp.nextSibling);
    inp.addEventListener('change', function () {
      var f = inp.files[0];
      if (!f || !/^image\/(png|jpeg|webp)$/.test(f.type)) return;
      info.textContent = '⏳ Rasm kichraytirilmoqda...';
      var img = new Image(), url = URL.createObjectURL(f);
      img.onload = function () {
        var max = +inp.dataset.max || 1000, k = Math.min(1, max / Math.max(img.width, img.height));
        var w = Math.round(img.width * k), h = Math.round(img.height * k);
        var c = document.createElement('canvas'); c.width = w; c.height = h;
        c.getContext('2d').drawImage(img, 0, 0, w, h);
        URL.revokeObjectURL(url);
        c.toBlob(function (b) {
          if (!b || b.type !== 'image/webp' || b.size >= f.size) { info.textContent = 'Rasm oʻz holicha yuklanadi (' + kb(f.size) + ')'; return; }
          try {
            var nf = new File([b], f.name.replace(/\.\w+$/, '') + '.webp', { type: 'image/webp' });
            var dt = new DataTransfer(); dt.items.add(nf); inp.files = dt.files;
            info.textContent = '✅ Rasm kichraytirildi: ' + kb(f.size) + ' → ' + kb(b.size) + ' (' + w + '×' + h + ')';
          } catch (e) { info.textContent = 'Rasm oʻz holicha yuklanadi (' + kb(f.size) + ')'; }
        }, 'image/webp', 0.82);
      };
      img.onerror = function () { URL.revokeObjectURL(url); info.textContent = ''; };
      img.src = url;
    });
  });
})();
