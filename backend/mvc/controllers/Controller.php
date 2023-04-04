<?php

namespace Controllers;
use views\contract\Rendering;

class Controller
{
    public function __construct(protected $model, protected Rendering $view) {}
}
