<?php

namespace Controllers;

class CatalogController extends Controller
{
    final public function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->addSiteToCatalog($_POST);
        }

        $this->model->setPersonalColorForCaptcha();
        $this->view->render($page, $meta, $scripts);
    }
}
