<?php

namespace App\Shared\Infrastructure;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailerService
{
    private PHPMailer $mail;

    public function __construct()
    {
        $this->mail = new PHPMailer(true);
        $this->configureSMTP();
    }

    private function configureSMTP(): void
    {
        $this->mail->isSMTP();
        $this->mail->Host       = $_ENV['MAIL_HOST'];
        $this->mail->Port       = $_ENV['MAIL_PORT'];
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $this->mail->SMTPAuth   = true;
        $this->mail->Username   = $_ENV['MAIL_USERNAME'];
        $this->mail->Password   = $_ENV['MAIL_PASSWORD'];

        $this->mail->setFrom($_ENV['MAIL_FROM_EMAIL'], $_ENV['MAIL_FROM_NAME']);
    }

    public function validateAddress(string $email): bool
    {
        return PHPMailer::validateAddress($email);
    }

    /**
     * Sends a plain text email.
     */
    public function send(string $replyToEmail, string $replyToName, string $subject, string $body): bool|string
    {
        try {
            $this->mail->clearReplyTos();
            $this->mail->clearAddresses();

            $this->mail->addReplyTo($replyToEmail, $replyToName);
            $this->mail->addAddress($_ENV['MAIL_FROM_EMAIL']);

            $this->mail->Subject = $subject;
            $this->mail->Body    = $body;

            return $this->mail->send();
        } catch (Exception $e) {
            return $this->mail->ErrorInfo;
        }
    }
}
