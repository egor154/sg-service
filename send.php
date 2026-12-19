<?php
declare(strict_types=1);

// УКАЖИТЕ РЕАЛЬНЫЙ EMAIL ДЛЯ ПОЛУЧЕНИЯ ЗАЯВОК:
$recipient = 'your-email@example.com';

function redirect_with(string $query): never {
    header('Location: index.php?' . $query . '#request');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не поддерживается');
}

// Простая защита от автоматических спам-форм.
if (!empty($_POST['website'] ?? '')) {
    redirect_with('sent=1');
}

$name = trim((string)($_POST['name'] ?? ''));
$phone = trim((string)($_POST['phone'] ?? ''));
$service = trim((string)($_POST['service'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || $phone === '' || mb_strlen($name) > 80 || mb_strlen($message) > 1000) {
    redirect_with('error=1');
}

$subject = 'Заявка с сайта: ремонт стартеров и генераторов';
$body = "Новая заявка с сайта\n\nИмя: {$name}\nТелефон: {$phone}\nУслуга: {$service}\nКомментарий: {$message}\n";
$headers = "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "From: website@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "\r\n";

$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$sent = filter_var($recipient, FILTER_VALIDATE_EMAIL)
    && $recipient !== 'your-email@example.com'
    && mail($recipient, $encodedSubject, $body, $headers);

redirect_with($sent ? 'sent=1' : 'error=1');
