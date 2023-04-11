<?php

namespace Validator\traits;

trait CatalogValidator
{
    private array $siteFailedData = [];
    private array $allowedCategories = [
        'blogs', 'social-network', 'video-hosting', 'search-engines', 'games', 'online-cinemas',
        'news', 'entertainments', 'business', 'it', 'bulletin-boards', 'art', 'science', 'culture',
        'state', 'sport', 'technic', 'work', 'medicine', 'shops', 'educations', 'others',
    ];

    public final function siteDataValidate(array $siteData): bool
    {
        $site_category = $siteData['category'];
        $site_heading = $siteData['heading'];
        $site_description = $siteData['description'];
        $site_url = $siteData['url'];

        if (!in_array($site_category, $this->allowedCategories)) {
            $this->siteFailedData[] = 'Недопустимое имя категории. Выберите категорию из списка предоставленного на сайте';
        }
        // TODO: site must contains several words in some cases
        if (!$this->match($site_heading, '/^[a-zа-яё0-9]{2,}$/iu')) {
            $this->siteFailedData[] = 'Название сайта должно содержать только символы 
            латиницы и/или кириллицы, цифры от нуля до девяти и быть не менее двух символов';
        }

        if ($this->match($site_description, '/(<.*|>)+/iu')) {
            $this->siteFailedData[] = 'Описание сайта должно содержать только символы 
            латиницы и/или кириллицы, включая спецсимволы за исключением - «<>», цифры от нуля до девяти 
            и быть не менее тридцати символов и не более 255-ти символов';
        }

        if (!$this->match($site_url, '/https:\/\/[a-zа-яё0-9]+\..+/iu')) {
            $this->siteFailedData[] = 'Адрес сайта должен содержать защищенный протокол https,
            только символы латиницы и/или кириллицы и цифр от нуля до девяти';
        }

        if(!$this->minLength($site_heading, 2)) {
            $this->siteFailedData[] = 'Имя сайта должно состоять минимум из двух символов';
        }

        if (!$this->maxLength($site_heading, 30)) {
            $this->siteFailedData[] = 'Имя сайта должно быть не длиннее тридцати символов';
        }

        if(!$this->minLength($site_description, 30)) {
            $this->siteFailedData[] = 'Описание сайта должно состоять минимум из тридцати символов';
        }

        if (!$this->maxLength($site_description, 255)) {
            $this->siteFailedData[] = 'Описание сайта должно быть не длиннее двухсот пятидесяти пяти символов';
        }

        if (!$this->maxLength($site_url, 255)) {
            $this->siteFailedData[] = 'Адрес сайта должен быть не длиннее двухсот пятидесяти пяти символов';
        }

        return empty($this->siteFailedData);
    }
}
