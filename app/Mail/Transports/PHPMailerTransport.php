<?php

namespace App\Mail\Transports;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\MessageConverter;

class PHPMailerTransport extends AbstractTransport
{
    protected $host;
    protected $port;
    protected $username;
    protected $password;
    protected $encryption;

    public function __construct(string $host, int $port, ?string $username = null, ?string $password = null, ?string $encryption = null)
    {
        parent::__construct();
        $this->host = $host;
        $this->port = $port;
        $this->username = $username;
        $this->password = $password;
        $this->encryption = $encryption;
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());
        
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = $this->host;
            $mail->Port = $this->port;
            $mail->SMTPAuth = !empty($this->username);
            
            if (!empty($this->username) && !empty($this->password)) {
                $mail->Username = $this->username;
                $mail->Password = $this->password;
            }
            
            // Encryption
            if ($this->encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($this->encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            }
            
            // Debugging
            $mail->SMTPDebug = 0; // 0 = off, 1 = client messages, 2 = client and server messages
            
            // Sender
            $mail->setFrom($email->getFrom()[0]->getAddress(), $email->getFrom()[0]->getName() ?? '');
            
            // Recipients
            foreach ($email->getTo() as $to) {
                $mail->addAddress($to->getAddress(), $to->getName() ?? '');
            }
            
            // CC
            foreach ($email->getCc() as $cc) {
                $mail->addCC($cc->getAddress(), $cc->getName() ?? '');
            }
            
            // BCC
            foreach ($email->getBcc() as $bcc) {
                $mail->addBCC($bcc->getAddress(), $bcc->getName() ?? '');
            }
            
            // Reply To
            if (count($email->getReplyTo()) > 0) {
                $replyTo = $email->getReplyTo()[0];
                $mail->addReplyTo($replyTo->getAddress(), $replyTo->getName() ?? '');
            }
            
            // Content
            $mail->isHTML($email->getHtmlBody() !== null);
            $mail->Subject = $email->getSubject();
            $mail->Body = $email->getHtmlBody() ?? $email->getTextBody();
            
            // Add plain text version if HTML is set
            if ($email->getHtmlBody() !== null && $email->getTextBody() !== null) {
                $mail->AltBody = $email->getTextBody();
            }
            
            // Attachments
            foreach ($email->getAttachments() as $attachment) {
                $mail->addStringAttachment(
                    $attachment->getBody(),
                    $attachment->getFilename(),
                    'base64',
                    $attachment->getContentType()
                );
            }
            
            $mail->send();
        } catch (PHPMailerException $e) {
            throw new \RuntimeException("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }
    }

    public function __toString(): string
    {
        return 'phpmailer';
    }
}
