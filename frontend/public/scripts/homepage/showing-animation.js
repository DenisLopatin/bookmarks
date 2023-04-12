import animationManager from "../utils/animation-manager";

export default function showAnimations() {
    setTimeout(showHeadingTextAnimation,400);
    animationManager('[data-animation="username"]', 'blurIn', 400);
    animationManager('[data-animation="first-block"]', 'rotateInLeft', 1000);
    animationManager('[data-animation="second-block"]', 'rollFromBottom', 1250);
    animationManager('[data-animation="third-block"]', 'rollFromTop', 1500);
    animationManager('[data-animation="forth-block"]', 'rotateXIn', 1750);
    animationManager('[data-animation="bottom-block"]', 'pushRelease', 2000);
}

function showHeadingTextAnimation() {
    document.querySelector('[data-animation="heading"]').classList.remove('opacity-0');
}
