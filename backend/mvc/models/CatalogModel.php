<?php

namespace Models;
use ImageUpload\ImageUpload;

class CatalogModel extends Model
{
    final public function addSiteToCatalog(array $siteData): void
    {
        $site_category = $siteData['category'];
        $site_heading = $siteData['heading'];
        $site_description = $siteData['description'];
        //$site_image = $siteData['image'];
        $site_url = $siteData['url'];
        $captcha_color = $siteData['captcha_color'];

        debug($_FILES, 1);

        if ($this->sessions->get('captcha_color') !== $captcha_color) {
            $this->sessions->set('captcha_color_failed', 'Вы неверно ввели captcha. Указанные цвета не совпадают');
            redirect($_SERVER['REQUEST_URI']);
        }
    }
}
