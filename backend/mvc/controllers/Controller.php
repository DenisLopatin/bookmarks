<?php

namespace Controllers;
use Views\IViews;

class Controller
{
    public function __construct(protected $model, protected IViews $view) {}
}
