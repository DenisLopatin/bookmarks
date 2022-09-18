document.addEventListener('DOMContentLoaded', () => {
    const heading = document.querySelector('[data-animation="heading"]');
    const userName = document.querySelector('[data-animation="username"]');

    setTimeout(() => {
        heading.classList.remove('opacity-0');
        userName.classList.add('blurIn');
        userName.classList.remove('opacity-0');
    }, 400);

    const firstBlock = document.querySelector('[data-animation="first-block"]');

    setTimeout(() => {
        firstBlock.classList.add('rotateInLeft');
        firstBlock.classList.remove('opacity-0');
    }, 1000);

    const secondBlock = document.querySelector('[data-animation="second-block"]');

    setTimeout(() => {
        secondBlock.classList.add('rollFromBottom');
        secondBlock.classList.remove('opacity-0');
    }, 1250);

    const thirdBlock = document.querySelector('[data-animation="third-block"]');

    setTimeout(() => {
        thirdBlock.classList.add('rollFromTop');
        thirdBlock.classList.remove('opacity-0');
    }, 1500);

    const forthBlock = document.querySelector('[data-animation="forth-block"]');

    setTimeout(() => {
        forthBlock.classList.add('rotateXIn');
        forthBlock.classList.remove('opacity-0');
    }, 1750);

    const bottomBlock = document.querySelector('[data-animation="bottom-block"]');

    setTimeout(() => {
        bottomBlock.classList.add('pushRelease');
        bottomBlock.classList.remove('opacity-0');
    }, 2000);
});
