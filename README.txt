FOOOD CITY - PHP 3D sayt (full stack)
=====================================
Instagram profil: @fooodcity_official (qizil brend uslubi)

Baza va PHP kengaytmalar kerak emas. Ma'lumotlar data/store.php, rasmlar uploads/ papkasida.
Zaxira nusxa uchun shu ikki joyni saqlab qo'ying.

ISHGA TUSHIRISH:  papka ichida  php -S localhost:8000   ->  http://localhost:8000
Admin panel:      /admin/login.php   (login: admin, parol: admin1234)
Parolni admin paneldagi "Parol" tugmasi bilan almashtiring.

ADMIN PANELDA: mahsulotlar (rasm bilan), buyurtmalar (yangi -> qabul qilindi -> dastavkada -> yetkazildi -> o'chirish),
bosh sahifa rasmi, parol, Telegram bildirishnoma, statistika kartalari.
DO'KON HOLATI: dashboard'dagi "Do'koni YOPISH / OCHISH" tugmasi — yopiq bo'lsa saytda qizil e'lon chiqadi,
"Buyurtma berish" tugmalari bloklanadi va order.php/checkout.php ishlamaydi (menyu ko'rish mumkin).

SAHIFALAR: index.php (asosiy + jonli statistika), menu.php, stats.php (to'liq statistika: 7 kun diagrammasi,
holatlar, daromad), about.php, contact.php, order.php, checkout.php.
DIZAYN: assets/site.css + assets/app.js — logotipdagi qizil doira uslubida (yorug' Instagram uslubi).
Eski 3D fayllar (assets/css/world.css, assets/js/world.js, assets/vendor/) endi ishlatilmaydi.

SOZLAMALAR: telefonlar, manzil, ish vaqti, Instagram, mapa -> config/db.php (SHOP_...)
  SHOP_PHONE  = +998 94 671-90-09
  SHOP_PHONE2 = +998 95 672-90-09
  SHOP_HOURS  = 09:00 dan 01:00 gacha
  SHOP_ADDRESS= Xorazm, Xonqa, uch paxta

DIQQAT: data/store.php ichida test buyurtma (#13 "Aziz Test") qoldirilgan — admin paneldan o'chirib tashlang.

TALAB: PHP 7.4+. data/ va uploads/ papkalariga yozish huquqi kerak.
