<?php

namespace Models;
use cache\contract\TemporaryStorage;
use Database\commands\Commands;
use DateTime;
use interfaces\Storage;
use interfaces\Validation;
use mail\contract\SMTPMessenger;
use Sessions\contract\SessionStorage;
use Upload\contract\Bootstrapper;
use validator\contract\DataValidator;

class Model
{
    public function __construct(
        protected Commands                   $dbCommands,
        protected Validation & DataValidator $validator,
        protected SMTPMessenger              $mail,
        protected Storage & SessionStorage   $sessions,
        protected Storage & TemporaryStorage $cache,
        protected Bootstrapper               $upload,
    ) {}

    public final function isUserAuth(): bool
    {
        return boolval($this->sessions->get('user_is_auth'));
    }

    public final function isUserEmailVerified(): bool
    {
        return boolval($this->sessions->get('email_confirmed'));
    }

    public final function setPersonalColorForCaptcha(): bool
    {
        $colors = ['green', 'red', 'blue', 'white', 'yellow'];
        $random_color = $colors[rand(0, 4)];
        $this->sessions->set('captcha_color', $random_color);

        return true;
    }

    protected final function shouldDataBeCleared(string $date): bool
    {
        $currentTimestamp = new DateTime();
        $endDataTimestamp = new DateTime($date);

        return $currentTimestamp > $endDataTimestamp;
    }
}
