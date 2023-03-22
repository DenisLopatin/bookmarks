document.addEventListener('DOMContentLoaded', startPageScrips);

function startPageScrips() {
    showAnimations();
    getAlertForNotAuthUser();
}

function getAlertForNotAuthUser() {
    const button = document.querySelector("[data-user=not-auth]");

    button?.addEventListener('click', () => {
        alertManager(
            'Необходима регистрация',
            'Вы должны зарегистрироваться на сайте и подтвердить свой адрес электронной почты',
            'Затем вы сможете предложить сайт для добавления его в наш каталог',
            'danger',
        );
    });
}

function showAnimations() {
    addAnimation('[data-animation="username"]', 'blurIn', 400);
}

function addAnimation(selector, animationName, timeout) {
    const element = document.querySelector(selector);

    setTimeout(() => {
        element.classList.add(animationName);
        element.classList.remove('opacity-0');
    }, timeout);
}
