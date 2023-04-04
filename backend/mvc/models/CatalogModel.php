<?php

namespace Models;

class CatalogModel extends Model
{
    private string $siteCategory;
    private string $siteHeading;
    private string $siteDescription;
    private string $siteUrl;
    private string $siteImgPathname;
    public final function addSiteToCatalog(array $siteData): void
    {
        $captcha_color = $siteData['captcha_color'];

        if ($this->sessions->get('captcha_color') !== $captcha_color) {
            $this->sessions->set('captcha_color_failed', 'Вы неверно ввели captcha. Указанные цвета не совпадают');
            redirect($_SERVER['REQUEST_URI']);
        }

        $this->siteCategory = $siteData['category'];
        $this->siteHeading = $siteData['heading'];
        $this->siteDescription = $siteData['description'];
        $this->siteUrl = $siteData['url'];
        $this->siteImgPathname = PUBLIC_DIR . "images/catalog/$this->siteCategory";

        if (!$this->validator->siteDataValidate($siteData)) {
            $this->sessions->set('site_data_failed', $this->validator->getSiteFailedData());
            redirect($_SERVER['REQUEST_URI']);
        }

        $this->saveImageToFileSystem();
    }

    private function saveImageToFileSystem(): void
    {
        $upload_image = $this->upload->getImageUploadInstance($_FILES['image']);
        $imageName = str_replace('https://', '', $this->siteUrl);
        $upload_image->setAttributes($imageName, 'webp');

        if ($upload_image->uploaded && $upload_image->uploadTo($this->siteCategory)) {
            $this->sessions->set('upload_successful', 'Изображение было успешно загружено');
        } else {
            $this->sessions->set('upload_failed', $upload_image->error);
            redirect($_SERVER['REQUEST_URI']);
        }

        $this->saveDataToDatabase();
        // add upload_successful and upload_failed in template and readme
    }

    private function saveDataToDatabase(): void
    {
        // db code
    }
}
