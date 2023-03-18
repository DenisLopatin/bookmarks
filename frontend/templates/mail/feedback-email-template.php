<?php

/**
 * @var $theme - user's message theme
 * @var $message - user's message
 * */

$site_name = SITE_NAME;
$email_image_url = EMAIL_IMAGE_URL;

return <<<FEEDBACK_EMAIL_TEMPLATE
    <h2 style="color: #373535">$theme</h2>
    
    <img 
        src="$email_image_url"
        width="100%"
        alt="Bookmarks | Интернет каталог и не только"
    >
    
    <p style="line-height: 1.5">$message</p>
FEEDBACK_EMAIL_TEMPLATE;
