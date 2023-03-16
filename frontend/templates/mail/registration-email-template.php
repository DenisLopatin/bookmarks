<?php

/**
 * @var $userVerifyToken - user confirmation token for email confirmation
 * */

$site_name = SITE_NAME;
$site_url = SITE_URL;
$email_image_url = EMAIL_IMAGE_URL;

return <<<REGISTRATION_EMAIL_TEMPLATE
    <h2 style="color: #373535">Добро пожаловать на сайт $site_name</h2>
    
    <img 
        src="$email_image_url"
        width="100%"
        alt="Bookmarks | Интернет каталог и не только"
    >
    
    <p style="line-height: 1.5">
        Вы зарегистрировались на сайте <a href="$site_url">$site_name</a>. Для
        завершения регистрации вам необходимо подтвердить ваш адрес электронной почты перейдя по
        <a href="$site_url/email-verify?token=$userVerifyToken">этой ссылке</a>.
    </p>
    
    <p style="line-height: 1.5">
        После подтверждения адреса электронной почты вы откроете полный доступ к приложению, включая
        хранение адресов ваших любимых сайтов, хранение персональных данных и добавление заметок.
    </p>
    
    <p style="line-height: 1.5">
        Не забудьте просмотреть наш <a href="$site_url/catalog">интернет каталог</a>
        популярных веб ресурсов.
    </p>
    
    <p style="line-height: 1.5">
        Если вы не совершали никаких действий, то проигнорируйте это письмо.
    </p>
REGISTRATION_EMAIL_TEMPLATE;
