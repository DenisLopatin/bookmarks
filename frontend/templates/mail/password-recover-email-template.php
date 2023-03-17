<?php

/**
 * @var $passwordRecoverToken - user password recover token for password reset
 * */

$site_name = SITE_NAME;
$site_url = SITE_URL;
$email_image_url = EMAIL_IMAGE_URL;

return <<<REGISTRATION_EMAIL_TEMPLATE
    <h2 style="color: #373535">Сброс пароля на сайтe $site_name</h2>
    
    <img 
        src="$email_image_url"
        width="100%"
        alt="Bookmarks | Интернет каталог и не только"
    >
    
    <p style="line-height: 1.5">
        Вы запустили процудуру сброса пароля на сайте <a href="$site_url">$site_name</a>. Для
        сброса пароля вам необходимо подтвердить это действие перейдя по
        <a href="$site_url/changing-password?token=$passwordRecoverToken">этой ссылке</a>.
    </p>
    
    <p style="line-height: 1.5">
        Если вы не совершали никаких действий, то проигнорируйте это письмо.
    </p>
REGISTRATION_EMAIL_TEMPLATE;
