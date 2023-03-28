<?php

namespace Models;
use Cache\ICache;
use Database\IDatabase;
use Mail\IMail;
use Sessions\ISessions;
use Upload\contract\IUpload;
use validator\contract\IValidator;

class Model
{
    public function __construct(
        protected IDatabase $database,
        protected IValidator $validator,
        protected IMail $mail,
        protected ISessions $sessions,
        protected ICache $cache,
        protected IUpload $upload,
    ) {}

    final public function setPersonalColorForCaptcha(): void {
        $colors = ['green', 'red', 'blue', 'white', 'yellow'];
        $random_color = $colors[rand(0, 4)];
        $this->sessions->set('captcha_color', $random_color);
    }
}
