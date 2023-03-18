<?php

namespace Models;
use Database\IDatabase;
use Mail\IMail;
use Sessions\ISessions;
use Validator\IValidator;

class Model
{
    public function __construct(
        protected IDatabase $database,
        protected IValidator $validator,
        protected IMail $mail,
        protected ISessions $sessions,
    ) {}
}
