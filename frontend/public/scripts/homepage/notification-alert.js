import alertManager from "../utils/alert-manager";

const ALERT_HEADING_TEXT = 'Подтвердите аккаунт';
const ALERT_CONTENT_TEXT = `Подтвердите ваш адрес электронной почты и получите полный доступ к приложению.
Это займет меньше минуты. На данный момент вы имеете доступ только к каталогу сайтов.`;
const ALERT_BOTTOM_TEXT = 'Мы выслали инструкции на тот адрес, который был указан вами при регистрации';
const ALERT_TYPE = 'danger';

export default function showNotificationAlert(event) {
    const target = event?.target;

    const isButtonLink = target.tagName === 'A';
    const isCardBodyChild = target.parentElement.classList.contains('card-body');
    const notAllowedPages = target.pathname !== '/login' && target.pathname !== '/catalog';

    if (isButtonLink && isCardBodyChild && notAllowedPages) {
        event.preventDefault();
        alertManager(ALERT_HEADING_TEXT, ALERT_CONTENT_TEXT, ALERT_BOTTOM_TEXT, ALERT_TYPE);
    }
}
