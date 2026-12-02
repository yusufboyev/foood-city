<?php
// config/db.php - ma'lumotlar data/store.php faylida saqlanadi (drayver kerak emas).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('STORE_FILE', __DIR__ . '/../data/store.php');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('STORE_GUARD', "<?php http_response_code(404); exit; ?>\n"); // fayl brauzerda ochilmasin

// ===== Sayt ma'lumotlari (admin → Sozlamalar orqali o'zgartiriladi) =====
$__site = [];
if (is_file(STORE_FILE)) {
    $__raw = (string)file_get_contents(STORE_FILE);
    $__data = json_decode(substr($__raw, strlen(STORE_GUARD)), true);
    if (is_array($__data) && isset($__data['settings']['site']) && is_array($__data['settings']['site'])) {
        $__site = $__data['settings']['site'];
    }
}
define('SHOP_NAME', $__site['name'] ?? 'FOOOD CITY');
define('SHOP_PHONE', $__site['phone'] ?? '+998 94 671-90-09');
define('SHOP_PHONE2', $__site['phone2'] ?? '+998 95 672-90-09');
define('SHOP_ADDRESS', $__site['address'] ?? 'Xorazm, Xonqa, Uch paxta');
define('SHOP_HOURS', $__site['hours'] ?? 'Har kuni 09:00 – 01:00');
define('SHOP_INSTAGRAM', $__site['instagram'] ?? 'https://www.instagram.com/fooodcity_official');
define('SHOP_MAP', $__site['map'] ?? 'https://g.co/kgs/G2Lr1yE');
define('SHOP_SLOGAN', $__site['slogan'] ?? 'biz bilan o‘zgacha ta’mni his qilasiz');
unset($__site, $__raw, $__data);

// ===== Ma'lumotlar ombori =====
function store_default(): array
{
    $s = [
        ['Smash Burger Klassik', 'Ikki dona goʻsht kotleti, cheddar, pomidor, salat, maxfiy sous', 45000, 'Burger'],
        ['Double Cheese Smash', 'Qoʻsh goʻsht, eritilgan cheddar, karamelizatsiyalangan piyoz', 62000, 'Burger'],
        ['Chicken Smash', 'Qovurilgan tovuq filesi, mayonez, bodring, kunjutli non', 38000, 'Burger'],
        ['Kartoshka Fri', 'Oltin rangda, crispy kartoshka', 18000, 'Garnir'],
        ['Kola 0,5 l', 'Sovutilgan ichimlik', 12000, 'Ichimlik'],
    ];
    $products = [];
    foreach ($s as $i => $x) {
        $products[] = [
            'id' => $i + 1,
            'name' => $x[0],
            'description' => $x[1],
            'price' => $x[2],
            'category' => $x[3],
            'image' => '',
            'is_active' => 1
        ];
    }
    return [
        'next_id' => count($products) + 1,
        'products' => $products,
        // Dastlabki admin: login = admin, parol = admin123
        'admins' => [['username' => 'admin', 'password_hash' => password_hash('admin1234', PASSWORD_DEFAULT)]],
    ];
}

function store_save(array $data): void
{
    $dir = dirname(STORE_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if (@file_put_contents(STORE_FILE, STORE_GUARD . $json, LOCK_EX) === false) {
        http_response_code(500);
        exit('data/ papkasiga yozib boʻlmadi. Papkaga yozish huquqini bering.');
    }
}

function store_load(): array
{
    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0777, true);
    }
    if (!is_file(STORE_FILE)) {
        $d = store_default();
        store_save($d);
        return $d;
    }
    $raw = (string)file_get_contents(STORE_FILE);
    $data = json_decode(substr($raw, strlen(STORE_GUARD)), true);
    if (!is_array($data) || !isset($data['products'], $data['admins'])) {
        http_response_code(500);
        exit('data/store.php buzilgan. Faylni oʻchirsangiz, sayt qaytadan yaratadi.');
    }
    return $data;
}

function products_all(bool $onlyActive = false): array
{
    $list = store_load()['products'];
    if ($onlyActive) {
        $list = array_values(array_filter($list, function ($p) {
            return !empty($p['is_active']);
        }));
        $rank = ['Burger' => 0, 'Setlar' => 1, 'Garnir' => 2, 'Ichimliklar' => 3, 'Ichimlik' => 3, 'suv' => 3, 'Desert' => 4, 'Pitsa' => 5];
        usort($list, function ($a, $b) use ($rank) {
            $ra = $rank[$a['category']] ?? 99;
            $rb = $rank[$b['category']] ?? 99;
            return [$ra, $a['name']] <=> [$rb, $b['name']];
        });
    } else {
        usort($list, function ($a, $b) {
            return $b['id'] <=> $a['id'];
        });
    }
    return $list;
}

function product_get(int $id): ?array
{
    foreach (store_load()['products'] as $p) {
        if ((int)$p['id'] === $id) {
            return $p;
        }
    }
    return null;
}

function product_save(array $row, int $id = 0): int
{
    $data = store_load();
    if ($id > 0) {
        foreach ($data['products'] as $i => $p) {
            if ((int)$p['id'] === $id) {
                $data['products'][$i] = array_merge($p, $row, ['id' => $id]);
            }
        }
    } else {
        $id = (int)$data['next_id'];
        $data['next_id'] = $id + 1;
        $data['products'][] = array_merge($row, ['id' => $id]);
    }
    store_save($data);
    return $id;
}

function product_delete(int $id): void
{
    $data = store_load();
    $data['products'] = array_values(array_filter($data['products'], function ($p) use ($id) {
        return (int)$p['id'] !== $id;
    }));
    store_save($data);
}

function admin_find(string $username): ?array
{
    foreach (store_load()['admins'] as $a) {
        if ($a['username'] === $username) {
            return $a;
        }
    }
    return null;
}

function admin_set_password(string $username, string $new): void
{
    $data = store_load();
    foreach ($data['admins'] as $i => $a) {
        if ($a['username'] === $username) {
            $data['admins'][$i]['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
        }
    }
    store_save($data);
}

// ===== Yordamchi funksiyalar =====
function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function format_price($price): string
{
    return number_format((float)$price, 0, ',', ' ') . ' soʻm';
}

function short_text($text, int $len = 60): string
{
    $text = (string)$text;
    return str_len($text) > $len ? str_cut($text, $len - 3) . '...' : $text;
}

// ===== CSRF himoya =====
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        exit('Sessiya muddati tugadi. Sahifani yangilab, qayta urinib koʻring.');
    }
}

// ===== Rasm: yuklangan bo'lsa shu, bo'lmasa kategoriya bo'yicha standart rasm =====
function product_img(array $p, string $prefix = ''): string
{
    if (!empty($p['image']) && file_exists(UPLOAD_DIR . $p['image'])) {
        return $prefix . 'uploads/' . rawurlencode($p['image']);
    }
    $map = ['Garnir' => 'fries', 'Ichimlik' => 'drink', 'Ichimliklar' => 'drink', 'Setlar' => 'burger'];
    return $prefix . 'assets/img/' . ($map[$p['category'] ?? ''] ?? 'burger') . '.svg';
}

// ===== Savat va buyurtmalar =====
function cart_get(): array
{
    return $_SESSION['cart'] ?? [];
}
function cart_count(): int
{
    return (int)array_sum(cart_get());
}
function cart_lines(): array
{
    $lines = [];
    $total = 0;
    foreach (cart_get() as $id => $q) {
        $p = product_get((int)$id);
        if ($p && !empty($p['is_active']) && $q > 0) {
            $lines[] = ['p' => $p, 'qty' => (int)$q];
            $total += $p['price'] * $q;
        }
    }
    return [$lines, $total];
}
function orders_all(): array
{
    return array_reverse(store_load()['orders'] ?? []);
}
function order_add(array $order): int
{
    $d = store_load();
    $d['orders'] = $d['orders'] ?? [];
    $id = (int)($d['next_order_id'] ?? 1);
    $d['next_order_id'] = $id + 1;
    $order['id'] = $id;
    $d['orders'][] = $order;
    store_save($d);
    return $id;
}
function order_set_status(int $id, string $status): void
{
    $d = store_load();
    foreach (($d['orders'] ?? []) as $i => $o) {
        if ((int)$o['id'] === $id) {
            $d['orders'][$i]['status'] = $status;
        }
    }
    store_save($d);
}

// ===== Matn funksiyalari (mbstring yoqilmagan bo'lsa ham ishlaydi) =====
function str_len(string $s): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($s, 'UTF-8');
    }
    return (int)preg_match_all('/./us', $s);
}
function str_cut(string $s, int $len): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($s, 0, $len, 'UTF-8');
    }
    return preg_match('/^.{0,' . max(0, $len) . '}/us', $s, $m) ? $m[0] : '';
}

function orders_clear_done(): void
{
    $d = store_load();
    $d['orders'] = array_values(array_filter($d['orders'] ?? [], function ($o) {
        return ($o['status'] ?? 'new') !== 'done';
    }));
    store_save($d);
}

// ===== Sozlamalar (bosh sahifa rasmi) =====
function setting_get(string $key, $default = '')
{
    return store_load()['settings'][$key] ?? $default;
}
function setting_set(string $key, $value): void
{
    $d = store_load();
    $d['settings'] = $d['settings'] ?? [];
    $d['settings'][$key] = $value;
    store_save($d);
}
function hero_img(): string
{
    $f = (string)setting_get('hero_image', '');
    if ($f !== '' && file_exists(UPLOAD_DIR . $f)) {
        return 'uploads/' . rawurlencode($f);
    }
    if (file_exists(UPLOAD_DIR . 'hero.webp')) {
        return 'uploads/hero.webp';
    }
    return 'assets/img/burger.svg';
}

// ===== Do'kon holati: ochiq / yopiq (admin paneldan boshqariladi) =====
function shop_is_open(): bool
{
    return (string)setting_get('shop_open', '1') === '1';
}
function shop_set_open(bool $open): void
{
    setting_set('shop_open', $open ? '1' : '0');
}





// ===== Buyurtma jarayoni: yangi -> qabul qilindi -> yetkazildi -> o'chirish =====
function orders_new_count(): int
{
    $n = 0;
    foreach (store_load()['orders'] ?? [] as $o) {
        if (($o['status'] ?? 'new') === 'new') {
            $n++;
        }
    }
    return $n;
}
function order_remove(int $id): void
{
    $d = store_load();
    $d['orders'] = array_values(array_filter($d['orders'] ?? [], function ($o) use ($id) {
        return (int)$o['id'] !== $id;
    }));
    store_save($d);
}
