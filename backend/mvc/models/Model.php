<?php

namespace Models;
use Database\Database;
use Sessions\Sessions;
use Validator\Validator;

class Model
{
    public function __construct(protected Database $database, protected Validator $validator, protected Sessions $sessions) {}
}
