import animationManager from "../utils/animation-manager";

export default function showAnimations() {
    animationManager('[data-animation="username"]', 'blurIn', 400);
}
