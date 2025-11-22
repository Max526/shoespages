<?php
// contact.php

// 設定收件人
$to = "s2016105@gmail.com";  // ← 換成你的信箱

// 從表單取得資料並做簡單防呆
$name    = isset($_POST["name"])    ? trim($_POST["name"])    : "";
$phone   = isset($_POST["phone"])   ? trim($_POST["phone"])   : "";
$email   = isset($_POST["email"])   ? trim($_POST["email"])   : "";
$message = isset($_POST["message"]) ? trim($_POST["message"]) : "";

if ($name === "" || $phone === "" || $email === "" || $message === "") {
    die("欄位未填寫完整，請返回重新填寫。");
}

// 信件主旨
$subject = "【弘盛皮鞋線上詢價】來自：$name";

// 信件內容
$body  = "姓名 / 公司名稱：$name\n";
$body .= "聯絡電話：$phone\n";
$body .= "Email：$email\n";
$body .= "--------------------------\n";
$body .= "需求內容：\n$message\n";
$body .= "\n--- 這封信是由網站表單自動寄出 ---\n";

// 信件標頭（From / Reply-To）
$headers  = "From: HS HUNG SHENG <no-reply@yourdomain.com>\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// 寄信
if (mail($to, $subject, $body, $headers)) {
    // 寄信成功後顯示簡單訊息，也可以改成導回首頁
    echo "<h2>已成功送出詢價，感謝您的來信。</h2>";
    echo "<p>我們會於上班時間儘快與您聯繫。</p>";
} else {
    echo "<h2>抱歉，送出時發生錯誤。</h2>";
    echo "<p>請稍後再試，或改用電話與我們聯繫。</p>";
}
?>
