<?php

namespace Models;
use Database\IDatabase;
use Mail\IMail;
use Sessions\ISessions;
use Validator\IValidator;
use Cache\ICache;

class Model
{
    public function __construct(
        protected IDatabase $database,
        protected IValidator $validator,
        protected IMail $mail,
        protected ISessions $sessions,
        protected ICache $cache,
    ) {}

    final public function setPersonalColorForCaptcha(): void {
        $colors = ['green', 'red', 'blue', 'white', 'yellow'];
        $random_color = $colors[rand(0, 4)];
        $this->sessions->set('captcha_color', $random_color);
    }
}
