<?php

// Cabeçalho JSON
header('Content-Type: application/json; charset=utf-8');

// Receber dados do POST (JSON)
$input = json_decode(file_get_contents('php://input'), true);

$email = isset($input['email']) ? trim($input['email']) : '';
$mensagem = isset($input['mensagem']) ? trim($input['mensagem']) : '';

// Validações
if (empty($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Email do destinatário é obrigatório.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Email inválido.']);
    exit;
}

if (empty($mensagem)) {
    echo json_encode(['status' => 'error', 'message' => 'A mensagem é obrigatória.']);
    exit;
}

// Carregar PHPMailer via Composer autoload
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

try {
    $mail = new PHPMailer(true);

    // Configurações do servidor SMTP
    $mail->isSMTP();
    $mail->Host       = 'mail.midiajatai.com.br';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'larissa@midiajatai.com.br';
    $mail->Password   = '';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL na porta 465
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';

    // Remetente
    $mail->setFrom('larissa@midiajatai.com.br', 'Contato - Mídia Jataí');

    // Destinatário (email do input)
    $mail->addAddress($email);

    // Conteúdo do email
    $mail->isHTML(true);
    $mail->Subject = 'Nova mensagem de contato';
    $mail->Body    = nl2br(htmlspecialchars($mensagem));
    $mail->AltBody = $mensagem; // Versão texto puro

    $mail->send();

    echo json_encode(['status' => 'success', 'message' => 'Email enviado com sucesso!']);

} catch (Exception $e) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Erro ao enviar email: ' . $mail->ErrorInfo
    ]);
}
