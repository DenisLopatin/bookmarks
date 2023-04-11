<?php

namespace Controllers;

class CatalogController extends Controller
{
    public final function index(string $page, array $meta, array $scripts): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->addSiteToCatalog($_POST);
        }

        $this->model->setRandomSitesFromCatalog();
        $this->model->setPersonalColorForCaptcha();
        $this->view->render($page, $meta, $scripts);
    }
}
