 <?php
  // セッション開始
  session_start();

 // 文字コード設定
 mb_internal_encoding('UTF-8');
 mb_language('ja');

/*-----------------------------------------------------------------
 * 設定項目
 -----------------------------------------------------------------*/

$adminEmail = 'your-email@example.com';  // 管理者のメールアドレス
$formEmail = 'noreply@example.com';      // 送信元のメールアドレス


 /*-----------------------------------------------------------------
  * エラー格納配列
  -----------------------------------------------------------------*/

$errors = [];


/*-----------------------------------------------------------------
 * セキュリティ関数
 -----------------------------------------------------------------*/

/**
 * メールヘッダーインジェクション対策
 * 改行コードを除去する関数
 */
function sanitizeHeader($str) {
  return str_replace(["\r", "\n"], '', $str);
}

/**
 * CSRFトークンチェック
 */
function validateCsrfToken() {
  if (empty($_SESSION['csrf_token']) || empty($_POST['csrf_token'])) {
    return false;
  }
  if ($_SESSION['csrf_token'] !== $_POST['csrf_token']) {
    return false;
  }
  return true;
}


/*-----------------------------------------------------------------
 * 処理分岐の判定
 -----------------------------------------------------------------*/

$mode = 'input'; // 入力画面がデフォルト

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // CSRFトークンチェック
  if (!validateCsrfToken()) {
    $errors[] = '不正なリクエストです。もう一度フォームからやり直してください。';
  }
  
  if (empty($errors)) {
    // データ取得
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // 氏名バリデーション
     if (empty($name)) {
      $errors[] = '氏名を入力してください';
     }
  
    // メールアドレスバリデーション
    if (empty($email)) {
      $errors[] = 'メールアドレスを入力してください';
    } else {
      // アドレス形式チェック
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'メールアドレスの形式が正しくありません';
      }
    }
  
    // 件名バリデーション
    if (empty($subject)) {
      $errors[] = '件名を入力してください';
    }
  
    // お問い合わせ内容バリデーション
    if (empty($message)) {
      $errors[] = 'お問い合わせ内容を入力してください';
    }

    // エラーがない場合の処理
    if (empty($errors)) {
      // 確認画面から送信ボタンが押された場合
      if (isset($_POST['action']) && $_POST['action'] === 'send') {
        $mode = 'send';
      } else {
        // 入力画面から確認ボタンが押された場合
        $mode = 'confirm';
      }
    }
  }
}


/*-----------------------------------------------------------------
 * メール送信処理('send'の場合)
 -----------------------------------------------------------------*/

if ($mode === 'send') {
  // メール本文作成
  $currentDateTime = date('Y年m月d日 H:i:s');
  
  // ヘッダインジェクション(改行コード除去)対策
  $safeEmail = sanitizeHeader($email);
  $safeSubject = sanitizeHeader($subject);
  
  $mailBody = <<< BODY
お問い合わせがありました。
  
==========================================
  
氏名: {$name}
メールアドレス: {$safeEmail}
件名: {$safeSubject}
  
【お問い合わせ内容】
{$message}
  
==========================================
  
送信日時: {$currentDateTime}
  
BODY;
  
    
    /*---------------------------------------------------
     * メールヘッダー作成
     ---------------------------------------------------*/
    $headers = <<< HEADERS
From: {$formEmail}
Reply-To: {$safeEmail}
Content-Type: text/plain; charset=UTF-8
HEADERS;
  
    // メール送信
    $mailSent = mb_send_mail($adminEmail, $safeSubject, $mailBody, $headers);
  
    if ($mailSent) {
      unset($_SESSION['csrf_token']);
      $mode = 'complete';
    } else {
      $errors[] = 'メール送信に失敗しました。しばらく経ってから再度お試しください。';
      $mode = 'confirm';
    }
}

?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $mode === 'confirm' ? '確認画面' : '送信結果'; ?></title>
  <style>

  </style>
</head>
<body>
  <?php if (!empty($errors)): ?>
    <!-- エラー表示 -->
    <div class="error">

      <strong>エラーがあります</strong>
      <ul>
        <?php foreach ($errors as $error): ?>
          <li>
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
          </li>
        <?php endforeach; ?>
      </ul>

    </div>
    <p><a href="form.php">フォームに戻る</a></p>

  <?php elseif ($mode === 'confirm'): ?>
    <!-- 確認画面 -->
    <h2>入力内容の確認</h2>
    <p>以下の内容で送信します。よろしければ「送信する」ボタンを押してください。</p>

    <table class="confirm-table">
      <tr>
        <th>氏名</th>
        <td><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
      </tr>
      <tr>
        <th>メールアドレス</th>
        <td><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td>
      </tr>
      <tr>
        <th>件名</th>
        <td><?php echo htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'); ?></td>
      </tr>
      <tr>
        <th>問い合わせ内容</th>
        <td><?php echo nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')); ?></td>
      </tr>
    </table>

    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_POST['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="subject" value="<?php echo htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="message" value="<?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>">
      <input type="hidden" name="action" value="send">

      <div class="button-group">
        <button type="submit" class="btn-submit">送信する</button>
        <button type="button" class="btn-back" onclick="history.back()">戻る</button>
      </div>
    </form>

  <?php elseif ($mode === 'complete'): ?>
    <!-- 完了画面 -->
    <div class="success">
      <strong>送信完了</strong>
      <p>お問い合わせありがとうございました。<br>送信が完了しました。</p>
    </div>
    <p><a href="form.php">フォームに戻る</a></p>
  <?php endif; ?>
</body>
</html>