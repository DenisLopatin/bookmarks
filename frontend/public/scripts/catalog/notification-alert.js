import alertManager from "../utils/alert-manager";

const ALERT_HEADING_TEXT = 'Необходима регистрация';
const ALERT_CONTENT_TEXT = 'Вы должны зарегистрироваться на сайте и подтвердить свой адрес электронной почты';
const ALERT_BOTTOM_TEXT = 'Затем вы сможете предложить сайт для добавления его в наш каталог';
const ALERT_TYPE = 'danger';

export const addingSiteButton = document.querySelector("[data-user=not-auth]");

export function showNotificationAlert() {
    alertManager(ALERT_HEADING_TEXT, ALERT_CONTENT_TEXT, ALERT_BOTTOM_TEXT, ALERT_TYPE);
}
