 <?php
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
 * POSTデータの取得
 -----------------------------------------------------------------*/

 if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // データ取得
  $name = isset($_POST['name']) ? trim($_POST['name']) : '';
  $email = isset($_POST['email']) ? trim($_POST['email']) : '';
  $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
  $message = isset($_POST['message']) ? trim($_POST['message']) : '';

  /*---------------------------------------------------
   * バリデーション
   ---------------------------------------------------*/

  // お名前バリデーション
   if (empty($name)) {
    $errors[] = 'お名前を入力してください';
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

  /*---------------------------------------------------
   * メール本文
   ---------------------------------------------------*/
 
  if (empty($errors)) {
   // メール本文作成
   $currentDateTime = date('Y年m月d日 H:i:s');
   $mailBody = <<< BODY
お問い合わせがありました。

==========================================

お名前: {$name}
メールアドレス: {$email}
件名: {$subject}

【お問い合わせ内容】
{$message}

==========================================

送信日時: {$currentDateTime}
 
   BODY;
 
   
   // メールヘッダー作成
   $headers = <<< HEADERS
From: {$formEmail}
Reply-To: {$email}
Content-Type: text/plain; charset=UTF-8
   HEADERS;
 
   // メール送信
   $mailSent = mb_send_mail($adminEmail, $subject, $mailBody, $headers);
 
   if ($mailSent) {
     $successMessage = 'お問い合わせありがとうございました。<br>送信が完了しました。';
   } else {
     $errors[] = 'メール送信に失敗しました。しばらく経ってから再度お試しください。';
   }
  }
 }


?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>送信結果</title>
  <style>

  </style>
</head>
<body>
  <?php if (isset($successMessage)): ?>
    <div class="success">
      <?php echo $successMessage; ?>
    </div>
    <p><a href="form.html">フォームに戻る</a></p>
  <?php elseif (!empty($errors)): ?>
    <div class="error">
      <strong>エラーがあります</strong>
      <ul>
        <?php foreach ($errors as $error): ?>
          <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <p><a href="javascript:history.back()">前のページに戻る</a></p>
  <?php else: ?>
    <p>不正なアクセスです。</p>
    <p><a href="form.html">フォームに戻る</a></p>
  <?php endif; ?>
</body>
</html>