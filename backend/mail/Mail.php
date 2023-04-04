<?php

namespace Mail;
use Mail\contract\SMTPMessenger;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mime\Email;

final class Mail implements SMTPMessenger
{
    private Mailer $mailer;

    public function __construct() {
        $transport = Transport::fromDsn(
            'smtp://' . SMTP_USER . ':' . SMTP_PASSWORD . '@' . SMTP_SERVER . ':' . SMTP_PORT,
        );
        $this->mailer = new Mailer($transport);
    }

    public final function sendRegistrationMessage(string $addressee, string $userVerifyToken): void
    {
        $template = require_once TEMPLATES . '/mail/password-recover-email-template.php';
        $email = (new Email())
            ->from(SMTP_ADDRESS)
            ->to($addressee)
            ->subject('Добро пожаловать на сайт bookmarks.su')
            ->html($template);

        $this->mailer->send($email);
    }

    public final function sendPasswordRecoverMessage(string $addressee, string $passwordRecoverToken): void
    {
        $template = require_once TEMPLATES . '/mail/password-recover-email-template.php';
        $email = (new Email())
            ->from(SMTP_ADDRESS)
            ->to($addressee)
            ->subject('Восстановление пароля на сайте bookmarks.su')
            ->html($template);

        $this->mailer->send($email);
    }

    public final function sendFeedbackMessage(string $addressee, string $theme, string $message): void
    {
        $template = require_once TEMPLATES . '/mail/feedback-email-template.php';
        $email = (new Email())
            ->from(SMTP_ADDRESS)
            ->to($addressee)
            ->subject('Сообщение с сайта bookmarks.su')
            ->html($template);

        $this->mailer->send($email);
    }
}
