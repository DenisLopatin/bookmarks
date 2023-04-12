export default function animationManager(selector, animationName, timeout) {
    const element = document.querySelector(selector);

    setTimeout(() => {
        element.classList.add(animationName);
        element.classList.remove('opacity-0');
    }, timeout);
}
