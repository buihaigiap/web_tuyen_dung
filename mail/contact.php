<?php
require_once '../config/config.php'; // Bao gồm cấu hình cơ sở dữ liệu

if(empty($_POST['name']) || empty($_POST['subject']) || empty($_POST['message']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
  http_response_code(500);
  exit();
}

$name = strip_tags(htmlspecialchars($_POST['name']));
$email = strip_tags(htmlspecialchars($_POST['email']));
$m_subject = strip_tags(htmlspecialchars($_POST['subject']));
$message = strip_tags(htmlspecialchars($_POST['message']));

// Lưu vào cơ sở dữ liệu
$stmt = $conn->prepare("INSERT INTO lien_hes (ten, email, tieu_de, noi_dung) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $m_subject, $message);
if (!$stmt->execute()) {
    http_response_code(500);
    exit();
}
$stmt->close();

$to = "info@example.com"; // Thay đổi email này thành email của bạn //
$subject = "$m_subject:  $name";
$body = "Bạn đã nhận được một tin nhắn mới từ biểu mẫu liên hệ của website.\n\n"."Dưới đây là chi tiết:\n\nTên: $name\n\n\nEmail: $email\n\nTiêu đề: $m_subject\n\nTin nhắn: $message";
$header = "From: $email";
$header .= "Reply-To: $email";	

if(!mail($to, $subject, $body, $header))
  http_response_code(500);
?>
