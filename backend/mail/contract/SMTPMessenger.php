<?php

namespace Mail\contract;

interface SMTPMessenger
{
    public function sendRegistrationMessage(string $addressee, string $userVerifyToken): void;
    public function sendPasswordRecoverMessage(string $addressee, string $passwordRecoverToken): void;
    public function sendFeedbackMessage(string $addressee, string $theme, string $message): void;
}
