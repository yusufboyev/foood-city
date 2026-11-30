<?php
require_once __DIR__ . '/../config/db.php';
require_admin();
if (!function_exists('tg_request')) {
  function tg_request(string $method, array $params = []): array
  {
    $token = (string)setting_get('tg_token', '');
    if ($token === '') {
      return ['ok' => false, 'error' => 'Bot tokeni sozlanmagan'];
    }

    $context = stream_context_create([
      'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query($params),
        'timeout' => 15,
        'ignore_errors' => true,
      ],
    ]);
    $response = @file_get_contents('https://api.telegram.org/bot' . rawurlencode($token) . '/' . rawurlencode($method), false, $context);
    if ($response === false) {
      return ['ok' => false, 'error' => 'Telegram serveriga ulanib bo‘lmadi'];
    }

    $result = json_decode($response, true);
    if (!is_array($result)) {
      return ['ok' => false, 'error' => 'Telegramdan noto‘g‘ri javob olindi'];
    }
    if (empty($result['ok'])) {
      return ['ok' => false, 'error' => (string)($result['description'] ?? 'Telegram so‘rovni rad etdi')];
    }
    return $result;
  }
}
$errors = [];
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $act = $_POST['action'] ?? 'save';
  if ($act === 'disconnect') {
    setting_set('tg_token', '');
    setting_set('tg_chat', '');
    $msg = 'Telegram ajratildi';
  } elseif ($act === 'test') {
    $r = tg_request('sendMessage', ['chat_id' => (string)setting_get('tg_chat', ''), 'text' => '✅ Test xabar: ' . SHOP_NAME . ' buyurtmalari shu yerga keladi.']);
    if (!empty($r['ok'])) {
      $msg = 'Test xabar yuborildi. Telegramni tekshiring.';
    } else {
      $errors[] = $r['error'] ?? 'Xato';
    }
  } else {
    $token = trim((string)($_POST['token'] ?? ''));
    $user = strtolower(ltrim(trim((string)($_POST['username'] ?? '')), '@'));
    if ($token !== '') {
      setting_set('tg_token', $token);
      setting_set('tg_chat', '');
    }
    if ($user !== '') {
      setting_set('tg_username', $user);
    }
    if ((string)setting_get('tg_token', '') === '') {
      $errors[] = 'Bot tokenini kiriting';
    } else {
      $username = strtolower(ltrim((string)setting_get('tg_username', 'yusubov_13'), '@'));
      $updates = tg_request('getUpdates', ['limit' => 100]);
      $chat = '';
      $err = $updates['error'] ?? 'Botga Telegramda /start yuboring, so‘ng qayta urinib ko‘ring.';
      if (!empty($updates['ok']) && !empty($updates['result'])) {
        foreach (array_reverse($updates['result']) as $update) {
          $message = $update['message'] ?? $update['edited_message'] ?? null;
          $sender = strtolower((string)($message['from']['username'] ?? ''));
          if ($message && $sender === $username && isset($message['chat']['id'])) {
            $chat = (string)$message['chat']['id'];
            break;
          }
        }
        if ($chat === '') {
          $err = 'Botga Telegramda /start yuboring, so‘ng qayta urinib ko‘ring.';
        }
      }
      if ($chat) {
        setting_set('tg_chat', $chat);
        $r = tg_request('sendMessage', ['chat_id' => $chat, 'text' => '✅ Ulandi! Yangi buyurtmalar shu yerga keladi.']);
        $msg = !empty($r['ok']) ? 'Ulandi! Telegramga test xabar yuborildi.' : 'Ulandi, lekin xabar yuborilmadi: ' . ($r['error'] ?? '');
      } else {
        $errors[] = $err;
      }
    }
  }
}
$hasToken = (string)setting_get('tg_token', '') !== '';
$connected = $hasToken && (string)setting_get('tg_chat', '') !== '';
?>
<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Telegram bildirishnoma</title>
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="../assets/theme.css?v=2">
</head>

<body class="admin-body">
  <header class="admin-header">
    <div class="nav"><a href="dashboard.php" class="logo">FOOOD <span>ADMIN</span></a><a class="btn-logout" href="dashboard.php">← Orqaga</a></div>
  </header>
  <div class="admin-container">
    <form class="form-card" method="post" autocomplete="off">
      <h1>Telegram bildirishnoma</h1>
      <?php if ($errors): ?><div class="error-box"><?php foreach ($errors as $er): ?><div><?= e($er) ?></div><?php endforeach; ?></div><?php endif; ?>
      <?php if ($msg): ?><div class="flash"><?= e($msg) ?></div><?php endif; ?>
      <p class="hint" style="margin-bottom:14px">Holat: <b><?= $connected ? '✅ Ulangan (@' . e(setting_get('tg_username', 'yusubov_13')) . ')' : '❌ Ulanmagan' ?></b></p>
      <div class="hint" style="margin-bottom:16px;line-height:1.7">
        <b>Qanday ulanadi:</b><br>
        1. Telegramda <b>@BotFather</b> ga kiring, <b>/newbot</b> yozing, bot nomini bering va <b>tokenni</b> nusxalang.<br>
        2. Quyidagi akkauntdan yangi yaratilgan botingizga kirib <b>/start</b> bosing.<br>
        3. Tokenni pastga qo'ying va «Saqlash va ulash» ni bosing.
      </div>
      <?= csrf_field() ?>
      <div class="form-group"><label for="u">Xabar oluvchi Telegram username</label><input type="text" id="u" name="username" value="<?= e(setting_get('tg_username', 'yusubov_13')) ?>"></div>
      <div class="form-group"><label for="t">Bot tokeni <?= $hasToken ? '(saqlangan — o\'zgartirmoqchi bo\'lsangina yozing)' : '' ?></label><input type="password" id="t" name="token" placeholder="123456789:AA..."></div>
      <div class="form-actions">
        <button class="btn" type="submit" name="action" value="save">Saqlash va ulash</button>
        <?php if ($connected): ?>
          <button class="btn btn-outline" type="submit" name="action" value="test">Test xabar</button>
          <button class="btn btn-outline" type="submit" name="action" value="disconnect" onclick="return confirm('Telegramni ajratasizmi?')">Ajratish</button>
        <?php endif; ?>
      </div>
    </form>
  </div>
</body>

</html>