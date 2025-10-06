<?php
  session_start();

  // CSRFトークン作成
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  $token = $_SESSION['csrf_token'];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>自作mail.php</title>
</head>
<body>
  <h1>お問い合わせフォーム</h1>

  <form action="mail.php" method="POST">
    <!-- SCRFトークン -->
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">
    
    <div class="form-group">
      <label for="name">氏名<span class="required">※</span></label>
      <input type="text" id="name" name="name" required>
    </div>

    <div class="form-group">
      <label for="email">メールアドレス<span class="required">※</span></label>
      <input type="text" id="email" name="email" required>
    </div>

    <div class="form-group">
      <label for="subject">件名<span class="required">※</span></label>
      <input type="text" id="subject" name="subject" required>
    </div>

    <div class="form-group">
        <label for="message">お問い合わせ内容 <span class="required">*</span></label>
        <textarea id="message" name="message" required></textarea>
    </div>

    <button type="submit">送信する</button>
  </form>
</body>
</html>