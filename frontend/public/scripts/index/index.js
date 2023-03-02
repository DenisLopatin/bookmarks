document.addEventListener('DOMContentLoaded', startPageScrips);

function startPageScrips() {
    showAnimations();
    document.addEventListener('click', showNotificationAlert);
}

function showNotificationAlert(event) {
    const target = event?.target;

    if (target.tagName === 'A' && target.pathname === '/confirm-email') {
        event.preventDefault();
        alertManager(
            'Подтвердите аккаунт',
            'Подтвердите ваш адрес электронной почты и получите полный доступ к приложению. Это займет меньше минуты. ' +
            'На данный момент вы имеете доступ только к каталогу сайтов.',
            'Мы выслали инструкции на тот адрес, который был указан вами при регистрации',
            'danger',
        );
    }
}

function showAnimations() {
    setTimeout(() =>
        document.querySelector('[data-animation="heading"]').classList.remove('opacity-0'), 400
    );
    addAnimation('[data-animation="username"]', 'blurIn', 400);
    addAnimation('[data-animation="first-block"]', 'rotateInLeft', 1000);
    addAnimation('[data-animation="second-block"]', 'rollFromBottom', 1250);
    addAnimation('[data-animation="third-block"]', 'rollFromTop', 1500);
    addAnimation('[data-animation="forth-block"]', 'rotateXIn', 1750);
    addAnimation('[data-animation="bottom-block"]', 'pushRelease', 2000);
}

function addAnimation(selector, animationName, timeout) {
    const element = document.querySelector(selector);

    setTimeout(() => {
        element.classList.add(animationName);
        element.classList.remove('opacity-0');
    }, timeout);
}
