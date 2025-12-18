<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

// Basic validations
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    exit('কোনো ফাইল পাওয়া যায়নি অথবা আপলোডে সমস্যা হয়েছে।');
}

if ($_FILES['file']['size'] > 10 * 1024 * 1024) { // 10MB
    http_response_code(413);
    exit('ফাইলটি 10MB এর বেশি।');
}

// Optional: allowlist MIME types (uncomment to enforce)
// $allowed = ['application/pdf','image/png','image/jpeg','application/zip'];
// $type = mime_content_type($_FILES['file']['tmp_name']);
// if (!in_array($type, $allowed)) {
//     http_response_code(415);
//     exit('এই ফাইল টাইপ অনুমোদিত নয়।');
// }

$fileTmp  = $_FILES['file']['tmp_name'];
$fileName = $_FILES['file']['name'];

$mail = new PHPMailer(true);

try {
    // SMTP config (Gmail)
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'kamrul.mts25@gmail.com';    // এখানে তোমার Gmail দিন
    $mail->Password   = 'kftf jgin onzm nffc';      // App Password ব্যবহার করুন
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Sender & Recipient
    $mail->setFrom('yourgmail@gmail.com', 'Carrer Uploader');
    $mail->addAddress('kamrul.mts25@gmail.com', 'Kamrul');

    // Attachment
    $mail->addAttachment($fileTmp, $fileName);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'New file upload via Carrer';
    $mail->Body    = 'একটি নতুন ফাইল আপলোড করা হয়েছে এবং ইমেইলে সংযুক্ত করা হলো।';

    $mail->send();

    echo 'ফাইল সফলভাবে ইমেইলে পাঠানো হয়েছে।';
} catch (Exception $e) {
    http_response_code(500);
    echo 'ইমেইল পাঠাতে সমস্যা হয়েছে: ' . $mail->ErrorInfo;
}