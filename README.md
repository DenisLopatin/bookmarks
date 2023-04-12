# Bookmarks

Saving bookmarks of the user's Internet resources, creating notes, 
storing important data in a secure location and an online catalog of 
websites.

This project was created using the MVC template.

---

### Project structure information:

There are 6 folders at the top level of nesting:

* backend - database, controllers, routes etc...
* frontend - template, pages, public files
* utils - helpers for app
* config - app configurations
* tests - unit tests
* vendor - composer packagist
* node_modules - npm packages

---

## Getting start

This project required PHP version `8.1`, Apache `2.4`, MySQL `2.6`.
First, change the php.ini configuration. Allow all major directives if
they are closed.

#### Settings for php.ini

    ; Maximum allowed size for uploaded files.
    upload_max_filesize = 0.5M
    
    ; Must be greater than or equal to upload_max_filesize
    post_max_size = 0.5M

Then install the composer `composer install` packages and the npm packages
`npm ci`. After that run `npm run build` for building scripts.

#### Create database

You need to raise the project database locally. Backups can be 
found in the `sql` folder.

#### Change configuration information

Create `.env` file and fill in the following information there:

* Database setting: DB_HOSTNAME, DB_USERNAME, DB_PASSWORD, DB_DATABASE, DB_PORT
* SMTP: SMTP_SERVER, SMTP_USER, SMTP_PASSWORD, SMTP_PORT, SMTP_ADDRESS
* Other: SITE_URL, EMAIL_IMAGE_URL
* Maybe something else, for example, you can track the `config` folder 
for complete information.

---

### Test app

All tests are located in the `tests` folder. Run `composer tests`.

---

### Project Sessions information:

_Main information_

    $_SESSION['user_is_auth'] - user is authorized
    $_SESSION['email_confirmed'] - user email is confirmed
    $_SESSION['captcha_color'] - custom color for captcha
    $_SESSION['captcha_color_failed'] - the custom color for the captcha was entered incorrectly

_Some data_

    $_SESSION['random_sites'] - random sites for catalog

_Registration information_

    $_SESSION['registration_successfull'] - registration was successful
    $_SESSION['registration_failed'] - [ array with reasons ]
    $_SESSION['registration_data'] - [ array with the entered data for the form ]

_Login information_

    $_SESSION['login_successful'] - reason
    $_SESSION['login_failed'] - reason

_Email verify information_

    $_SESSION['email_verify_successful'] - email verify has been completed
    $_SESSION['email_verify_failed'] - email verify has been failed

_Password recover information_

    $_SESSION['password_recover_successful'] - instructions on password reset has been sent to user email
    $_SESSION['password_recover_failed'] - reason

_Changing password information_

    $_SESSION['changing_password_successful'] - password has been changed
    $_SESSION['changing_password_failed'] - reason

_Feedback information_

    $_SESSION['feedback_successful'] - message has been sent
    $_SESSION['feedback_failed'] - reason

_Change data information_

    $_SESSION['change_data_successful'] - message has been sent
    $_SESSION['change_data_failed'] - reason

_Upload data information_

    $_SESSION['upload_successful'] - upload file has been succesfull
    $_SESSION['upload_failed'] - reason

_Site proposed information_

    $_SESSION['site_was_proposed_successful'] - the site was proposed
    $_SESSION['site_was_proposed_failed'] - reason

_User information_

    $_SESSION['user']['id'] - user id
    $_SESSION['user']['name'] - user name
    $_SESSION['user']['surname'] - user surname
    $_SESSION['user']['email'] - user email
    $_SESSION['user']['fullname'] - user fullname
    $_SESSION['user']['admin'] = user admin;
    $_SESSION['user']['registration_date'] = user registration date;
